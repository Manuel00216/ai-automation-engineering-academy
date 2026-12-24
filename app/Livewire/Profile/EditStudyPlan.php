<?php

namespace App\Livewire\Profile;

use App\Actions\Learning\ChangeStudyPlan;
use App\Learning\Sessions;
use App\Learning\StudyCalendar;
use App\Livewire\Concerns\ChoosesStudyDays;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

/** The study plan on Profile (SC-L10): the dates now, and a form to change them. */
class EditStudyPlan extends Component
{
    use ChoosesStudyDays;

    public bool $editing = false;

    public function edit(): void
    {
        $plan = Sessions::currentPlan(Auth::user()->enrollments()->firstOrFail());

        // A plan cannot start in the past, so an older start date becomes today.
        $this->startDate = max(StudyCalendar::today(), $plan->start_date->toDateString());
        $this->weekdays = $plan->weekdays;
        $this->editing = true;
    }

    public function cancel(): void
    {
        $this->editing = false;
    }

    public function save(ChangeStudyPlan $change): void
    {
        // The plan is always the signed-in learner's; the request never names it.
        abort_unless(Auth::check(), 403);

        if (! $change->handle(Auth::user(), $this->startDate, $this->weekdays)) {
            $this->editing = false;

            return;
        }

        session()->flash('status', 'study-plan-changed');
        $this->redirectRoute('home');
    }

    public function render()
    {
        $enrollment = Auth::user()->enrollments()->first();

        if (! $enrollment) {
            return view('livewire.profile.edit-study-plan', ['plan' => null]);
        }

        $plan = Sessions::currentPlan($enrollment);
        $lessons = Sessions::of($enrollment->version);
        $completed = Sessions::completed($enrollment);
        $unfinished = $lessons->whereNotIn('id', $completed)->values();

        [$choice, $problem] = $this->editing ? $this->choice() : [null, null];

        // The current values would create nothing, so no new dates are offered.
        $same = $choice === [$plan->start_date->toDateString(), $plan->weekdays];

        return view('livewire.profile.edit-study-plan', [
            'plan' => $plan,
            'days' => StudyCalendar::weekdayNames($plan->weekdays),
            'starts' => StudyCalendar::fullLabel($plan->start_date->toDateString()),
            'current' => $this->rows($lessons, Sessions::plannedDates($enrollment), $completed),
            'finished' => $unfinished->isEmpty(),
            'same' => $same,
            'new' => $choice && ! $same ? $this->preview($unfinished, ...$choice) : [],
            'problem' => $problem,
        ]);
    }
}
