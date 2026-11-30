<?php

namespace App\Http\Controllers\Marketplace\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Marketplace\LoginRequest;
use App\Services\Marketplace\EmailLoginOtpService;
use App\Support\Marketplace\PendingEmailOtp;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function create(): View
    {
        return view('marketplace.auth.login');
    }

    public function store(LoginRequest $request, EmailLoginOtpService $otpService): RedirectResponse
    {
        $request->authenticate();

        $user = Auth::user();
        if (! $user) {
            return redirect()->route('marketplace.login');
        }

        if ($user->hasVerifiedEmail()) {
            $request->session()->regenerate();

            return redirect()->intended(route('marketplace.account'));
        }

        $remember = $request->boolean('remember');
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        $otpService->issueAndSend($user);
        PendingEmailOtp::start($user, $remember);

        return redirect()
            ->route('marketplace.verify-email')
            ->with('status', 'We sent a 6-digit code to '.$user->email.'. Enter it to finish signing in.');
    }

    public function destroy(Request $request): RedirectResponse
    {
        auth()->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('marketplace.home');
    }
}