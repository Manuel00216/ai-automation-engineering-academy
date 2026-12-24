<?php

use App\Learning\StudyCalendar;

it('gives each study day one session, across months and years', function () {
    // Thursday 31 December 2026, studying Thursday and Monday.
    expect(StudyCalendar::dates('2026-12-31', [1, 4], 4))
        ->toBe(['2026-12-31', '2027-01-04', '2027-01-07', '2027-01-11']);
});

it('waits for the first ticked day when the start date is not one', function () {
    expect(StudyCalendar::dates('2027-01-05', [1], 2))->toBe(['2027-01-11', '2027-01-18']);
});

it('gives no dates when no real weekday is ticked', function () {
    expect(StudyCalendar::dates('2027-01-04', [], 7))->toBe([])
        ->and(StudyCalendar::dates('2027-01-04', [0, 8], 7))->toBe([]);
});

it('writes dates and weekdays the way the pages show them', function () {
    expect(StudyCalendar::label('2027-01-04'))->toBe('Mon 4 Jan')
        ->and(StudyCalendar::fullLabel('2027-01-04'))->toBe('Mon 4 Jan 2027')
        ->and(StudyCalendar::weekdayNames([1, 3, 5]))->toBe('Mon, Wed, Fri');
});
