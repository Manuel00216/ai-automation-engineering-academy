<?php

namespace App\Policies;

use App\Models\ActivityCompletion;
use App\Models\User;
use App\Policies\Concerns\OwnRecordsOnly;
use Illuminate\Auth\Access\Response;

class ActivityCompletionPolicy
{
    use OwnRecordsOnly;

    public function view(User $user, ActivityCompletion $completion): Response
    {
        return $this->ownerOnly($user, $completion->enrollment);
    }
}
