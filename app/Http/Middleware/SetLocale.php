<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    private const SUPPORTED = ['en', 'ar'];

    public function handle(Request $request, Closure $next): Response
    {
        self::apply($request);

        return $next($request);
    }

    public static function apply(Request $request): void
    {
        $locale = $request->cookie('locale', config('app.locale'));

        if (! in_array($locale, self::SUPPORTED, true)) {
            $locale = config('app.locale');
        }

        // The admin and school areas are written in English only, so their dates
        // and messages stay in English whatever language the visitor chose.
        if ($request->is('admin', 'admin/*', 'school', 'school/*')) {
            $locale = 'en';
        }

        app()->setLocale($locale);
    }
}
