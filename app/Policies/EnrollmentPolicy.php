<?php

namespace App\Policies;

use App\Models\Enrollment;
use App\Models\User;
use App\Policies\Concerns\OwnRecordsOnly;
use Illuminate\Auth\Access\Response;

class EnrollmentPolicy
{
    use OwnRecordsOnly;

    public function view(User $user, Enrollment $enrollment): Response
    {
        return $this->ownerOnly($user, $enrollment);
    }
}
