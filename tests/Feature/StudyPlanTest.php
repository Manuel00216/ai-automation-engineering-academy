<?php

use App\Actions\Learning\ChangeStudyPlan;
use App\Actions\Learning\Enroll;
use App\Learning\Sessions;
use App\Learning\StudyCalendar;
use App\Livewire\Enrollment\ChooseStudyDays;
use App\Livewire\Profile\EditStudyPlan;
use App\Models\CurriculumVersion;
use App\Models\Enrollment;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;

// The week of Monday 4 January 2027, seen from the study time zone (Manila).
beforeEach(function () {
    $this->travelTo(CarbonImmutable::parse('2027-01-04 08:00', 'Asia/Manila'));
    $this->version = publishModuleOne();
    $this->learner = User::factory()->create();
});

/**
 * The planned date of every session of an enrollment, by short code.
 *
 * @return array<string, string>
 */
function datesByCode(Enrollment $enrollment): array
{
    $dates = Sessions::plannedDates($enrollment);

    return Sessions::of($enrollment->version)
        ->mapWithKeys(fn ($lesson) => [Str::afterLast($lesson->key, '-') => $dates[$lesson->id]])
        ->all();
}

/** Marks the first sessions of an enrollment as completed. */
function completeSessions(Enrollment $enrollment, int $count): void
{
    foreach (Sessions::of($enrollment->version)->take($count) as $lesson) {
        $enrollment->completions()->create([
            'activity_id' => $lesson->activities()->sole()->id,
            'completed_at' => now(),
            'review_answer' => 'A synthetic answer.',
            'confirmed_checklist' => ['evidence'],
        ]);
    }
}

function enroll(User $user, string $start = '2027-01-04', array $weekdays = [1, 3, 5]): Enrollment
{
    return app(Enroll::class)->handle($user, $start, $weekdays);
}

it('pins the published version and plans one study day for each session (AC-E1)', function () {
    $enrollment = enroll($this->learner);

    expect($enrollment->curriculum_version_id)->toBe($this->version->id)
        ->and($enrollment->studyPlans()->sole())
        ->number->toBe(1)
        ->weekdays->toBe([1, 3, 5])
        ->and(Sessions::currentPlan($enrollment)->start_date->toDateString())->toBe('2027-01-04')
        ->and(datesByCode($enrollment))->toBe([
            'S01' => '2027-01-04', 'S02' => '2027-01-06', 'S03' => '2027-01-08', 'S04' => '2027-01-11',
            'S05' => '2027-01-13', 'S06' => '2027-01-15', 'S07' => '2027-01-18',
        ]);
});

it('gives a day that is not ticked no session', function () {
    $enrollment = enroll($this->learner, weekdays: ['6', '2', '2']);

    expect(Sessions::currentPlan($enrollment)->weekdays)->toBe([2, 6])
        ->and(array_values(datesByCode($enrollment)))->toBe([
            '2027-01-05', '2027-01-09', '2027-01-12', '2027-01-16', '2027-01-19', '2027-01-23', '2027-01-26',
        ]);
});

it('enrolls once when the request arrives twice (AC-E2)', function () {
    $first = enroll($this->learner);
    $second = enroll($this->learner, '2027-01-05', [2]);

    expect($second->id)->toBe($first->id)
        ->and(learnerRowCounts())->toMatchArray(['enrollments' => 1, 'study_plans' => 1, 'planned_sessions' => 7]);
});

it('enrolls once when the button is pressed twice (AC-E2)', function () {
    Livewire::actingAs($this->learner)->test(ChooseStudyDays::class)
        ->call('save')
        ->call('save')
        ->assertRedirect(route('home'));

    expect(learnerRowCounts())->toMatchArray(['enrollments' => 1, 'study_plans' => 1, 'planned_sessions' => 7]);
});

it('refuses a choice it cannot use, and saves nothing', function (string $start, array $weekdays, string $message) {
    expect(fn () => enroll($this->learner, $start, $weekdays))->toThrow(ValidationException::class, $message);

    Livewire::actingAs($this->learner)->test(ChooseStudyDays::class)
        ->set('startDate', $start)
        ->set('weekdays', $weekdays)
        ->assertSee($message)
        ->assertDontSee('Your sessions')
        ->assertDontSee('Start Module 1')
        ->call('save')
        ->assertNoRedirect();

    expect(array_sum(learnerRowCounts()))->toBe(0);
})->with([
    'a past date' => ['2027-01-03', [1], 'Choose today or a later date.'],
    'no start date' => ['', [1], 'Choose a start date.'],
    'a date that does not exist' => ['2027-02-30', [1], 'Choose a start date.'],
    'more than a year ahead' => ['2028-01-05', [1], 'Choose a date within one year from today.'],
    'no study day' => ['2027-01-04', [], 'Choose at least one study day.'],
    'a day that is not a weekday' => ['2027-01-04', [8], 'Choose study days from Monday to Sunday.'],
]);

it('shows every session date before saving, and saves those dates', function () {
    $page = Livewire::actingAs($this->learner)->test(ChooseStudyDays::class)
        ->assertSet('startDate', '2027-01-04')
        ->assertSet('weekdays', [1, 3, 5])
        ->assertSee('Module 1: Automation foundations')
        ->assertSee('There are 7 sessions of 2 to 3 hours.')
        ->assertSeeInOrder(['Mon 4 Jan', 'Wed 6 Jan', 'Fri 8 Jan', 'Mon 18 Jan'])
        ->set('weekdays', ['2', '4'])
        ->assertSeeInOrder(['Tue 5 Jan', 'Thu 7 Jan', 'Tue 12 Jan', 'Tue 26 Jan'])
        ->assertDontSee('Mon 4 Jan');

    expect(array_sum(learnerRowCounts()))->toBe(0);

    $page->call('save')->assertRedirect(route('home'));

    expect(array_values(datesByCode($this->learner->enrollments()->sole())))->toBe([
        '2027-01-05', '2027-01-07', '2027-01-12', '2027-01-14', '2027-01-19', '2027-01-21', '2027-01-26',
    ]);
});

it('decides today in the study time zone, not the server one (AC-M7)', function () {
    // Monday evening on the server is already Tuesday in Manila.
    $this->travelTo(CarbonImmutable::parse('2027-01-04 23:30', 'UTC'));

    expect(StudyCalendar::today())->toBe('2027-01-05')
        ->and(fn () => enroll($this->learner, '2027-01-04'))
        ->toThrow(ValidationException::class, 'Choose today or a later date.');

    Livewire::actingAs($this->learner)->test(ChooseStudyDays::class)->assertSet('startDate', '2027-01-05');

    expect(enroll($this->learner, '2027-01-05'))->toBeInstanceOf(Enrollment::class);
});

it('moves only the unfinished sessions to a new plan (AC-M8)', function () {
    $enrollment = enroll($this->learner);
    completeSessions($enrollment, 3);
    $firstPlan = $enrollment->studyPlans()->sole()->sessions()->get()->toArray();

    $this->travelTo(CarbonImmutable::parse('2027-01-11 08:00', 'Asia/Manila'));
    $plan = app(ChangeStudyPlan::class)->handle($this->learner, '2027-01-12', [2, 4]);

    expect($plan->number)->toBe(2)
        ->and($plan->sessions)->toHaveCount(4)
        ->and(datesByCode($enrollment))->toBe([
            'S01' => '2027-01-04', 'S02' => '2027-01-06', 'S03' => '2027-01-08', 'S04' => '2027-01-12',
            'S05' => '2027-01-14', 'S06' => '2027-01-19', 'S07' => '2027-01-21',
        ])
        // The earlier plan is kept as it was.
        ->and($enrollment->studyPlans()->get()[0]->sessions()->get()->toArray())->toBe($firstPlan);
});

it('makes one new plan when a change is sent twice, and changes nothing else (AC-M9)', function () {
    $enrollment = enroll($this->learner);
    completeSessions($enrollment, 2);
    $before = learnerRowCounts();

    Livewire::actingAs($this->learner)->test(EditStudyPlan::class)
        ->call('edit')
        ->set('weekdays', ['2', '4'])
        ->call('save')
        ->assertRedirect(route('home'))
        // The second request finds the plan already in place.
        ->call('save')
        ->assertHasNoErrors();

    expect(learnerRowCounts())->toBe([
        ...$before,
        'study_plans' => $before['study_plans'] + 1,
        'planned_sessions' => $before['planned_sessions'] + 5,
    ]);
});

it('makes no plan when nothing differs or every session is done', function () {
    $enrollment = enroll($this->learner);

    expect(app(ChangeStudyPlan::class)->handle($this->learner, '2027-01-04', [5, 3, 1]))->toBeNull();

    completeSessions($enrollment, 7);

    expect(app(ChangeStudyPlan::class)->handle($this->learner, '2027-01-05', [2]))->toBeNull()
        ->and($enrollment->studyPlans()->count())->toBe(1);

    Livewire::actingAs($this->learner)->test(EditStudyPlan::class)
        ->assertSee('You have completed every session')
        ->assertDontSee('Change study plan');
});

it('refuses a past date or no day in a change, and keeps the plan (AC-M9)', function () {
    $enrollment = enroll($this->learner);

    Livewire::actingAs($this->learner)->test(EditStudyPlan::class)
        ->call('edit')
        ->set('startDate', '2027-01-03')
        ->assertSee('Choose today or a later date.')
        ->assertDontSee('Save new dates')
        ->call('save')
        ->assertHasErrors('startDate')
        ->set('startDate', '2027-01-05')
        ->set('weekdays', [])
        ->assertSee('Choose at least one study day.')
        ->call('save')
        ->assertHasErrors('weekdays');

    expect($enrollment->studyPlans()->count())->toBe(1);
});

it('shows the plan on Profile, with the new dates before they are saved (SC-L10)', function () {
    completeSessions(enroll($this->learner), 3);

    Livewire::actingAs($this->learner)->test(EditStudyPlan::class)
        ->assertSee('Mon, Wed, Fri. Started Mon 4 Jan 2027.')
        ->assertSeeInOrder(['S01', 'Mon 4 Jan', 'Completed', 'S07', 'Mon 18 Jan'])
        ->call('edit')
        ->assertSee('This is your plan now.')
        ->assertDontSee('Save new dates')
        ->set('weekdays', ['2'])
        ->assertSeeInOrder(['New dates', 'S04', 'Tue 5 Jan', 'S07', 'Tue 26 Jan', 'Save new dates'])
        // Completed sessions are not offered new dates.
        ->assertDontSee('S01')
        ->call('cancel')
        ->assertDontSee('New dates');

    expect(learnerRowCounts()['study_plans'])->toBe(1);
});

it('starts the change form from today when the plan started earlier', function () {
    enroll($this->learner);
    $this->travelTo(CarbonImmutable::parse('2027-01-11 08:00', 'Asia/Manila'));

    Livewire::actingAs($this->learner)->test(EditStudyPlan::class)
        ->call('edit')
        ->assertSet('startDate', '2027-01-11')
        ->assertSet('weekdays', [1, 3, 5]);
});

it('never lets one learner change the plan of another (AC-M9)', function () {
    $mine = enroll($this->learner);
    $other = User::factory()->create();
    enroll($other);

    Livewire::actingAs($other)->test(EditStudyPlan::class)
        ->call('edit')
        ->set('weekdays', ['2'])
        ->call('save');

    expect($mine->studyPlans()->count())->toBe(1)
        ->and($other->enrollments()->sole()->studyPlans()->count())->toBe(2)
        ->and(datesByCode($mine)['S01'])->toBe('2027-01-04');
});

it('sends a learner to choose study days until they are enrolled', function () {
    $this->get('/enroll')->assertRedirect('/login');

    $this->actingAs($this->learner);
    $this->get('/home')->assertRedirect('/enroll');
    $this->get('/enroll')->assertOk()->assertSee('When do you want to study?')->assertDontSee('aria-label="Main"', false);
    $this->get('/profile')->assertOk()->assertSee('You have not chosen study days yet.');

    enroll($this->learner);

    $this->get('/enroll')->assertRedirect('/home');
    $this->get('/home')->assertOk()->assertSee('Your next session, S01, is planned for Mon 4 Jan 2027.');
    $this->get('/profile')->assertOk()->assertSee('Version 1.0');
});

it('offers nothing to submit while no curriculum is published', function () {
    CurriculumVersion::query()->toBase()->update(['state' => CurriculumVersion::DRAFT]);

    $this->actingAs($this->learner)->get('/enroll')
        ->assertOk()
        ->assertSee('No curriculum is published yet')
        ->assertDontSee('Start date');

    expect(fn () => enroll($this->learner))->toThrow(ValidationException::class, 'No curriculum is published yet.')
        ->and(array_sum(learnerRowCounts()))->toBe(0);
});
