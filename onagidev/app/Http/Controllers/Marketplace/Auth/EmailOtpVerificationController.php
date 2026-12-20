<?php

namespace App\Http\Controllers\Marketplace\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Marketplace\VerifyEmailOtpRequest;
use App\Services\Marketplace\AccountLifecycleNotifier;
use App\Services\Marketplace\EmailLoginOtpService;
use App\Support\Marketplace\PendingEmailOtp;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class EmailOtpVerificationController extends Controller
{
    public function show(Request $request): View|RedirectResponse
    {
        $user = PendingEmailOtp::user();
        if (! $user) {
            return redirect()->route('marketplace.login')
                ->withErrors(['email' => 'Your verification session expired. Please sign in again.']);
        }

        return view('marketplace.auth.verify-email', [
            'user' => $user,
            'ttlMinutes' => app(EmailLoginOtpService::class)->ttlMinutes(),
        ]);
    }

    public function store(
        VerifyEmailOtpRequest $request,
        EmailLoginOtpService $otpService,
        AccountLifecycleNotifier $lifecycle,
    ): RedirectResponse
    {
        $user = PendingEmailOtp::user();
        if (! $user) {
            return redirect()->route('marketplace.login')
                ->withErrors(['email' => 'Your verification session expired. Please sign in again.']);
        }

        $result = $otpService->verify($user, $request->string('code')->toString());
        if ($result !== 'valid') {
            $message = $result === 'locked'
                ? 'Too many incorrect attempts. Request a new code to continue.'
                : 'That code is invalid or has expired. Request a new code if needed.';

            return back()->withErrors(['code' => $message]);
        }

        $user->forceFill(['email_verified_at' => now()])->save();

        $sendWelcome = PendingEmailOtp::isRegistration();
        $remember = PendingEmailOtp::remember();
        PendingEmailOtp::clear();

        $user = $user->fresh();

        if ($sendWelcome) {
            $lifecycle->welcomeNewAccount($user);
        }

        Auth::login($user, $remember);
        $request->session()->regenerate();

        return redirect()->intended(route('marketplace.account'))
            ->with('status', 'Email verified. Welcome to '.config('marketplace.short_name', 'LunaMart').'.');
    }

    public function resend(EmailLoginOtpService $otpService): RedirectResponse
    {
        $user = PendingEmailOtp::user();
        if (! $user) {
            return redirect()->route('marketplace.login')
                ->withErrors(['email' => 'Your verification session expired. Please sign in again.']);
        }

        $otpService->issueAndSend($user);

        return back()->with('status', 'A new code was sent to '.$user->email.'.');
    }

    public function cancel(): RedirectResponse
    {
        PendingEmailOtp::clear();

        return redirect()->route('marketplace.login');
    }
}