<?php

namespace App\Learning;

use Illuminate\Support\Str;

/**
 * The schedule measure (ADR-026), read from the current study plan: the sessions
 * that were not completed yet when that plan was made.
 */
class Schedule
{
    /**
     * How far the learner is from the plan, in sessions. Below zero is behind,
     * above zero is ahead, and zero is on track. A session planned today does
     * not make anyone behind, and finishing it does not make anyone ahead.
     *
     * @param  array<int, string>  $plan  Lesson id to date, for the current plan.
     * @param  list<int>  $completed  Completed lesson ids.
     */
    public static function difference(array $plan, array $completed, string $today): int
    {
        $done = count(array_intersect(array_keys($plan), $completed));
        $plannedBeforeToday = count(array_filter($plan, fn (string $date) => $date < $today));
        $plannedUpToToday = count(array_filter($plan, fn (string $date) => $date <= $today));

        return match (true) {
            $done < $plannedBeforeToday => $done - $plannedBeforeToday,
            $done > $plannedUpToToday => $done - $plannedUpToToday,
            default => 0,
        };
    }

    /** "On track", "Behind by 2 sessions" or "Ahead by 1 session". */
    public static function label(int $difference): string
    {
        if ($difference === 0) {
            return 'On track';
        }

        $count = abs($difference);

        return ($difference < 0 ? 'Behind' : 'Ahead')." by {$count} ".Str::plural('session', $count);
    }
}
