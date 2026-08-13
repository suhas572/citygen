<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        /** @var Response $response */
        $response = $next($request);

        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-Frame-Options', 'DENY');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', 'geolocation=(self), camera=(self), microphone=(self)');
        $response->headers->set('Cache-Control', 'no-store, no-cache, must-revalidate, private');

        if (config('citygen.security.hsts_enabled')) {
            $response->headers->set(
                'Strict-Transport-Security',
                'max-age='.(int) config('citygen.security.hsts_max_age', 31536000).'; includeSubDomains',
            );
        }

        return $response;
    }
}
