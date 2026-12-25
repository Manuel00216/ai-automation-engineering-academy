<?php

namespace App\Learning;

use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\Module;
use App\Models\PlannedSession;

/**
 * What Home and Learn show about one enrollment. Everything is counted from the
 * saved records each time, and nothing comes from the request (AC-M4).
 */
class ModuleProgress
{
    public const COMPLETED = 'completed';

    public const NEXT = 'next';

    public const NOT_STARTED = 'not-started';

    /**
     * @param  list<array{id: int, key: string, code: string, title: string, outcome: string, length: string, state: string, planned: ?string, completed: ?string}>  $sessions  In path order. Dates are Y-m-d.
     * @param  int  $done  Required sessions completed.
     * @param  int  $total  Required sessions in the pinned version.
     * @param  int  $difference  See Schedule::difference().
     */
    private function __construct(
        public readonly Module $module,
        public readonly array $sessions,
        public readonly int $done,
        public readonly int $total,
        public readonly int $difference,
        public readonly string $studyDays,
        public readonly string $today,
    ) {}

    public static function for(Enrollment $enrollment): self
    {
        $lessons = Sessions::of($enrollment->version);
        $completedOn = Sessions::completionDates($enrollment);
        $plannedOn = Sessions::plannedDates($enrollment);
        $plan = Sessions::currentPlan($enrollment);
        $today = StudyCalendar::today();

        $next = $lessons->first(fn (Lesson $lesson) => ! isset($completedOn[$lesson->id]));

        $sessions = $lessons->map(fn (Lesson $lesson) => [
            'id' => $lesson->id,
            'key' => $lesson->key,
            'code' => Sessions::code($lesson),
            'title' => $lesson->title,
            'outcome' => $lesson->outcome,
            'length' => Sessions::length($lesson->minutes_min, $lesson->minutes_max),
            'state' => match (true) {
                isset($completedOn[$lesson->id]) => self::COMPLETED,
                $lesson->is($next) => self::NEXT,
                default => self::NOT_STARTED,
            },
            'planned' => $plannedOn[$lesson->id] ?? null,
            'completed' => $completedOn[$lesson->id] ?? null,
        ])->values()->all();

        $currentDates = $plan->sessions()->get()
            ->mapWithKeys(fn (PlannedSession $session) => [$session->lesson_id => $session->planned_date->toDateString()])
            ->all();

        return new self(
            module: $lessons->first()->module,
            sessions: $sessions,
            done: count($completedOn),
            total: Sessions::requiredCount($lessons),
            difference: Schedule::difference($currentDates, array_keys($completedOn), $today),
            studyDays: StudyCalendar::weekdayNames($plan->weekdays),
            today: $today,
        );
    }

    public function percent(): int
    {
        return (int) round(100 * $this->done / max(1, $this->total));
    }

    /**
     * The first session not completed yet, or null when all are done.
     *
     * @return array{id: int, key: string, code: string, title: string, outcome: string, length: string, state: string, planned: ?string, completed: ?string}|null
     */
    public function next(): ?array
    {
        return collect($this->sessions)->firstWhere('state', self::NEXT);
    }

    /**
     * The sessions after the next one that are still to do.
     *
     * @return list<array{id: int, key: string, code: string, title: string, outcome: string, length: string, state: string, planned: ?string, completed: ?string}>
     */
    public function comingUp(int $limit = 3): array
    {
        return collect($this->sessions)->where('state', self::NOT_STARTED)->take($limit)->values()->all();
    }

    /**
     * The first session not completed whose planned date has passed.
     *
     * @return array{id: int, key: string, code: string, title: string, outcome: string, length: string, state: string, planned: ?string, completed: ?string}|null
     */
    public function overdue(): ?array
    {
        return collect($this->sessions)->first(fn (array $session) => $session['state'] !== self::COMPLETED
            && $session['planned'] !== null
            && $session['planned'] < $this->today);
    }

    /** The date of the last session still to do. */
    public function lastPlanned(): ?string
    {
        return collect($this->sessions)->where('state', '!=', self::COMPLETED)->max('planned');
    }
}
