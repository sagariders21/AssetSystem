<?php

namespace App\Providers;

use App\Models\Asset;
use App\Models\User;
use App\Policies\AssetPolicy;
use App\Policies\UserPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Asset::class => AssetPolicy::class,
        User::class => UserPolicy::class,
    ];

    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Define Gates for permissions
        Gate::define('manage_users', function (User $user) {
            return $user->hasPermission('manage_users');
        });

        Gate::define('manage_assets', function (User $user) {
            return $user->hasPermission('manage_assets');
        });

        Gate::define('edit_assets', function (User $user) {
            return $user->hasPermission('edit_assets');
        });

        Gate::define('delete_assets', function (User $user) {
            return $user->hasPermission('delete_assets');
        });

        Gate::define('view_history', function (User $user) {
            return $user->hasPermission('view_history');
        });
    }
}
