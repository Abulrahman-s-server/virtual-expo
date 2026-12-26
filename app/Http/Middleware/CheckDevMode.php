<?php

namespace App\Http\Middleware;

use App\Models\SiteSetting;
use App\Support\Maintenance;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckDevMode
{
    /**
     * Paths that stay reachable during maintenance: signing in and out always
     * has to work, and schools can keep preparing their booths. Everyone else,
     * signed in or not, gets the maintenance page.
     */
    private const EXEMPT_PATHS = [
        'login', 'register', 'logout',
        'teacher/login', 'teacher/register',
        'confirm-password',
        'verify-email', 'verify-email/*',
        'email/verification-notification',
        'guest/*',
        'school', 'school/*',
        'lang/*',
        'dev/sign-in/*',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        if ($request->is('admin/*') || $request->is('up') || $request->is(self::EXEMPT_PATHS)) {
            return $next($request);
        }

        $user = $request->user();

        // The account page is part of the school area's menu.
        if ($user?->isAdmin() || ($user?->isSchool() && $request->is('profile'))) {
            return $next($request);
        }

        if (! Maintenance::isOn()) {
            return $next($request);
        }

        $message = SiteSetting::getLocalized('dev_mode_message') ?: __('We\'re making some updates behind the scenes. Please check back soon.');

        // A CV sent from a page that was already open: say why it did not go.
        if ($request->expectsJson()) {
            return response()->json(['message' => $message], 503);
        }

        return response()->view('dev-mode', ['message' => $message, 'endsAt' => Maintenance::endsAt()], 503);
    }
}
