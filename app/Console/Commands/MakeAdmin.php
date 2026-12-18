<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('user:make-admin {email}')]
#[Description('Give an existing account administrator access')]
class MakeAdmin extends Command
{
    public function handle(): int
    {
        $user = User::where('email', strtolower($this->argument('email')))->first();

        if (! $user) {
            $this->error('No account has that email.');

            return self::FAILURE;
        }

        $user->forceFill(['is_admin' => true])->save();
        $this->info('That account is now an administrator.');

        return self::SUCCESS;
    }
}
