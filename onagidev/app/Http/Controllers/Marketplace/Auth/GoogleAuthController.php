<?php

namespace App\Http\Controllers\Marketplace\Auth;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\Marketplace\EmailLoginOtpService;
use App\Services\Marketplace\UserProfileMediaUploader;
use App\Support\Marketplace\PendingEmailOtp;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Contracts\User as GoogleUserContract;
use Laravel\Socialite\Facades\Socialite;
use Symfony\Component\HttpFoundation\RedirectResponse as SymfonyRedirectResponse;

class GoogleAuthController extends Controller
{
    public function __construct(
        private UserProfileMediaUploader $profileMedia,
    ) {
    }

    public function redirect(): SymfonyRedirectResponse|RedirectResponse
    {
        if (! config('services.google.client_id') || ! config('services.google.client_secret')) {
            return redirect()
                ->back()
                ->withErrors(['email' => 'Google sign-in is not configured yet. Use email and password, or ask an administrator to set GOOGLE_CLIENT_ID and GOOGLE_CLIENT_SECRET.']);
        }

        return Socialite::driver('google')
            ->scopes(['openid', 'profile', 'email'])
            ->redirect();
    }

    public function callback(EmailLoginOtpService $otpService): RedirectResponse
    {
        if (! config('services.google.client_id') || ! config('services.google.client_secret')) {
            return redirect()->route('marketplace.login')
                ->withErrors(['email' => 'Google sign-in is not configured yet.']);
        }

        $googleUser = Socialite::driver('google')->user();

        $email = $googleUser->getEmail();
        if (! $email) {
            return redirect()->route('marketplace.login')
                ->withErrors(['email' => 'Google did not provide an email address for this account.']);
        }

        $user = User::query()->where('google_id', $googleUser->getId())->first();

        if (! $user) {
            $user = User::query()->where('email', $email)->first();
        }

        if ($user) {
            $this->linkGoogleAccount($user, $googleUser, $email);
        } else {
            $user = User::query()->create([
                'name' => $googleUser->getName() ?: 'Google user',
                'email' => $email,
                'google_id' => $googleUser->getId(),
                'phone' => null,
                'password' => Hash::make(Str::password(32)),
                'role' => UserRole::Buyer,
            ]);

            $this->importGoogleAvatar($user, $googleUser);
        }

        if ($user->hasVerifiedEmail()) {
            Auth::login($user->fresh(), true);
            request()->session()->regenerate();

            return redirect()->intended(route('marketplace.account'));
        }

        $otpService->issueAndSend($user);
        PendingEmailOtp::start($user, true);

        return redirect()
            ->route('marketplace.verify-email')
            ->with('status', 'We sent a 6-digit code to '.$user->email.'. Enter it to finish signing in.');
    }

    private function linkGoogleAccount(User $user, GoogleUserContract $googleUser, string $email): void
    {
        $user->google_id = $googleUser->getId();

        if ($googleUser->getName()) {
            $user->name = $googleUser->getName();
        }

        if (strcasecmp($user->email, $email) === 0) {
            $user->email = $email;
        }

        $user->save();

        $this->importGoogleAvatar($user, $googleUser);
    }

    private function importGoogleAvatar(User $user, GoogleUserContract $googleUser): void
    {
        $avatarUrl = $googleUser->getAvatar();
        if (! $avatarUrl) {
            return;
        }

        $user->refresh();
        $this->profileMedia->importAvatarFromUrl($user, $avatarUrl, replace: false);
    }
}