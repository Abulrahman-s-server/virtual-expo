<?php

namespace App\Http\Controllers;

use App\Support\DevSignIn;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DevSignInController extends Controller
{
    public function __invoke(Request $request, string $role): RedirectResponse
    {
        abort_unless(DevSignIn::allowed() && isset(DevSignIn::ROLES[$role]), 404);

        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->to($role === 'admin' ? route('admin.login') : route('login', ['as' => $role]));
    }
}
