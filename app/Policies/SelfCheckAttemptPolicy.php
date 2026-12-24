<?php

namespace App\Policies;

use App\Models\SelfCheckAttempt;
use App\Models\User;
use App\Policies\Concerns\OwnRecordsOnly;
use Illuminate\Auth\Access\Response;

class SelfCheckAttemptPolicy
{
    use OwnRecordsOnly;

    public function view(User $user, SelfCheckAttempt $attempt): Response
    {
        return $this->ownerOnly($user, $attempt->enrollment);
    }

    public function mark(User $user, SelfCheckAttempt $attempt): Response
    {
        return $this->ownerOnly($user, $attempt->enrollment);
    }
}
