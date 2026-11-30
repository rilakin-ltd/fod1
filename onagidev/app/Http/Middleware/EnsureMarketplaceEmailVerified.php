<?php

namespace App\Http\Middleware;

use App\Services\Marketplace\EmailLoginOtpService;
use App\Support\Marketplace\PendingEmailOtp;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureMarketplaceEmailVerified
{
    public function __construct(
        private EmailLoginOtpService $otpService,
    ) {
    }

    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if ($user && $user->email_verified_at === null) {
            Auth::logout();
            $this->otpService->issueAndSend($user);
            PendingEmailOtp::start($user, false);

            return redirect()
                ->route('marketplace.verify-email')
                ->with('status', 'Enter the 6-digit code we sent to '.$user->email.' to continue.');
        }

        return $next($request);
    }
}