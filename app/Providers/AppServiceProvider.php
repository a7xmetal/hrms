<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Cache\RateLimiting\Limit;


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
        //
        RateLimiter::for('api', function ($request) {
            return Limit::perMinute(10)->by(
                $request->user()?->id ?: $request->ip()
                // $request->user() → gets the currently authenticated user (or null if no one is logged in).
                // ?->id → null-safe operator; if there’s no user, it returns null instead of throwing an error.
                // ?: $request->ip() → fallback: if the user ID is null, use the request’s IP address instead.
            );
        });

        RateLimiter::for('login', function ($request) {
            return Limit::perMinute(5)->by($request->ip());
        });
    }
}
