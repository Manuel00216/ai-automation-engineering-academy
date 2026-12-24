<?php

namespace App\Learning;

use App\Models\CurriculumVersion;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\PlannedSession;
use App\Models\StudyPlan;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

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
