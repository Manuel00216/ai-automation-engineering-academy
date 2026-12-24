<?php

namespace App\Livewire\Enrollment;

use App\Actions\Learning\Enroll;
use App\Learning\Sessions;
use App\Learning\StudyCalendar;
use App\Livewire\Concerns\ChoosesStudyDays;
use App\Models\CurriculumVersion;
use App\Models\Lesson;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

/** SC-L1: choose a start date and study days, see the dates, then enroll. */
class ChooseStudyDays extends Component
{
    use ChoosesStudyDays;

    public function mount(): void
    {
        // A learner who is already enrolled goes Home (UX: FL-2).
        if (Auth::user()->enrollments()->exists()) {
            $this->redirectRoute('home');

            return;
        }

        $this->startDate = StudyCalendar::today();
        $this->weekdays = StudyCalendar::DEFAULT_WEEKDAYS;
    }

    public function save(Enroll $enroll): void
    {
        // The account is always the signed-in one; the request never names it.
        abort_unless(Auth::check(), 403);

        $enroll->handle(Auth::user(), $this->startDate, $this->weekdays);

        session()->flash('status', 'study-plan-saved');
        $this->redirectRoute('home');
    }

    public function render()
    {
        $version = CurriculumVersion::latestPublished();

        if (! $version) {
            return view('livewire.enrollment.choose-study-days', ['version' => null]);
        }

        $lessons = Sessions::of($version);
        [$choice, $problem] = $this->choice();

        return view('livewire.enrollment.choose-study-days', [
            'version' => $version,
            'module' => $lessons->first()->module,
            'count' => $lessons->count(),
            'length' => $this->length($lessons),
            'sessions' => $choice ? $this->preview($lessons, ...$choice) : [],
            'problem' => $problem,
        ]);
    }

    /**
     * How long one session takes, such as "2 to 3 hours".
     *
     * @param  Collection<int, Lesson>  $lessons
     */
    private function length(Collection $lessons): string
    {
        [$min, $max] = [$lessons->min('minutes_min'), $lessons->max('minutes_max')];
        $inHours = $min >= 60 && $min % 30 === 0 && $max % 30 === 0;

        $amount = fn (int $minutes) => $inHours ? (string) ($minutes / 60) : (string) $minutes;
        $range = $min === $max ? $amount($min) : "{$amount($min)} to {$amount($max)}";

        return $range.' '.($inHours ? ($range === '1' ? 'hour' : 'hours') : 'minutes');
    }
}
