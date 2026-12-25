<?php

namespace App\Learning;

use Carbon\CarbonImmutable;

/**
 * The calendar of a study plan (ADR-018, ADR-023). Dates are plain calendar
 * days written Y-m-d; weekdays are ISO numbers, 1 for Monday to 7 for Sunday.
 */
class StudyCalendar
{
    public const WEEKDAYS = [1 => 'Mon', 2 => 'Tue', 3 => 'Wed', 4 => 'Thu', 5 => 'Fri', 6 => 'Sat', 7 => 'Sun'];

    /** Monday, Wednesday and Friday. */
    public const DEFAULT_WEEKDAYS = [1, 3, 5];

    /** Today in the study time zone, whatever the server's own clock says. */
    public static function today(): string
    {
        return CarbonImmutable::now(config('app.study_timezone'))->toDateString();
    }

    /** The latest start date a plan accepts. */
    public static function latestStart(): string
    {
        return CarbonImmutable::parse(self::today(), 'UTC')->addYear()->toDateString();
    }

    /**
     * The first study days from the start date on, one for each session.
     *
     * @param  list<int>  $weekdays
     * @return list<string>
     */
    public static function dates(string $start, array $weekdays, int $count): array
    {
        // Without a real weekday the loop below would never end.
        if (array_intersect($weekdays, array_keys(self::WEEKDAYS)) === []) {
            return [];
        }

        $dates = [];

        for ($day = CarbonImmutable::parse($start, 'UTC'); count($dates) < $count; $day = $day->addDay()) {
            if (in_array($day->dayOfWeekIso, $weekdays, true)) {
                $dates[] = $day->toDateString();
            }
        }

        return $dates;
    }

    /** "Mon 4 Jan" */
    public static function label(string $date): string
    {
        return CarbonImmutable::parse($date, 'UTC')->format('D j M');
    }

    /** "Monday 4 January 2027" */
    public static function longLabel(string $date): string
    {
        return CarbonImmutable::parse($date, 'UTC')->format('l j F Y');
    }

    /** "Mon 4 Jan 2027" */
    public static function fullLabel(string $date): string
    {
        return CarbonImmutable::parse($date, 'UTC')->format('D j M Y');
    }

    /**
     * "Mon, Wed, Fri"
     *
     * @param  list<int>  $weekdays
     */
    public static function weekdayNames(array $weekdays): string
    {
        return implode(', ', array_intersect_key(self::WEEKDAYS, array_flip($weekdays)));
    }
}
