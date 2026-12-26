<?php

namespace App\Support;

/**
 * One click signs out and opens another role's login page, while developing.
 *
 * All three conditions must hold, so a copied setting alone can never open it
 * on the public site: DEV_SIGN_IN is switched on in .env (which is never
 * committed), the environment is "local", and the visitor is on this machine.
 */
class DevSignIn
{
    public const ROLES = ['teacher' => 'Teacher', 'school' => 'School', 'admin' => 'Admin'];

    public static function allowed(): bool
    {
        // The raw connection address: unlike ip(), headers cannot change it.
        return config('app.dev_sign_in') === true
            && app()->environment('local')
            && in_array(request()->server('REMOTE_ADDR'), ['127.0.0.1', '::1'], true)
            && in_array(request()->getHost(), ['localhost', '127.0.0.1', '[::1]'], true);
    }
}
