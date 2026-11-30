<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Symfony\Component\HttpFoundation\Response;

class EdgeAwareRateLimit
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! config('security.edge.enabled', true)) {
            return $next($request);
        }

        $maxPerMinute = max(60, (int) config('security.edge.global_requests_per_minute', 240));
        $key = 'edge-rpm:'.sha1($request->ip().'|'.($request->user()?->id ?? 'guest'));

        if (RateLimiter::tooManyAttempts($key, $maxPerMinute)) {
            $retry = RateLimiter::availableIn($key);

            return response(
                'Too many requests. Please slow down and try again shortly.',
                429,
                ['Retry-After' => (string) $retry, 'X-RateLimit-Source' => 'application-edge']
            );
        }

        RateLimiter::hit($key, 60);

        /** @var Response $response */
        $response = $next($request);
        $response->headers->set('X-RateLimit-Source', 'application-edge');

        return $response;
    }
}