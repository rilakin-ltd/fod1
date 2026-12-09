<?php

namespace App\Http\Controllers\Marketplace\Auth;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\Marketplace\AccountLifecycleNotifier;
use App\Services\Marketplace\EmailLoginOtpService;
use App\Services\Marketplace\UserProfileMediaUploader;
use App\Support\Marketplace\PendingEmailOtp;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Contracts\User as GoogleUserContract;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\InvalidStateException;
use Symfony\Component\HttpFoundation\RedirectResponse as SymfonyRedirectResponse;
use Throwable;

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
            ->redirectUrl($this->googleRedirectUri())
            ->redirect();
    }

    public function callback(EmailLoginOtpService $otpService, AccountLifecycleNotifier $lifecycle): RedirectResponse
    {
        if (! config('services.google.client_id') || ! config('services.google.client_secret')) {
            return redirect()->route('marketplace.login')
                ->withErrors(['email' => 'Google sign-in is not configured yet.']);
        }

        try {
            $googleUser = Socialite::driver('google')
                ->redirectUrl($this->googleRedirectUri())
                ->user();
        } catch (InvalidStateException) {
            return redirect()->route('marketplace.login')
                ->withErrors(['email' => 'Google sign-in expired. Open sign-in again and complete it in the same browser tab.']);
        } catch (Throwable $e) {
            report($e);

            return redirect()->route('marketplace.login')
                ->withErrors(['email' => 'Google sign-in could not be completed. Check GOOGLE_REDIRECT_URI matches this site URL in Google Cloud Console.']);
        }

        $email = $googleUser->getEmail();
        if (! $email) {
            return redirect()->route('marketplace.login')
                ->withErrors(['email' => 'Google did not provide an email address for this account.']);
        }

        $user = User::query()->where('google_id', $googleUser->getId())->first();

        if (! $user) {
            $user = User::query()->where('email', $email)->first();
        }

        $isNewAccount = false;

        if ($user) {
            $this->linkGoogleAccount($user, $googleUser, $email);
        } else {
            $isNewAccount = true;
            $user = User::query()->create([
                'name' => $googleUser->getName() ?: 'Google user',
                'email' => $email,
                'google_id' => $googleUser->getId(),
                'phone' => null,
                'password' => Hash::make(Str::password(32)),
            ]);
            $user->forceFill([
                'role' => UserRole::Buyer,
                'email_verified_at' => now(),
            ])->save();

            $this->importGoogleAvatar($user, $googleUser);
        }

        if ($user->hasVerifiedEmail()) {
            $user = $user->fresh();

            if ($isNewAccount) {
                $lifecycle->welcomeNewAccount($user);
            }

            Auth::login($user, true);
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
            $user->email_verified_at = $user->email_verified_at ?? now();
        }

        $user->save();

        $this->importGoogleAvatar($user, $googleUser);
    }

    private function googleRedirectUri(): string
    {
        $fromRequest = route('marketplace.auth.google.callback', [], true);
        $configured = trim((string) config('services.google.redirect', ''));

        if ($configured === '') {
            return $fromRequest;
        }

        $requestHost = strtolower((string) parse_url($fromRequest, PHP_URL_HOST));
        $configuredHost = strtolower((string) parse_url($configured, PHP_URL_HOST));

        if ($requestHost !== '' && $configuredHost !== '' && $requestHost === $configuredHost) {
            $configuredPath = rtrim((string) parse_url($configured, PHP_URL_PATH), '/');
            $requestPath = rtrim((string) parse_url($fromRequest, PHP_URL_PATH), '/');

            if ($configuredPath === $requestPath) {
                return $configured;
            }

            return $fromRequest;
        }

        $loopbackHosts = ['localhost', '127.0.0.1', '[::1]'];
        if (
            in_array($requestHost, $loopbackHosts, true)
            && in_array($configuredHost, $loopbackHosts, true)
        ) {
            return $configured;
        }

        return $fromRequest;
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