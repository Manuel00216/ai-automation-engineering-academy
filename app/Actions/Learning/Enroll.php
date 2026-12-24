<?php

namespace App\Actions\Learning;

use App\Learning\Sessions;
use App\Learning\StudyPlanInput;
use App\Models\CurriculumVersion;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Pins the latest published version and writes plan 1, with a planned date for
 * every session (AC-E1). A learner enrolls once: a second request finds the
 * first enrollment and changes nothing (AC-E2).
 */
class Enroll
{
    /**
     * @throws ValidationException
     */
    public function handle(User $user, mixed $startDate, mixed $weekdays): Enrollment
    {
        return DB::transaction(function () use ($user, $startDate, $weekdays) {
            // Holding the learner's own row makes two requests that arrive
            // together take turns. The unique key on enrollments backs this up.
            User::query()->whereKey($user->getKey())->lockForUpdate()->sole();

            if ($existing = $user->enrollments()->first()) {
                return $existing;
            }

            [$startDate, $weekdays] = StudyPlanInput::check($startDate, $weekdays);

            $version = CurriculumVersion::latestPublished()
                ?? throw ValidationException::withMessages(['curriculum' => 'No curriculum is published yet.']);

            $enrollment = $user->enrollments()->create([
                'program_id' => $version->program_id,
                'curriculum_version_id' => $version->getKey(),
                'enrolled_at' => now(),
            ]);

            $enrollment->addStudyPlan(1, $startDate, $weekdays, Sessions::of($version));

            return $enrollment;
        });
    }
}
