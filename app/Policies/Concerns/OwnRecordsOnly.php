<?php

namespace App\Policies\Concerns;

use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Auth\Access\Response;

/**
 * A learner's record belongs to its learner and to nobody else, administrators
 * included. Anyone else gets "Not found", the same as for a missing record, so
 * the answer never says whether it exists (AC-A3).
 */
trait OwnRecordsOnly
{
    protected function ownerOnly(User $user, ?Enrollment $enrollment): Response
    {
        return $enrollment && (int) $enrollment->user_id === (int) $user->getKey()
            ? Response::allow()
            : Response::denyAsNotFound();
    }
}
