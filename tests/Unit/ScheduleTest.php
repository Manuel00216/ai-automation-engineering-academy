<?php

use App\Learning\Schedule;

// The rule of ADR-026. Lessons 1, 2 and 3 are planned for 4, 6 and 8 January.
$plan = [1 => '2027-01-04', 2 => '2027-01-06', 3 => '2027-01-08'];

it('reads the schedule from the plan and the completed sessions (AC-M6)', function (string $today, array $completed, int $difference) use ($plan) {
    expect(Schedule::difference($plan, $completed, $today))->toBe($difference);
})->with([
    'the first session is planned today, not done' => ['2027-01-04', [], 0],
    'the first session is planned today, done' => ['2027-01-04', [1], 0],
    'two sessions are past and not done' => ['2027-01-07', [], -2],
    'two sessions are past, one is done' => ['2027-01-07', [2], -1],
    'nothing is planned yet, one is done' => ['2027-01-03', [1], 1],
    'two done on the first day' => ['2027-01-04', [1, 2], 1],
    'all done after the last date' => ['2027-01-11', [1, 2, 3], 0],
    'all done before the first date' => ['2027-01-03', [1, 2, 3], 3],
    'a session from an earlier plan does not count' => ['2027-01-05', [9], -1],
]);

it('reads behind on the day after the only due session, and on track once it is done (AC-M2)', function () use ($plan) {
    expect(Schedule::difference($plan, [], '2027-01-05'))->toBe(-1)
        ->and(Schedule::difference($plan, [1], '2027-01-05'))->toBe(0);
});

it('says the difference in words', function (int $difference, string $words) {
    expect(Schedule::label($difference))->toBe($words);
})->with([
    [0, 'On track'],
    [-1, 'Behind by 1 session'],
    [-2, 'Behind by 2 sessions'],
    [1, 'Ahead by 1 session'],
    [3, 'Ahead by 3 sessions'],
]);
