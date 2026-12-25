<?php

use App\Actions\Content\ImportContent;
use App\Actions\Content\PublishVersion;
use App\Actions\Learning\Enroll;
use App\Learning\Sessions;
use App\Models\CurriculumVersion;
use App\Models\Enrollment;
use App\Models\Project;
use App\Models\User;
use Carbon\CarbonImmutable;
use Database\Seeders\SampleCurriculumSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

pest()->extend(TestCase::class)->use(RefreshDatabase::class)->in('Feature');

/**
 * Gives a learner one of every kind of record, on the sample curriculum.
 */
function enrollWithHistory(User $user): Enrollment
{
    test()->seed(SampleCurriculumSeeder::class);

    $project = Project::where('key', 'P01')->sole();
    $version = $project->version;
    $lessons = $version->courses->first()->modules->first()->lessons;
    [$first, $second] = [$lessons[0], $lessons[1]];

    $enrollment = $user->enrollments()->create([
        'program_id' => $version->program_id,
        'curriculum_version_id' => $version->id,
        'enrolled_at' => now(),
    ]);

    $enrollment->studyPlans()->create(['number' => 1, 'start_date' => '2027-01-04', 'weekdays' => [1, 3, 5]])
        ->sessions()->create(['lesson_id' => $first->id, 'planned_date' => '2027-01-04']);

    $enrollment->completions()->create([
        'activity_id' => $first->activities()->sole()->id,
        'completed_at' => now(),
        'review_answer' => 'A synthetic answer.',
        'confirmed_checklist' => ['evidence'],
    ]);

    $enrollment->submissionDrafts()->create(['project_id' => $project->id, 'rows' => []]);

    $enrollment->submissions()->create([
        'project_id' => $project->id,
        'revision' => 1,
        'method' => 'tool',
        'rows' => [['case_key' => 'C01', 'status' => 'ready_for_next_check']],
        'content_hash' => hash('sha256', 'revision 1'),
        'submitted_at' => now(),
    ])->checks()->create([
        'case_key' => 'C01',
        'expected_status' => 'ready_for_next_check',
        'reported_status' => 'ready_for_next_check',
        'matches' => true,
    ]);

    $enrollment->criterionSelfChecks()->create([
        'project_criterion_id' => $project->criteria()->where('key', 'brief')->sole()->id,
        'checked' => true,
    ]);

    $enrollment->selfCheckAttempts()->create([
        'lesson_id' => $second->id,
        'number' => 1,
        'answers' => ['A synthetic answer.'],
        'form_token' => 'token-1',
        'submitted_at' => now(),
    ])->marks()->create([
        'self_check_prompt_id' => $second->selfCheckPrompts()->sole()->id,
        'mark' => 'covered',
    ]);

    return $enrollment;
}

/**
 * Row counts of every learner table, to show what was and was not removed.
 *
 * @return array<string, int>
 */
function learnerRowCounts(): array
{
    $tables = [
        'enrollments', 'study_plans', 'planned_sessions', 'activity_completions', 'submission_drafts',
        'submissions', 'submission_checks', 'criterion_self_checks', 'self_check_attempts', 'self_check_marks',
    ];

    return collect($tables)->mapWithKeys(fn (string $table) => [$table => DB::table($table)->count()])->all();
}

/**
 * Imports and publishes the real Module 1 files into the testing database.
 */
function publishModuleOne(): CurriculumVersion
{
    $version = app(ImportContent::class)->handle(dirname(__DIR__).'/content/m01')['version'];
    app(PublishVersion::class)->handle($version);

    return $version->refresh();
}

/** Enrolls a learner on the latest published version. */
function enroll(User $user, string $start = '2027-01-04', array $weekdays = [1, 3, 5]): Enrollment
{
    return app(Enroll::class)->handle($user, $start, $weekdays);
}

/** Marks the first sessions of an enrollment as completed. */
function completeSessions(Enrollment $enrollment, int $count): void
{
    foreach (Sessions::of($enrollment->version)->take($count) as $lesson) {
        completeSession($enrollment, Sessions::code($lesson));
    }
}

/** Marks one session, such as "S02", as completed now or at the given moment. */
function completeSession(Enrollment $enrollment, string $code, ?DateTimeInterface $at = null): void
{
    $lesson = Sessions::of($enrollment->version)->first(fn ($lesson) => Sessions::code($lesson) === $code);

    $enrollment->completions()->create([
        'activity_id' => $lesson->activities()->where('required', true)->sole()->id,
        // Saved in UTC, as the app saves it.
        'completed_at' => $at ? CarbonImmutable::instance($at)->utc() : now(),
        'review_answer' => 'A synthetic answer.',
        'confirmed_checklist' => ['evidence'],
    ]);
}

/**
 * A throwaway copy of the real M01 files, so that a test can change or break them.
 *
 * @return string The copied m01 folder.
 */
function copyContent(): string
{
    $root = sys_get_temp_dir().'/academy-content-'.bin2hex(random_bytes(6));

    // The project files sit beside the content folder, so both are copied.
    foreach (['m01', 'pilot'] as $folder) {
        $source = dirname(__DIR__)."/content/{$folder}";
        mkdir("{$root}/{$folder}", 0700, true);

        $items = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($source, FilesystemIterator::SKIP_DOTS),
            RecursiveIteratorIterator::SELF_FIRST,
        );

        foreach ($items as $item) {
            $target = "{$root}/{$folder}/{$items->getSubPathname()}";
            $item->isDir() ? mkdir($target) : copy($item->getPathname(), $target);
        }
    }

    return "{$root}/m01";
}

/** Replaces text in one copied file, and fails when the text is not there. */
function changeContent(string $folder, string $file, string $old, string $new): void
{
    $text = str_replace("\r\n", "\n", (string) file_get_contents("{$folder}/{$file}"));

    if (! str_contains($text, $old)) {
        throw new RuntimeException("{$file} does not contain: {$old}");
    }

    file_put_contents("{$folder}/{$file}", str_replace($old, $new, $text));
}

function removeContent(string $folder): void
{
    $items = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator(dirname($folder), FilesystemIterator::SKIP_DOTS),
        RecursiveIteratorIterator::CHILD_FIRST,
    );

    foreach ($items as $item) {
        $item->isDir() ? rmdir($item->getPathname()) : unlink($item->getPathname());
    }

    rmdir(dirname($folder));
}
