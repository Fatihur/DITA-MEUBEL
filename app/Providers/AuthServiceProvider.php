<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [];

    public function boot(): void
    {
        Gate::define('pemilik', function ($user) {
            return $user->role === 'pemilik';
        });

        Gate::define('kasir', function ($user) {
            return $user->role === 'kasir';
        });
    }
}
