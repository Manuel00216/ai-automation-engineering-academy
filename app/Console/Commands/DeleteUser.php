<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

#[Signature('user:delete {email}')]
#[Description('Delete an account and every record under it')]
class DeleteUser extends Command
{
    public function handle(): int
    {
        $user = User::where('email', strtolower($this->argument('email')))->first();

        if (! $user) {
            $this->error('No account has that email.');

            return self::FAILURE;
        }

        if (! $this->confirm('Delete this account and every record under it? This cannot be undone.')) {
            $this->info('Nothing was deleted.');

            return self::SUCCESS;
        }

        // Cascading keys remove the learner's records; sessions have no key.
        DB::transaction(function () use ($user) {
            DB::table(config('session.table'))->where('user_id', $user->getKey())->delete();
            $user->delete();
        });

        $this->info('The account and its records were deleted.');

        return self::SUCCESS;
    }
}
