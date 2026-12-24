<?php

/*
 * Importing and publishing M01: all or nothing, safe to repeat, and frozen once
 * published (ADR-011, ADR-029, AC-E3, AC-E5, AC-E7).
 */

use App\Actions\Content\ImportContent;
use App\Exceptions\PublishedContentIsFrozen;
use App\Models\AuditLog;
use App\Models\CurriculumVersion;
use App\Models\LearningResource;
use App\Models\Lesson;
use App\Models\SelfCheckPrompt;
use App\Models\User;
use Illuminate\Support\Facades\DB;

beforeEach(function () {
    $this->folder = copyContent();
});

afterEach(function () {
    removeContent($this->folder);
});

/**
 * Every row of every content table, to show what did and did not change.
 *
 * @return array<string, list<array<string, mixed>>>
 */
function contentRows(): array
{
    $tables = [
        'programs', 'curriculum_versions', 'courses', 'modules', 'lessons', 'activities', 'resources',
        'projects', 'project_criteria', 'project_cases', 'project_files', 'self_check_prompts',
    ];

    return collect($tables)->mapWithKeys(fn (string $table) => [
        $table => DB::table($table)->orderBy('id')->get()->map(fn (object $row) => (array) $row)->all(),
    ])->all();
}

function importFolder(string $folder): array
{
    return app(ImportContent::class)->handle($folder);
}

test('the real M01 folder imports as a draft with seven sessions', function () {
    $this->artisan('content:import', ['folder' => 'content/m01'])
        ->expectsOutput('Created draft version 1.0.')
        ->expectsOutput('In the files: 7 sessions, 1 project, 5 self-check prompts.')
        ->assertSuccessful();

    $version = CurriculumVersion::sole();

    expect($version->state)->toBe(CurriculumVersion::DRAFT)
        ->and($version->published_at)->toBeNull()
        ->and(Lesson::orderBy('position')->pluck('key')->all())->toBe([
            'M01-S01', 'M01-S02', 'M01-S03', 'M01-S04', 'M01-S05', 'M01-S06', 'M01-S07',
        ])
        ->and(DB::table('activities')->count())->toBe(7)
        ->and(DB::table('project_files')->count())->toBe(3)
        ->and(SelfCheckPrompt::count())->toBe(5);
});

test('a wrong file saves nothing and the command names the problem', function () {
    // The last session is the wrong one, so the six before it were fine.
    changeContent($this->folder, 's07.md', "key: M01-S07\n", '');

    $this->artisan('content:import', ['folder' => $this->folder])
        ->expectsOutput('s07.md: key is missing')
        ->expectsOutput('The import failed. Nothing was saved.')
        ->assertFailed();

    foreach (contentRows() as $rows) {
        expect($rows)->toBeEmpty();
    }
});

test('a failure while saving leaves nothing half imported', function () {
    // The self-check prompts are the last rows written.
    SelfCheckPrompt::creating(fn () => throw new RuntimeException('The database stopped.'));

    expect(fn () => importFolder($this->folder))->toThrow(RuntimeException::class, 'The database stopped.');

    foreach (contentRows() as $rows) {
        expect($rows)->toBeEmpty();
    }
});

test('importing the same files twice changes nothing', function () {
    importFolder($this->folder);
    $before = contentRows();

    $this->travel(1)->minutes();

    $this->artisan('content:import', ['folder' => $this->folder])
        ->expectsOutput('Nothing changed. Version 1.0 (draft) already matches the files.')
        ->assertSuccessful();

    expect(contentRows())->toBe($before);
});

test('a changed draft is rebuilt from the files', function () {
    importFolder($this->folder);
    changeContent($this->folder, 's01.md', 'title: What an automation engineer does', 'title: A new title');

    $this->artisan('content:import', ['folder' => $this->folder])
        ->expectsOutput('Updated draft version 1.0.')
        ->assertSuccessful();

    expect(Lesson::where('key', 'M01-S01')->sole()->title)->toBe('A new title')
        ->and(Lesson::count())->toBe(7)
        ->and(SelfCheckPrompt::count())->toBe(5)
        ->and(CurriculumVersion::count())->toBe(1);
});

test('a published version refuses changes, and a new version number takes them', function () {
    $version = importFolder($this->folder)['version'];
    $this->artisan('content:publish', ['version' => '1.0'])
        ->expectsConfirmation('Publish version 1.0? It cannot be changed afterwards.', 'yes')
        ->assertSuccessful();
    $published = contentRows();

    changeContent($this->folder, 's02.md', 'Ask what happens today', 'Ask what happened yesterday');

    $this->artisan('content:import', ['folder' => $this->folder])
        ->expectsOutput('Version 1.0 is published and cannot change. Different in the files: M01-S02. Give the files a new version number.')
        ->assertFailed();

    expect(contentRows())->toBe($published);

    // The database models refuse too, not only the command.
    expect(fn () => Lesson::where('key', 'M01-S02')->sole()->update(['title' => 'Changed']))
        ->toThrow(PublishedContentIsFrozen::class);

    changeContent($this->folder, 'module.yaml', 'version: "1.0"', 'version: "1.1"');
    importFolder($this->folder);

    $first = $version->refresh()->courses->sole()->modules->sole()->lessons->firstWhere('key', 'M01-S02');

    expect(CurriculumVersion::orderBy('id')->pluck('state', 'number')->all())
        ->toBe(['1.0' => 'published', '1.1' => 'draft'])
        ->and(implode("\n", array_column($first->sections, 'markdown')))
        ->toContain('Ask what happens today')
        ->not->toContain('yesterday');
});

test('a link repaired after publishing is not treated as a change', function () {
    importFolder($this->folder);
    $this->artisan('content:publish', ['version' => '1.0'])
        ->expectsConfirmation('Publish version 1.0? It cannot be changed afterwards.', 'yes')
        ->assertSuccessful();

    $link = LearningResource::where('url', 'https://docs.n8n.io/')->sole();
    $link->update(['url' => 'https://docs.n8n.io/repaired']);
    $repaired = contentRows();

    $this->artisan('content:import', ['folder' => $this->folder])
        ->expectsOutput('Nothing changed. Version 1.0 (published) already matches the files.')
        ->expectsOutput('Some links differ from the files. A published link changes only by a link repair.')
        ->assertSuccessful();

    expect(contentRows())->toBe($repaired)
        ->and($link->refresh()->url)->toBe('https://docs.n8n.io/repaired');
});

test('importing a new version leaves learner records as they were', function () {
    $version = importFolder($this->folder)['version'];
    $this->artisan('content:publish', ['version' => '1.0'])
        ->expectsConfirmation('Publish version 1.0? It cannot be changed afterwards.', 'yes')
        ->assertSuccessful();

    $enrollment = User::factory()->create()->enrollments()->create([
        'program_id' => $version->program_id,
        'curriculum_version_id' => $version->id,
        'enrolled_at' => now(),
    ]);
    $enrollment->completions()->create([
        'activity_id' => Lesson::where('key', 'M01-S01')->sole()->activities()->sole()->id,
        'completed_at' => now(),
        'review_answer' => 'A synthetic answer.',
        'confirmed_checklist' => ['process_table', 'examples'],
    ]);
    $before = [learnerRowCounts(), $enrollment->refresh()->getAttributes()];

    // Unchanged files first (AC-E7), then a new version.
    importFolder($this->folder);

    expect([learnerRowCounts(), $enrollment->refresh()->getAttributes()])->toBe($before);

    changeContent($this->folder, 'module.yaml', 'version: "1.0"', 'version: "1.1"');
    changeContent($this->folder, 's01.md', 'title: What an automation engineer does', 'title: A new title');
    importFolder($this->folder);

    expect([learnerRowCounts(), $enrollment->refresh()->getAttributes()])->toBe($before);
});

test('publishing asks first', function () {
    importFolder($this->folder);

    $this->artisan('content:publish', ['version' => '1.0'])
        ->expectsConfirmation('Publish version 1.0? It cannot be changed afterwards.', 'no')
        ->expectsOutput('Nothing was published.')
        ->assertSuccessful();

    expect(CurriculumVersion::sole()->state)->toBe(CurriculumVersion::DRAFT)
        ->and(AuditLog::count())->toBe(0);
});

test('publishing writes an audit entry and cannot be repeated', function () {
    importFolder($this->folder);

    $this->artisan('content:publish', ['version' => '1.0'])
        ->expectsConfirmation('Publish version 1.0? It cannot be changed afterwards.', 'yes')
        ->expectsOutput('Version 1.0 is published.')
        ->assertSuccessful();

    $version = CurriculumVersion::sole();
    $publishedAt = $version->published_at;
    $entry = AuditLog::sole();

    expect($version->state)->toBe(CurriculumVersion::PUBLISHED)
        ->and($publishedAt)->not->toBeNull()
        ->and($entry->action)->toBe('content.published')
        ->and($entry->subject_id)->toBe($version->id)
        ->and($entry->new_values['number'])->toBe('1.0');

    $this->travel(1)->minutes();

    $this->artisan('content:publish', ['version' => '1.0'])
        ->expectsOutput('Version 1.0 is already published.')
        ->assertSuccessful();

    expect(AuditLog::count())->toBe(1)
        ->and($version->refresh()->published_at->equalTo($publishedAt))->toBeTrue();
});

test('a version that was never imported cannot be published', function () {
    $this->artisan('content:publish', ['version' => '9.9'])
        ->expectsOutput('There is no version 9.9. Import the content first.')
        ->assertFailed();
});
