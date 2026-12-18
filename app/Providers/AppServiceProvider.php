<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Every admin route and action is guarded by this one ability.
        Gate::define('admin', fn (User $user): bool => $user->is_admin);
    }
}
