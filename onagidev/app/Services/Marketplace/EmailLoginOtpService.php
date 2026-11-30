<?php

namespace App\Services\Marketplace;

use App\Mail\MarketplaceLoginOtpMail;
use App\Models\EmailOtpChallenge;
use App\Models\User;
use App\Support\Mail\SendWithMailbox;
use Illuminate\Support\Facades\Hash;

class EmailLoginOtpService
{
    public function ttlMinutes(): int
    {
        return max(1, (int) config('marketplace.otp_ttl_minutes', 30));
    }

    public function issueAndSend(User $user): void
    {
        EmailOtpChallenge::query()
            ->where('user_id', $user->id)
            ->whereNull('used_at')
            ->delete();

        $code = str_pad((string) random_int(0, 999_999), 6, '0', STR_PAD_LEFT);

        EmailOtpChallenge::query()->create([
            'user_id' => $user->id,
            'code_hash' => Hash::make($code),
            'expires_at' => now()->addMinutes($this->ttlMinutes()),
        ]);

        SendWithMailbox::send('otp', new MarketplaceLoginOtpMail(
            $code,
            $user,
            $this->ttlMinutes(),
        ), $user->email);
    }

    public function verify(User $user, string $code): bool
    {
        $digits = preg_replace('/\D+/', '', $code) ?? '';
        if (strlen($digits) !== 6) {
            return false;
        }

        $challenge = EmailOtpChallenge::query()
            ->where('user_id', $user->id)
            ->whereNull('used_at')
            ->where('expires_at', '>', now())
            ->latest('id')
            ->first();

        if (! $challenge || ! Hash::check($digits, $challenge->code_hash)) {
            return false;
        }

        $challenge->forceFill(['used_at' => now()])->save();

        return true;
    }
}