<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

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
        // Everyone at a venue can share one Wi-Fi address, so this is set to
        // stop a script flooding the site, not a hall full of people.
        RateLimiter::for('register', fn (Request $request) => Limit::perMinute(100)
            ->by($request->ip())
            ->response(fn () => back()
                ->withInput($request->except('password', 'password_confirmation'))
                ->withErrors(['email' => __('Too many sign-ups right now. Please try again in a minute.')])));

        // Each application can carry a 5 MB CV, so this one is per account.
        RateLimiter::for('apply', fn (Request $request) => Limit::perMinute(10)
            ->by($request->user()?->id ?: $request->ip())
            ->response(fn () => response()->json([
                'message' => __('You are sending applications too quickly. Please wait a minute and try again.'),
            ], 429)));

        View::composer('layouts.admin', function ($view) {
            $user = Auth::user();

            $view->with([
                'adminUnreadCount' => $user ? $user->unreadNotifications()->count() : 0,
                'adminRecentNotifications' => $user ? $user->notifications()->latest()->take(8)->get() : collect(),
            ]);
        });
    }
}
