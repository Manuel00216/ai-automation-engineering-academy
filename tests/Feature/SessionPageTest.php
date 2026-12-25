<?php

use App\Actions\Learning\CompleteActivity;
use App\Learning\LessonText;
use App\Learning\Sessions;
use App\Livewire\Lessons\CompleteSession;
use App\Models\ActivityCompletion;
use App\Models\Lesson;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\Auth;
use Livewire\Features\SupportLockedProperties\CannotUpdateLockedPropertyException;
use Livewire\Livewire;
use Livewire\Mechanisms\HandleRequests\HandleRequests;

// Monday to Saturday from Monday 4 January 2027, so S01 to S07 are planned for
// 4, 5, 6, 7, 8, 9 and 11 January. "Now" is Thursday 7 January in Manila.
beforeEach(function () {
    $this->travelTo(CarbonImmutable::parse('2027-01-04 08:00', 'Asia/Manila'));
    publishModuleOne();
    $this->learner = User::factory()->create(['name' => 'Ana']);
    $this->enrollment = enroll($this->learner, weekdays: [1, 2, 3, 4, 5, 6]);
    $this->travelTo(CarbonImmutable::parse('2027-01-07 09:00', 'Asia/Manila'));
    $this->actingAs($this->learner);
});

/** A session of the published version, by its code, such as "S04". */
function session_(string $code): Lesson
{
    return Lesson::where('key', "M01-{$code}")->sole();
}

/** Every checklist item of a session. */
function allTicks(string $code): array
{
    return array_column(session_($code)->activities()->sole()->checklist, 'key');
}

/** The finish box of a session, for the signed-in learner. */
function finishBox(string $code)
{
    return Livewire::test(CompleteSession::class, ['lessonId' => session_($code)->id]);
}

/** A finish box with everything filled in, ready to save. */
function filledBox(string $code, string $answer = 'A synthetic answer.')
{
    return finishBox($code)->set('ticked', allTicks($code))->set('answer', $answer);
}

it('shows the whole lesson on the session page (AC-L1)', function () {
    completeSessions($this->enrollment, 3);

    $this->get('/learn/m01-s04')->assertOk()
        ->assertSeeTextInOrder([
            'Back to Module 1',
            'Session 4 of 7',
            'Deterministic rules before AI',
            'After this session you can',
            'Choose deterministic, AI-assisted, or human handling for each P01 task.',
            'About 2 to 2.5 hours',
            'Planned for today',
            'Best after S03, which you completed',
            'Source',
            'This original lesson',
            'Included in this course',
            'If a page does not open',
            'Read this lesson in the public repository',
            'Explanation',
            'Guided practice',
            'Independent build',
            'The seven product rows:',
            'Evaluate',
            'Evidence',
            'Extra help',
            'Optional. You can complete this session without it.',
            'Deterministic AI: what it is and when to use it',
            'Free, no account needed',
            'Complete this session',
            'Decision table for the seven fixture rows',
            'Corrected explanation',
            'What evidence would justify adding AI to listing drafts?',
            'Do not enter credentials or real customer data.',
            'Mark session complete',
        ])
        // The product rows are a table, with the CSV file to take away.
        ->assertSee('<div class="lesson-table" tabindex="0" role="region" aria-label="Table"><table>', false)
        ->assertSee('<td><em>blank</em></td>', false)
        ->assertSee('content/pilot/fixtures/products.csv', false)
        // This session asks nothing about a setup.
        ->assertDontSee('How did the session go?');
});

it('keeps the session page to signed-in, enrolled learners (AC-A5)', function () {
    $this->actingAs(User::factory()->create())->get('/learn/m01-s01')->assertRedirect('/enroll');

    Auth::logout();
    $this->get('/learn/m01-s01')->assertRedirect('/login');
});

it('does not find a session that is not in the learner\'s version', function () {
    $lesson = $this->enrollment->program->versions()->create(['number' => '9.9'])
        ->courses()->create(['key' => 'C1', 'title' => 'Later course', 'position' => 1])
        ->modules()->create(['key' => 'M01', 'title' => 'Later module', 'position' => 1])
        ->lessons()->create([
            'key' => 'M01-S99', 'position' => 1, 'title' => 'Later session', 'outcome' => 'Later.',
            'minutes_min' => 60, 'minutes_max' => 60, 'review_prompt' => 'Why?',
            'sections' => [['name' => 'Explanation', 'markdown' => 'Made-up text.']],
        ]);
    $activity = $lesson->activities()->create(['key' => 'M01-S99-A1', 'required' => true, 'kind' => 'standard', 'checklist' => []]);

    $this->get('/learn/m01-s99')->assertNotFound();
    $this->get('/learn/nothing')->assertNotFound();

    expect(fn () => app(CompleteActivity::class)->handle($this->learner, $activity, [], 'An answer.'))
        ->toThrow(ModelNotFoundException::class);
    expect(ActivityCompletion::count())->toBe(0);
});

it('does not let the browser keep the page for the next person', function () {
    expect($this->get('/learn/m01-s01')->headers->get('Cache-Control'))->toContain('no-store');
});

it('says which session is recommended first, and still lets it be done (AC-L5)', function () {
    completeSessions($this->enrollment, 3);

    $this->get('/learn/m01-s05')
        ->assertSeeText('S04 is recommended before this session. You can still do this one.')
        ->assertSeeText('Best after S04')
        ->assertDontSeeText('which you completed');
    $this->get('/learn/m01-s04')->assertDontSeeText('is recommended before this session');

    filledBox('S05')->set('runChoice', 'local_run')->set('runNote', 'It ran.')->call('complete')
        ->assertHasNoErrors();

    $this->get('/learn/m01-s05')->assertDontSeeText('is recommended before this session');
    // The session to continue with is still the one that was passed over.
    $this->get('/home')->assertSeeTextInOrder(['Your next session', 'S04: Deterministic rules before AI']);
});

it('completes a session once, with every item ticked and an answer (AC-L2)', function () {
    filledBox('S01', "  Two lines\nof a synthetic answer.  ")->call('complete')
        ->assertHasNoErrors()
        ->assertSet('answer', '')
        ->assertSeeText('Completed on Thu 7 Jan')
        ->assertSeeText('Self-checked. That is 1 of 7 sessions.')
        ->assertSee("Two lines\nof a synthetic answer.")
        ->assertSee(route('session', 'm01-s02'))
        ->assertSeeText('Finish for today')
        ->assertDontSeeText('Mark session complete');

    $completion = ActivityCompletion::sole();

    expect($completion->enrollment_id)->toBe($this->enrollment->id)
        ->and($completion->review_answer)->toBe("Two lines\nof a synthetic answer.")
        ->and($completion->confirmed_checklist)->toBe(allTicks('S01'))
        ->and($completion->run_choice)->toBeNull()
        ->and($completion->run_note)->toBeNull()
        ->and($completion->completed_at->equalTo(now()))->toBeTrue()
        ->and(Sessions::completed($this->enrollment))->toBe([session_('S01')->id]);
});

it('keeps the first save when a session is completed again (AC-L3)', function () {
    // Two tabs opened before either saved.
    $first = filledBox('S01', 'The first answer.');
    $second = filledBox('S01', 'A later answer.');

    $first->call('complete')->assertSeeText('Completed on Thu 7 Jan');
    $this->travelTo(CarbonImmutable::parse('2027-01-08 09:00', 'Asia/Manila'));
    $second->call('complete')
        ->assertHasNoErrors()
        ->assertSeeText('Already completed on Thu 7 Jan')
        ->assertSeeText('The first answer.')
        ->assertDontSeeText('A later answer.');

    // A third request that reaches the action, and even an empty one.
    app(CompleteActivity::class)->handle($this->learner, session_('S01')->activities()->sole(), [], '');

    expect(ActivityCompletion::count())->toBe(1)
        ->and(ActivityCompletion::sole()->review_answer)->toBe('The first answer.');

    $this->get('/learn/m01-s01')
        ->assertSeeText('Completed Thu 7 Jan')
        ->assertSeeText('The first answer.')
        ->assertDontSeeText('Mark session complete');
});

it('refuses an empty answer or a missing tick, and keeps what was typed', function (array $ticked, string $answer, array $errors) {
    finishBox('S04')->set('ticked', $ticked)->set('answer', $answer)->call('complete')
        ->assertHasErrors($errors)
        ->assertSeeText('Not saved yet.')
        ->assertSet('answer', $answer)
        ->assertSet('ticked', $ticked);

    expect(ActivityCompletion::count())->toBe(0);
})->with([
    'no answer' => [['decision_table', 'explanation'], '', ['answer']],
    'only spaces' => [['decision_table', 'explanation'], "  \n ", ['answer']],
    'too long' => [['decision_table', 'explanation'], str_repeat('a', 2001), ['answer']],
    'one box ticked' => [['decision_table'], 'A synthetic answer.', ['ticked']],
    'made-up box' => [['decision_table', 'something_else'], 'A synthetic answer.', ['ticked']],
    'nothing at all' => [[], '', ['ticked', 'answer']],
]);

it('accepts an answer of exactly 2,000 characters', function () {
    filledBox('S04', str_repeat('é', 2000))->call('complete')->assertHasNoErrors();

    expect(ActivityCompletion::count())->toBe(1);
});

it('asks how the setup session went, and records the choice (AC-L6)', function (string $choice, string $label, string $heading) {
    $this->get('/learn/m01-s05')->assertSeeTextInOrder([
        'How did the session go?', 'I ran n8n on my computer', 'I could not run n8n', 'Mark session complete',
    ]);

    filledBox('S05')->set('runChoice', $choice)->set('runNote', ' A synthetic note. ')->call('complete')
        ->assertHasNoErrors()
        ->assertSeeText("{$label}. That is 1 of 7 sessions.")
        ->assertSeeTextInOrder([$heading, 'A synthetic note.', 'Your answer']);

    expect(ActivityCompletion::sole()->run_choice)->toBe($choice)
        ->and(ActivityCompletion::sole()->run_note)->toBe('A synthetic note.');
})->with([
    'a local run' => ['local_run', 'Self-checked, local run', 'Your run'],
    'the paper path' => ['paper_fallback', 'Self-checked, paper fallback (setup failure)', 'What failed'],
]);

it('does not complete the setup session without the choice and a note', function (string $choice, string $note, array $errors) {
    filledBox('S05')->set('runChoice', $choice)->set('runNote', $note)->call('complete')
        ->assertHasErrors($errors)
        ->assertSet('runNote', $note);

    expect(ActivityCompletion::count())->toBe(0);
})->with([
    'no choice and no note' => ['', '', ['runChoice', 'runNote']],
    'a made-up choice' => ['ran_perfectly', 'A note.', ['runChoice']],
    'a run without a description' => ['local_run', ' ', ['runNote']],
    'a failure without a note' => ['paper_fallback', '', ['runNote']],
    'a note that is too long' => ['local_run', str_repeat('a', 501), ['runNote']],
]);

it('shows typed text as text, never as page code', function () {
    filledBox('S01', '<img src=x onerror=alert(1)>')->call('complete')
        ->assertSee('&lt;img src=x onerror=alert(1)&gt;', false)
        ->assertDontSee('<img src=x', false);
});

it('never saves or shows one learner\'s page for another', function () {
    $box = filledBox('S01', 'Typed by the first learner.');

    $other = User::factory()->create();
    enroll($other, '2027-01-08');
    $this->actingAs($other);

    $box->call('complete')->assertForbidden();

    expect(ActivityCompletion::count())->toBe(0);
});

it('leaves the save button to Livewire, so a failed save does not leave it disabled', function () {
    // wire:submit disables the button while saving. With wire:loading.attr on it
    // as well, Livewire puts "disabled" back after a request that fails.
    finishBox('S01')->assertSee('wire:submit="complete"', false)->assertDontSee('wire:loading.attr', false);
});

it('does not let the browser change whose page it is', function (string $property) {
    finishBox('S01')->set($property, 999);
})->with(['learnerId', 'lessonId', 'result'])->throws(CannotUpdateLockedPropertyException::class);

it('answers a save after the sign-in ended without saving', function () {
    // The page is opened, the sign-in ends, and then the save arrives. The
    // browser is sent to sign in; resources/js/session.js keeps it on the page.
    preg_match('/wire:snapshot="([^"]+)"/', $this->get('/learn/m01-s01')->getContent(), $found);
    $save = json_encode(['components' => [[
        'snapshot' => html_entity_decode($found[1], ENT_QUOTES),
        'updates' => ['ticked' => allTicks('S01'), 'answer' => 'A synthetic answer.'],
        'calls' => [['method' => 'complete', 'params' => [], 'path' => '']],
    ]]]);
    $send = fn () => $this->call('POST', app(HandleRequests::class)->getUpdateUri(), server: [
        'CONTENT_TYPE' => 'application/json', 'HTTP_X_LIVEWIRE' => '1',
    ], content: $save);

    Auth::logout();
    $send()->assertRedirect('/login');
    expect(ActivityCompletion::count())->toBe(0);

    // Signed in again, the same request is saved.
    $this->actingAs($this->learner);
    $send()->assertOk();
    expect(ActivityCompletion::sole()->review_answer)->toBe('A synthetic answer.');
});

it('names each browser draft after the account, and signing out names it too', function () {
    $mine = $this->learner->browserKey();
    $other = User::factory()->create();

    expect($other->browserKey())->not->toBe($mine);

    $this->get('/learn/m01-s04')
        ->assertSee("academy:draft:{$mine}:M01-S04", false)
        ->assertSee("academy:place:{$mine}:M01-S04", false)
        ->assertSee("data-sign-out=\"{$mine}\"", false);
});

it('opens a session from Home and from Learn', function () {
    completeSessions($this->enrollment, 1);

    $this->get('/home')->assertSee(route('session', 'm01-s02'))->assertSeeText('Continue');

    $this->get('/learn')
        ->assertSeeTextInOrder(['Read S01 again', 'Continue S02', 'Open S03', 'Open S07'])
        ->assertSee(route('session', 'm01-s01'))
        ->assertSee(route('session', 'm01-s07'))
        ->assertDontSeeText('You cannot open a session yet');
});

it('turns lesson Markdown into HTML without raw HTML or script links', function () {
    $html = LessonText::html(<<<'MARKDOWN'
        Text <script>alert(1)</script> and [a trap](javascript:alert(1)).

        [Elsewhere](https://example.com/page)
        MARKDOWN);

    expect($html)->not->toContain('<script')
        ->not->toContain('javascript:')
        ->toContain('href="https://example.com/page"')
        ->toContain('target="_blank"')
        ->toContain('rel="noopener noreferrer"')
        ->toContain('<span class="sr-only"> (opens in a new tab)</span></a>');
});

it('can show every session of the module', function (string $code) {
    $this->get('/learn/'.strtolower("m01-{$code}"))->assertOk()->assertSeeText('Mark session complete');
})->with(['S01', 'S02', 'S03', 'S04', 'S05', 'S06', 'S07']);
