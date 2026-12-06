<?php

namespace App\Providers;

use App\Models\Task;
use App\Models\User;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::define('view-task', function (User $user, Task $task): bool {
            return $user->isAdmin() || $user->id === $task->user_id;
        });

        Gate::define('manage-task', function (User $user, Task $task): bool {
            return $user->isAdmin() || $user->id === $task->user_id;
        });
    }
}
