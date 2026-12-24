<?php

namespace App\Learning;

use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

/**
 * What a learner may choose for a study plan: a start date from today on and at
 * least one weekday. The pages and both actions use this one check.
 */
class StudyPlanInput
{
    /**
     * @return array{string, list<int>} The start date and the weekdays in week order.
     *
     * @throws ValidationException
     */
    public static function check(mixed $startDate, mixed $weekdays): array
    {
        $data = Validator::make(
            ['startDate' => $startDate, 'weekdays' => $weekdays],
            [
                'startDate' => [
                    'bail', 'required', 'date_format:Y-m-d',
                    'after_or_equal:'.StudyCalendar::today(),
                    'before_or_equal:'.StudyCalendar::latestStart(),
                ],
                'weekdays' => ['bail', 'required', 'array'],
                'weekdays.*' => ['integer', 'between:1,7'],
            ],
            [
                'startDate.required' => 'Choose a start date.',
                'startDate.date_format' => 'Choose a start date.',
                'startDate.after_or_equal' => 'Choose today or a later date.',
                'startDate.before_or_equal' => 'Choose a date within one year from today.',
                'weekdays.required' => 'Choose at least one study day.',
                'weekdays.array' => 'Choose at least one study day.',
                'weekdays.*.integer' => 'Choose study days from Monday to Sunday.',
                'weekdays.*.between' => 'Choose study days from Monday to Sunday.',
            ],
        )->validate();

        $days = array_values(array_unique(array_map(intval(...), $data['weekdays'])));
        sort($days);

        return [$data['startDate'], $days];
    }
}
