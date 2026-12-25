<?php

use App\Actions\Content\ImportContent;
use App\Actions\Content\PublishVersion;
use App\Learning\LessonText;
use App\Models\Lesson;
use App\Models\User;
use Carbon\CarbonImmutable;

beforeEach(fn () => $this->travelTo(CarbonImmutable::parse('2027-01-04 08:00', 'Asia/Manila')));

/** Where the link with this text leads, or null when the page has no such link. */
function linkTarget(string $html, string $text): ?string
{
    $page = new DOMDocument;
    @$page->loadHTML($html);

    $link = (new DOMXPath($page))->query("//main//a[contains(normalize-space(.), '{$text}')]")->item(0);

    return $link?->getAttribute('href');
}

it('shows anyone the outline of Module 1 (AC-A1)', function () {
    publishModuleOne();

    $this->get('/modules/m01')->assertOk()->assertSeeTextInOrder([
        'Module 1',
        'Automation foundations',
        'Start Module 1',
        'You need a free account to open the full lessons.',
        '7 sessions',
        'Each session takes 2 to 3 hours. The order is recommended, not locked.',
        'What an automation engineer does',
        'Given a business process, label its trigger, input, decision, action, and human owner.',
        '2 to 2.5 hours',
        'This original lesson',
        'Included in this course',
        'Discover the problem before choosing tools',
        'Best after session 1',
        'P01 brief',
        'Free, no account needed',
        'Triggers, actions, and data records',
        'Deterministic rules before AI',
        'Set up local n8n and run a first workflow',
        'Official local npm path',
        'Free, no account needed',
        'Validate one product record',
        'Test, explain, and assess the first segment',
        'Best after session 6',
        'The project you start here',
        'P01: Product listing and data entry (first segment)',
        'What your work should show',
        'Business fit',
        'Data understanding',
        'Working segment',
        'Failure evidence',
        'Handover',
    ]);
});

it('gives a visitor no lesson text and no link that leads to it (AC-A1)', function () {
    publishModuleOne();

    $response = $this->get('/modules/m01')->assertOk();
    $html = $response->getContent();
    $text = preg_replace('/\s+/', ' ', html_entity_decode(strip_tags($html), ENT_QUOTES));

    foreach (Lesson::with('activities')->get() as $lesson) {
        $response->assertDontSee($lesson->review_prompt);

        foreach ($lesson->activities->flatMap->checklist as $item) {
            $response->assertDontSee($item['label']);
        }

        foreach ($lesson->sections as $section) {
            $start = mb_substr(trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags(LessonText::html($section['markdown'])), ENT_QUOTES))), 0, 60);

            expect($text)->not->toContain($start);
        }
    }

    // The lessons are also in the public repository, so no link may lead out.
    preg_match_all('/\shref="(https?:\/\/[^\/"]+)/', $html, $found);
    expect(array_unique(preg_replace('/:\d+$/', '', $found[1])))->each->toEndWith(parse_url(config('app.url'), PHP_URL_HOST));
});

it('shows a visitor nothing about any learner (AC-A1)', function () {
    publishModuleOne();
    $learner = User::factory()->create(['name' => 'Ana Learner', 'email' => 'ana@example.test']);
    completeSession(enroll($learner), 'S01');

    $this->get('/modules/m01')->assertOk()
        ->assertDontSee('Ana Learner')
        ->assertDontSee('ana@example.test')
        ->assertDontSee('Completed');
});

it('leads each person to their next step', function () {
    publishModuleOne();

    expect(linkTarget($this->get('/modules/m01')->getContent(), 'Start Module 1'))->toBe(route('register'));

    $learner = User::factory()->create();
    $page = $this->actingAs($learner)->get('/modules/m01')->assertDontSeeText('You need a free account');
    expect(linkTarget($page->getContent(), 'Start Module 1'))->toBe(route('enroll'));

    enroll($learner);
    $page = $this->get('/modules/m01')->assertDontSeeText('Start Module 1');
    expect(linkTarget($page->getContent(), 'Go to Home'))->toBe(route('home'));
});

it('brings a new visitor from the module page to choosing study days', function () {
    publishModuleOne();

    $this->post('/register', [
        'name' => 'Learner A',
        'email' => 'learner.a@example.test',
        'password' => 'synthetic-pass-1',
        'password_confirmation' => 'synthetic-pass-1',
    ])->assertRedirect('/home');

    $this->get('/home')->assertRedirect('/enroll');
});

it('shows no draft lessons to anyone', function () {
    app(ImportContent::class)->handle(base_path('content/m01'));

    $this->get('/modules/m01')->assertOk()
        ->assertSeeText('The lessons are not open yet.')
        ->assertDontSee('Automation foundations')
        ->assertDontSee('What an automation engineer does');
});

it('shows the newest published version', function () {
    publishModuleOne();

    $folder = copyContent();
    changeContent($folder, 'module.yaml', 'version: "1.0"', 'version: "1.1"');
    changeContent($folder, 's01.md', 'title: What an automation engineer does', 'title: A newer first session');

    try {
        app(PublishVersion::class)->handle(app(ImportContent::class)->handle($folder)['version']);
    } finally {
        removeContent($folder);
    }

    $this->get('/modules/m01')->assertOk()
        ->assertSeeText('A newer first session')
        ->assertDontSeeText('What an automation engineer does');
});

it('does not find a module that does not exist', function (string $path) {
    publishModuleOne();

    $this->get($path)->assertNotFound()->assertSeeText('We could not find that page.');
})->with(['/modules/m02', '/modules/intro']);

it('has one main heading', function () {
    publishModuleOne();

    expect(substr_count($this->get('/modules/m01')->getContent(), '<h1'))->toBe(1);
});
