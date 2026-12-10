<?php

namespace App\Http\Controllers\Marketplace\Auth;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Marketplace\RegisterRequest;
use App\Models\User;
use App\Services\Marketplace\EmailLoginOtpService;
use App\Services\Marketplace\RegisterAbuseGuard;
use App\Support\Marketplace\PendingEmailOtp;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RegisterController extends Controller
{
    public function create(RegisterAbuseGuard $abuseGuard): View
    {
        return view('marketplace.auth.register', [
            'requiresCaptcha' => $abuseGuard->requiresCaptcha(request()),
        ]);
    }

    public function store(RegisterRequest $request, EmailLoginOtpService $otpService, RegisterAbuseGuard $abuseGuard): RedirectResponse
    {
        $user = User::query()->create([
            'name' => $request->string('name')->toString(),
            'email' => $request->string('email')->toString(),
            'phone' => $request->string('phone')->toString(),
            'password' => $request->string('password')->toString(),
        ]);
        $user->forceFill([
            'role' => UserRole::Buyer,
            'password_set_at' => now(),
        ])->save();
        $abuseGuard->clearFailures($request);

        event(new Registered($user));

        $otpService->issueAndSend($user);
        PendingEmailOtp::start($user, false, PendingEmailOtp::PURPOSE_REGISTER);

        return redirect()
            ->route('marketplace.verify-email')
            ->with('status', 'We sent a 6-digit code to '.$user->email.'. Enter it below to finish signing up.');
    }
}