<?php

namespace App\Http\Controllers\Marketplace\Auth;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Symfony\Component\HttpFoundation\RedirectResponse as SymfonyRedirectResponse;

class GoogleAuthController extends Controller
{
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

    public function callback(): RedirectResponse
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
            if (! $user->google_id) {
                $user->google_id = $googleUser->getId();
            }
            if (! $user->name && $googleUser->getName()) {
                $user->name = $googleUser->getName();
            }
            $user->email_verified_at = $user->email_verified_at ?? now();
            $user->save();
        } else {
            $user = User::query()->create([
                'name' => $googleUser->getName() ?: 'Google user',
                'email' => $email,
                'google_id' => $googleUser->getId(),
                'phone' => null,
                'password' => Hash::make(Str::password(32)),
                'role' => UserRole::Buyer,
                'email_verified_at' => now(),
            ]);
        }

        Auth::login($user, true);

        request()->session()->regenerate();

        return redirect()->intended(route('marketplace.account'));
    }
}