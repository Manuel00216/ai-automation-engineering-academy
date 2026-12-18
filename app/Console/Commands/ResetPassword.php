<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

#[Signature('user:reset-password {email}')]
#[Description('Set a new password for an account (the local pilot has no email reset)')]
class ResetPassword extends Command
{
    public function handle(): int
    {
        $user = User::where('email', strtolower($this->argument('email')))->first();

        if (! $user) {
            $this->error('No account has that email.');

            return self::FAILURE;
        }

        // Asked for, not passed as an argument, so it stays out of shell history.
        $password = (string) $this->secret('New password (8 characters or more)');

        $validator = Validator::make(['password' => $password], ['password' => Password::default()]);

        if ($validator->fails()) {
            $this->error($validator->errors()->first('password'));

            return self::FAILURE;
        }

        $user->forceFill(['password' => $password])->save();
        DB::table(config('session.table'))->where('user_id', $user->getKey())->delete();

        $this->info('Password changed. The account is signed out everywhere.');

        return self::SUCCESS;
    }
}
