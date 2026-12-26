<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;

class TeacherAuthController extends Controller
{
    public function create(): RedirectResponse
    {
        return redirect()->route('login', ['as' => 'teacher']);
    }

    public function store(LoginRequest $request, AuthenticatedSessionController $signIn): RedirectResponse
    {
        return $signIn->store($request);
    }
}
