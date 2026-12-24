<?php

namespace App\Actions\Learning;

use App\Learning\Sessions;
use App\Learning\StudyPlanInput;
use App\Models\StudyPlan;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Writes the learner's next study plan, with new dates only for the sessions not
 * completed yet (ADR-025, AC-M8). Earlier plans are kept, so completed sessions
 * keep their dates. The plan is always the signed-in learner's own.
 */
class ChangeStudyPlan
{
    /**
     * @return StudyPlan|null Null when there was nothing to change.
     *
     * @throws ValidationException
     */
    public function handle(User $user, mixed $startDate, mixed $weekdays): ?StudyPlan
    {
        [$startDate, $weekdays] = StudyPlanInput::check($startDate, $weekdays);

        return DB::transaction(function () use ($user, $startDate, $weekdays) {
            // The plan number is given out while the enrollment row is held, so
            // a change sent twice makes one plan (AC-M9).
            $enrollment = $user->enrollments()->lockForUpdate()->firstOrFail();
            $current = Sessions::currentPlan($enrollment);

            if ($current && $current->start_date->toDateString() === $startDate && $current->weekdays === $weekdays) {
                return null;
            }

            $unfinished = Sessions::unfinished($enrollment);

            if ($unfinished->isEmpty()) {
                return null;
            }

            return $enrollment->addStudyPlan(($current?->number ?? 0) + 1, $startDate, $weekdays, $unfinished);
        });
    }
}
