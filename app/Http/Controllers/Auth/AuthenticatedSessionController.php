<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Teachers and schools have separate doors, but whichever one somebody
     * picks, their own account decides where they arrive.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $user = $request->user();

        if ($user->isAdmin()) {
            Auth::logout();

            return redirect()->route('login')->withInput($request->except('password'))->withErrors([
                'email' => __('Please use the admin login page.'),
            ]);
        }

        $account = $user->isTeacher() ? $user->teacher : $user->school;

        if ($account?->status === 'suspended') {
            Auth::logout();

            return redirect()->route('login')->withInput($request->except('password'))->withErrors([
                'email' => $user->isTeacher()
                    ? __('Your account has been suspended. Please contact the administrator.')
                    : __('Your school account has been suspended. Please contact the administrator.'),
            ]);
        }

        $request->session()->regenerate();

        $user->recordLogin($request->ip(), $request->userAgent());

        // Always start at the front: a page asked for before signing in may
        // belong to the other kind of account.
        $request->session()->forget('url.intended');

        return redirect(route($user->isTeacher() ? 'home' : 'school.dashboard', absolute: false));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
