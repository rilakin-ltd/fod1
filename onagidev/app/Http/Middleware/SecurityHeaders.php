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

        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=(self)');
        $response->headers->set('X-Permitted-Cross-Domain-Policies', 'none');

        if ($request->secure()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        if (config('security.csp.enabled', true)) {
            $nonce = (string) $request->attributes->get('csp_nonce', '');
            if ($nonce !== '') {
                $csp = implode('; ', [
                    "default-src 'self'",
                    "base-uri 'self'",
                    "form-action 'self'",
                    "frame-ancestors 'self'",
                    "img-src 'self' data: blob: https:",
                    "font-src 'self' https://fonts.gstatic.com data:",
                    "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com",
                    "script-src 'self' 'nonce-{$nonce}' https://unpkg.com https://challenges.cloudflare.com https://js.pusher.com https://cdn.jsdelivr.net https://cdnjs.cloudflare.com",
                    "connect-src 'self' https://nominatim.openstreetmap.org https://challenges.cloudflare.com https://*.pusher.com wss:",
                    "frame-src https://challenges.cloudflare.com",
                    "object-src 'none'",
                ]);
                $header = config('security.csp.report_only', false)
                    ? 'Content-Security-Policy-Report-Only'
                    : 'Content-Security-Policy';
                $response->headers->set($header, $csp);
            }
        }

        return $response;
    }
}