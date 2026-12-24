<?php

namespace App\Policies;

use App\Models\Submission;
use App\Models\User;
use App\Policies\Concerns\OwnRecordsOnly;
use Illuminate\Auth\Access\Response;

class SubmissionPolicy
{
    use OwnRecordsOnly;

    public function view(User $user, Submission $submission): Response
    {
        return $this->ownerOnly($user, $submission->enrollment);
    }
}
