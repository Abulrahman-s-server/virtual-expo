<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * When the site's own address is https, a visitor who typed it without the
 * "s" is moved over before they can enter a password or send a CV in the open.
 */
class ForceHttps
{
    public function handle(Request $request, Closure $next): Response
    {
        $moves = str_starts_with((string) config('app.url'), 'https://')
            && ! $request->secure()
            // Behind a load balancer the visitor may be on https already.
            && ! $request->headers->has('X-Forwarded-Proto')
            && $request->isMethodSafe()
            && ! $request->is('up');

        return $moves
            ? redirect()->to('https://'.$request->getHost().$request->getRequestUri())
            : $next($request);
    }
}
