<?php

use App\Actions\Content\ImportContent;
use App\Actions\Content\PublishVersion;
use App\Learning\LessonText;
use App\Models\LearningResource;
use App\Models\Lesson;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Auth;

beforeEach(function () {
    $this->travelTo(CarbonImmutable::parse('2027-01-04 08:00', 'Asia/Manila'));
    publishModuleOne();
    $this->learner = User::factory()->create();
    enroll($this->learner);
    $this->actingAs($this->learner);
});

/**
 * Every link in the page's main part, with the words that follow it.
 *
 * @return list<array{url: string, label: ?string}>
 */
function mainLinks(string $html): array
{
    $page = new DOMDocument;
    @$page->loadHTML($html);
    $xpath = new DOMXPath($page);

    return array_map(fn (DOMElement $link) => [
        'url' => $link->getAttribute('href'),
        'label' => trim($xpath->query('following-sibling::*[1]', $link)->item(0)?->textContent ?? '') ?: null,
    ], iterator_to_array($xpath->query('//main//a[@href]')));
}

it('keeps the list to signed-in, enrolled learners', function () {
    $this->actingAs(User::factory()->create())->get('/resources')->assertRedirect('/enroll');

    Auth::logout();
    $this->get('/resources')->assertRedirect('/login');
});

it('lists the sources session by session, with extra help apart', function () {
    $this->get('/resources')->assertOk()->assertSeeTextInOrder([
        'Everything Module 1 uses, in session order.',
        'S01: What an automation engineer does',
        'This original lesson',
        'Included in this course',
        'If a page does not open',
        'Read this lesson in the public repository',
        'S02: Discover the problem before choosing tools',
        'P01 brief',
        'S05: Set up local n8n and run a first workflow',
        'Official local npm path',
        'Docker Compose path',
        'S07: Test, explain, and assess the first segment',
        'Project files',
        'Practice product rows (products.csv)',
        'Starter workflow for n8n (P01-M01-segment.json)',
        'Answers for the full project (expected.csv)',
        'Extra help (optional)',
        'S01: n8n concepts',
        'S07: Negative testing',
    ]);
});

it('opens every link the module uses', function () {
    $listed = array_column(mainLinks($this->get('/resources')->getContent()), 'url');

    $sources = LearningResource::whereNotNull('url')->pluck('url');
    expect($sources->diff($listed)->all())->toBe([]);

    // A lesson may link a file a second way, such as for download, so those
    // links are matched by the file they name.
    $inText = Lesson::all()->flatMap(fn (Lesson $lesson) => collect($lesson->sections)
        ->flatMap(fn (array $section) => LessonText::links($section['markdown'])));
    $names = array_map('basename', $listed);

    expect($inText)->not->toBeEmpty()
        ->and($inText->reject(fn (string $url) => in_array(basename($url), $names, true))->all())->toBe([]);
});

it('says of every link that it is free and needs no account', function () {
    $links = mainLinks($this->get('/resources')->getContent());

    expect($links)->not->toBeEmpty()
        ->and(array_unique(array_column($links, 'label')))->toBe(['Free, no account needed']);
});

it('shows the learner the links of their own version', function () {
    $folder = copyContent();
    changeContent($folder, 'module.yaml', 'version: "1.0"', 'version: "1.1"');
    changeContent($folder, 's02.md', 'title: P01 brief', 'title: A newer brief');

    try {
        app(PublishVersion::class)->handle(app(ImportContent::class)->handle($folder)['version']);
    } finally {
        removeContent($folder);
    }

    $this->get('/resources')->assertOk()->assertSeeText('P01 brief')->assertDontSeeText('A newer brief');
});

it('is in the menu', function () {
    expect($this->get('/home')->getContent())->toContain('href="'.route('resources').'"');

    $page = $this->get('/resources')->assertOk()->getContent();

    expect($page)->toMatch('#href="'.preg_quote(route('resources'), '#').'"\s+aria-current="page"#')
        ->and(substr_count($page, '<h1'))->toBe(1);
});
