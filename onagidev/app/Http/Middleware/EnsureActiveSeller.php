<?php

namespace App\Http\Middleware;

use App\Enums\SellerStatus;
use App\Support\Marketplace\SellerAccess;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureActiveSeller
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        $profile = $user ? SellerAccess::workspace($user) : null;

        if (! $profile) {
            if ($user?->hasSellerAccess()) {
                return redirect()
                    ->route('marketplace.account')
                    ->with('status', 'Your shop must be active before you can use the seller workspace.');
            }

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