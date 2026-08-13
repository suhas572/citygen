<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RequestTiming
{
    public function handle(Request $request, Closure $next): Response
    {
        $start = microtime(true);

        /** @var Response $response */
        $response = $next($request);

        $durationMs = (int) round((microtime(true) - $start) * 1000);
        $response->headers->set('X-Response-Time-Ms', (string) $durationMs);

        $slowThreshold = (int) config('citygen.performance.slow_request_ms', 1500);

        if ($durationMs >= $slowThreshold) {
            logger()->warning('slow_api_request', [
                'path' => $request->path(),
                'duration_ms' => $durationMs,
                'request_id' => $request->attributes->get('request_id'),
            ]);
        }

        return $response;
    }
}
