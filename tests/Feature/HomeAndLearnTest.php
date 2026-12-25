<?php

use App\Actions\Learning\ChangeStudyPlan;
use App\Models\Lesson;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;

// Monday to Saturday from Monday 4 January 2027, so S01 to S07 are planned for
// 4, 5, 6, 7, 8, 9 and 11 January. "Now" is Thursday 7 January in Manila.
beforeEach(function () {
    $this->travelTo(manila('2027-01-04 08:00'));
    publishModuleOne();
    $this->learner = User::factory()->create(['name' => 'Ana']);
    $this->enrollment = enroll($this->learner, weekdays: [1, 2, 3, 4, 5, 6]);
    $this->travelTo(manila('2027-01-07 09:00'));
});

/** A moment on the study clock. */
function manila(string $time): CarbonImmutable
{
    return CarbonImmutable::parse($time, 'Asia/Manila');
}

/** Three sessions done. S02 was finished early on Wednesday morning, still Tuesday in UTC. */
function finishThree(object $test): void
{
    completeSession($test->enrollment, 'S01', manila('2027-01-04 10:00'));
    completeSession($test->enrollment, 'S02', manila('2027-01-06 07:00'));
    completeSession($test->enrollment, 'S03', manila('2027-01-06 20:00'));
}

/** How many sessions of each state the path shows. */
function pathStates(string $html): array
{
    return [
        'completed' => substr_count($html, '>Completed</span>'),
        'next' => substr_count($html, '>Next</span>'),
        'not started' => substr_count($html, '>Not started</span>'),
    ];
}

it('shows the next session, the sessions completed and the schedule on Home', function () {
    finishThree($this);

    $this->actingAs($this->learner)->get('/home')->assertOk()
        ->assertSeeTextInOrder([
            'Welcome back, Ana',
            'Thursday 7 January 2027',
            'Your next session, planned for today',
            'S04: Deterministic rules before AI',
            'About 2 to 2.5 hours',
            'Learning',
            '3 of 7',
            'required sessions completed (43%)',
            'Schedule',
            'On track',
            'You study Mon, Tue, Wed, Thu, Fri, Sat. The last session of Module 1 is planned for Mon 11 Jan.',
            'Change study plan',
            'Coming up',
            'S05', 'Fri 8 Jan',
            'S06', 'Sat 9 Jan',
            'S07', 'Mon 11 Jan',
        ]);
});

it('shows the seven sessions on the path with their state and dates', function () {
    finishThree($this);

    $page = $this->actingAs($this->learner)->get('/learn')->assertOk()
        ->assertSeeTextInOrder([
            'Module 1',
            'Automation foundations',
            '3 of 7 required sessions completed (43%). On track.',
            'S01', 'Completed', 'What an automation engineer does',
            'Planned Mon 4 Jan. Completed Mon 4 Jan. About 2 to 2.5 hours.',
            // Finished at 07:00 on Wednesday in Manila, so dated Wednesday (AC-M7).
            'S02', 'Completed', 'Planned Tue 5 Jan. Completed Wed 6 Jan.',
            'S03', 'Completed', 'Planned Wed 6 Jan. Completed Wed 6 Jan.',
            'S04', 'Next', 'Planned for today, Thu 7 Jan.',
            'S05', 'Not started', 'Planned Fri 8 Jan. About 2.5 to 3 hours.',
            'S06', 'Not started', 'Planned Sat 9 Jan. About 2 to 3 hours.',
            'S07', 'Not started', 'Planned Mon 11 Jan.',
        ]);

    expect(pathStates($page->getContent()))->toBe(['completed' => 3, 'next' => 1, 'not started' => 3]);
});

it('starts at S01 with nothing completed', function () {
    $this->travelTo(manila('2027-01-04 09:00'));

    $this->actingAs($this->learner)->get('/home')->assertSeeTextInOrder([
        'Your next session, planned for today',
        'S01: What an automation engineer does',
        '0 of 7',
        'required sessions completed (0%)',
        'On track',
        'Coming up', 'S02', 'S03', 'S04',
    ])->assertDontSee('S05');

    expect(pathStates($this->get('/learn')->getContent()))->toBe(['completed' => 0, 'next' => 1, 'not started' => 6]);
});

it('never shows one learner the progress of another', function () {
    finishThree($this);

    // A second learner with another plan, who has completed only S01.
    $other = User::factory()->create(['name' => 'Ben']);
    $theirs = enroll($other, '2027-01-12', [2, 4]);
    completeSession($theirs, 'S01');

    $this->actingAs($other);

    // Guessing at the other account changes nothing: no page reads it from the request.
    $guess = "?user={$this->learner->id}&enrollment={$this->enrollment->id}";

    $this->get('/home'.$guess)->assertOk()
        ->assertSeeTextInOrder(['Welcome back, Ben', 'S02: Discover the problem', '1 of 7', '(14%)', 'You study Tue, Thu.'])
        ->assertDontSee('Ana')
        ->assertDontSee('3 of 7')
        ->assertDontSee('11 Jan');

    $page = $this->get('/learn'.$guess)->assertOk()
        ->assertSeeText('1 of 7 required sessions completed (14%).')
        ->assertSeeTextInOrder(['Planned Tue 12 Jan. Completed Thu 7 Jan.', 'Planned Thu 14 Jan.'])
        ->assertDontSee('Completed Mon 4 Jan')
        ->assertDontSee('Planned Mon 4 Jan');

    expect(pathStates($page->getContent()))->toBe(['completed' => 1, 'next' => 1, 'not started' => 5]);

    $this->actingAs($this->learner)->get('/home')->assertSeeTextInOrder(['3 of 7', '(43%)', 'You study Mon, Tue,']);
});

it('says how far behind the learner is, then on track once caught up (AC-M2, AC-M6)', function () {
    finishThree($this);
    $this->travelTo(manila('2027-01-11 09:00'));

    // S01 to S06 were planned before today and three of them are done.
    $this->actingAs($this->learner)->get('/home')
        ->assertSeeTextInOrder(['planned for Thu 7 Jan', 'Schedule', 'Behind by 3 sessions', 'S04 was planned for Thu 7 Jan.', 'Change study plan'])
        ->assertDontSee('The last session of');
    $this->get('/learn')->assertSeeText('Behind by 3 sessions.');

    foreach (['S04', 'S05', 'S06'] as $code) {
        completeSession($this->enrollment, $code);
    }

    // S07 is planned for today, so it is due but not late.
    $this->get('/home')->assertSeeTextInOrder(['planned for today', '6 of 7', 'On track']);

    // The planned dates stay beside the dates the sessions were done.
    $this->get('/learn')->assertSeeText('Planned Thu 7 Jan. Completed Mon 11 Jan.');
});

it('reads on track after a new plan, and keeps the dates of completed sessions (AC-M8)', function () {
    finishThree($this);
    $this->travelTo(manila('2027-01-11 09:00'));

    app(ChangeStudyPlan::class)->handle($this->learner, '2027-01-12', [2, 4]);

    $this->actingAs($this->learner)->get('/home')
        ->assertSeeTextInOrder(['planned for Tue 12 Jan', 'On track', 'You study Tue, Thu.', 'planned for Thu 21 Jan']);

    $this->get('/learn')->assertSeeTextInOrder([
        'Planned Mon 4 Jan. Completed Mon 4 Jan.',
        'Planned Wed 6 Jan. Completed Wed 6 Jan.',
        'Planned Tue 12 Jan.',
        'Planned Thu 14 Jan.',
    ]);
});

it('reads ahead when sessions are done before their dates', function () {
    foreach (['S01', 'S02', 'S03', 'S04', 'S05'] as $code) {
        completeSession($this->enrollment, $code);
    }

    // Four sessions are planned up to today, and five are done.
    $this->actingAs($this->learner)->get('/home')->assertSeeTextInOrder(['5 of 7', 'Schedule', 'Ahead by 1 session']);
    $this->get('/learn')->assertSeeText('Ahead by 1 session.');
});

it('shows the module as finished when every session is done', function () {
    completeSessions($this->enrollment, 7);

    $this->actingAs($this->learner)->get('/home')->assertOk()
        ->assertSeeTextInOrder(['Module 1 finished', 'You completed every session.', 'Open Module 1', '7 of 7', '(100%)'])
        ->assertDontSee('Your next session')
        ->assertDontSee('Coming up')
        ->assertDontSee('Change study plan');

    expect(pathStates($this->get('/learn')->getContent()))->toBe(['completed' => 7, 'next' => 0, 'not started' => 0]);
});

it('does not count an optional activity (AC-M3)', function () {
    finishThree($this);

    // Published models refuse new rows, so the optional activity goes straight in.
    $lesson = Lesson::where('key', 'M01-S04')->sole();
    $optional = DB::table('activities')->insertGetId([
        'lesson_id' => $lesson->id, 'key' => 'M01-S04-EXTRA', 'required' => false, 'kind' => 'standard', 'checklist' => '[]',
    ]);
    $this->enrollment->completions()->create([
        'activity_id' => $optional,
        'completed_at' => now(),
        'review_answer' => 'A synthetic answer.',
        'confirmed_checklist' => [],
    ]);

    $this->actingAs($this->learner)->get('/home')
        ->assertSeeTextInOrder(['S04: Deterministic rules before AI', '3 of 7', '(43%)']);

    expect(pathStates($this->get('/learn')->getContent()))->toBe(['completed' => 3, 'next' => 1, 'not started' => 3]);
});

it('marks a session opened out of order as completed, and keeps the next one (AC-L5)', function () {
    finishThree($this);
    completeSession($this->enrollment, 'S05');

    $this->actingAs($this->learner)->get('/home')
        ->assertSeeTextInOrder(['S04: Deterministic rules before AI', '4 of 7', 'Coming up', 'S06', 'S07'])
        ->assertDontSee('Set up local n8n');

    expect(pathStates($this->get('/learn')->getContent()))->toBe(['completed' => 4, 'next' => 1, 'not started' => 2]);
});

it('keeps Learn for enrolled learners and puts it in the menu', function () {
    $this->get('/learn')->assertRedirect('/login');

    $this->actingAs(User::factory()->create())->get('/learn')->assertRedirect('/enroll');

    $this->actingAs($this->learner)->get('/learn')->assertOk()
        ->assertSeeInOrder(['aria-label="Main"', route('home'), route('learn'), 'aria-current="page"', route('profile')], false);
});
