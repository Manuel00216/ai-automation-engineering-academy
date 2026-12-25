<?php

namespace App\Learning;

use App\Models\Activity;
use App\Models\CurriculumVersion;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\PlannedSession;
use App\Models\StudyPlan;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/** The sessions of a version, and what an enrollment has done with them. */
class Sessions
{
    /**
     * Every session in path order.
     *
     * @return Collection<int, Lesson>
     */
    public static function of(CurriculumVersion $version): Collection
    {
        return self::inPathOrder($version)->get();
    }

    /** The session with this key, such as "M01-S04", if the version has one. */
    public static function find(CurriculumVersion $version, string $key): ?Lesson
    {
        return self::inPathOrder($version)->where('lessons.key', $key)->first();
    }

    /**
     * A session is completed when none of its required activities is left
     * (ADR-015: today each session has one).
     *
     * @return list<int> Lesson ids.
     */
    public static function completed(Enrollment $enrollment): array
    {
        $done = $enrollment->completions()->select('activity_id');

        return self::inPathOrder($enrollment->version)
            ->whereHas('activities', fn (Builder $query) => $query->where('required', true))
            ->whereDoesntHave('activities', fn (Builder $query) => $query
                ->where('required', true)
                ->whereNotIn('id', $done))
            ->pluck('lessons.id')
            ->all();
    }

    /**
     * The day each completed session was finished, in the study time zone
     * (AC-M7).
     *
     * @return array<int, string> Lesson id to date.
     */
    public static function completionDates(Enrollment $enrollment): array
    {
        return $enrollment->completions()
            ->join('activities', 'activities.id', '=', 'activity_completions.activity_id')
            ->where('activities.required', true)
            ->whereIn('activities.lesson_id', self::completed($enrollment))
            ->get(['activities.lesson_id', 'activity_completions.completed_at'])
            ->groupBy('lesson_id')
            // A session with more than one activity is finished with its last one.
            ->map(fn (Collection $done) => $done->max('completed_at')
                ->setTimezone(config('app.study_timezone'))
                ->toDateString())
            ->all();
    }

    /**
     * How many of these sessions have a required activity. Optional ones never
     * count towards progress (AC-M3).
     *
     * @param  Collection<int, Lesson>  $lessons
     */
    public static function requiredCount(Collection $lessons): int
    {
        return Activity::query()
            ->where('required', true)
            ->whereIn('lesson_id', $lessons->pluck('id'))
            ->distinct()
            ->count('lesson_id');
    }

    /** "S04" for the key M01-S04. */
    public static function code(Lesson $lesson): string
    {
        return Str::afterLast($lesson->key, '-');
    }

    /** How long a session takes, such as "2 to 2.5 hours". */
    public static function length(int $min, int $max): string
    {
        $inHours = $min >= 60 && $min % 30 === 0 && $max % 30 === 0;

        $amount = fn (int $minutes) => $inHours ? (string) ($minutes / 60) : (string) $minutes;
        $range = $min === $max ? $amount($min) : "{$amount($min)} to {$amount($max)}";

        return $range.' '.($inHours ? ($range === '1' ? 'hour' : 'hours') : 'minutes');
    }

    /**
     * The sessions still to do, in path order.
     *
     * @return Collection<int, Lesson>
     */
    public static function unfinished(Enrollment $enrollment): Collection
    {
        return self::of($enrollment->version)->whereNotIn('id', self::completed($enrollment))->values();
    }

    /**
     * A session's planned date is its row in the newest plan that contains it,
     * so a completed session keeps the date it had (ADR-025).
     *
     * @return array<int, string> Lesson id to date.
     */
    public static function plannedDates(Enrollment $enrollment): array
    {
        return PlannedSession::query()
            ->select('planned_sessions.*')
            ->join('study_plans', 'study_plans.id', '=', 'planned_sessions.study_plan_id')
            ->where('study_plans.enrollment_id', $enrollment->getKey())
            // Later plans come last, and keyBy keeps the last row of each lesson.
            ->orderBy('study_plans.number')
            ->get()
            ->keyBy('lesson_id')
            ->map(fn (PlannedSession $session) => $session->planned_date->toDateString())
            ->all();
    }

    public static function currentPlan(Enrollment $enrollment): ?StudyPlan
    {
        return StudyPlan::query()
            ->where('enrollment_id', $enrollment->getKey())
            ->orderByDesc('number')
            ->first();
    }

    /**
     * @return Builder<Lesson>
     */
    private static function inPathOrder(CurriculumVersion $version): Builder
    {
        return Lesson::query()
            ->select('lessons.*')
            ->join('modules', 'modules.id', '=', 'lessons.module_id')
            ->join('courses', 'courses.id', '=', 'modules.course_id')
            ->where('courses.curriculum_version_id', $version->getKey())
            ->orderBy('courses.position')
            ->orderBy('modules.position')
            ->orderBy('lessons.position');
    }
}
