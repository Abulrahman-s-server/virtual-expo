<?php

namespace App\Exceptions;

use App\Http\Middleware\SetLocale;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * A form is refused with status 419 when its page was left open too long, or
 * when somebody signed in or out in another tab. Explain that and let them
 * carry on, instead of leaving them on a dead-end error page.
 */
class ExpiredPageResponse
{
    private const SIGN_IN_FORMS = ['login', 'teacher/login', 'admin/login', 'register', 'teacher/register'];

    public static function for(Request $request): Response
    {
        // The form check runs before the language is chosen.
        SetLocale::apply($request);

        if ($request->expectsJson()) {
            return response()->json(['message' => __('This page has expired. Please refresh it and try again.')], 419);
        }

        $user = $request->user();

        if ($user && $request->is(self::SIGN_IN_FORMS)) {
            $home = match (true) {
                $user->isAdmin() => 'admin.dashboard',
                $user->isSchool() => 'school.dashboard',
                default => 'home',
            };

            return redirect()->route($home)->with('status', __('You are already signed in as :name. Log out first to use another account.', ['name' => $user->name]));
        }

        $input = collect($request->post())->except(['_token', '_method', 'password', 'password_confirmation', 'current_password'])->all();

        return back()->withInput($input)->with('status', __('This page was open for a while, so it was refreshed. Please try again.'));
    }
}
