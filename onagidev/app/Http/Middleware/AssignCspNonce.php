<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

class AssignCspNonce
{
    public function handle(Request $request, Closure $next): Response
    {
        if (config('security.csp.enabled', true)) {
            $nonce = base64_encode(random_bytes(16));
            $request->attributes->set('csp_nonce', $nonce);
            View::share('cspNonce', $nonce);
            View::share('cspScriptAttr', ' nonce="'.e($nonce).'"');
        }

        return $next($request);
    }
}