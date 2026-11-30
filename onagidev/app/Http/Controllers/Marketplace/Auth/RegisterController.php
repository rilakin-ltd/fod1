<?php

namespace App\Http\Controllers\Marketplace\Auth;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Marketplace\RegisterRequest;
use App\Models\User;
use App\Services\Marketplace\EmailLoginOtpService;
use App\Support\Marketplace\PendingEmailOtp;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RegisterController extends Controller
{
    public function create(): View
    {
        return view('marketplace.auth.register');
    }

    public function store(RegisterRequest $request, EmailLoginOtpService $otpService): RedirectResponse
    {
        $user = User::query()->create([
            'name' => $request->string('name')->toString(),
            'email' => $request->string('email')->toString(),
            'phone' => $request->string('phone')->toString(),
            'password' => $request->string('password')->toString(),
            'role' => UserRole::Buyer,
        ]);

        event(new Registered($user));

        $otpService->issueAndSend($user);
        PendingEmailOtp::start($user, false);

        return redirect()
            ->route('marketplace.verify-email')
            ->with('status', 'We sent a 6-digit code to '.$user->email.'. Enter it below to finish signing up.');
    }
}