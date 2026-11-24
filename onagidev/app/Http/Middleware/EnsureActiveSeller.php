<?php

namespace App\Http\Middleware;

use App\Enums\SellerStatus;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureActiveSeller
{
    public function handle(Request $request, Closure $next): Response
    {
        $profile = $request->user()?->sellerProfile;

        if (! $profile) {
            return redirect()
                ->route('marketplace.seller.onboarding')
                ->with('status', 'Complete seller onboarding before managing listings.');
        }

        if ($profile->status !== SellerStatus::Active) {
            return redirect()
                ->route('marketplace.account')
                ->with('status', 'Your seller profile must be active before you can publish listings.');
        }

        return $next($request);
    }
}