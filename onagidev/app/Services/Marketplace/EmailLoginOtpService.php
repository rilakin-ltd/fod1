<?php

namespace App\Services\Marketplace;

use App\Mail\MarketplaceLoginOtpMail;
use App\Models\EmailOtpChallenge;
use App\Models\User;
use App\Support\Mail\SendWithMailbox;
use Illuminate\Support\Facades\Hash;

class EmailLoginOtpService
{
    public function maxFailedAttempts(): int
    {
        return max(3, (int) config('marketplace.otp_max_failed_attempts', 5));
    }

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
            'failed_attempts' => 0,
        ]);

        SendWithMailbox::send('otp', new MarketplaceLoginOtpMail(
            $code,
            $user,
            $this->ttlMinutes(),
        ), $user->email);
    }

  /**
     * @return 'valid'|'invalid'|'locked'|'missing'
     */
    public function verify(User $user, string $code): string
    {
        $digits = preg_replace('/\D+/', '', $code) ?? '';
        if (strlen($digits) !== 6) {
            return 'invalid';
        }

        $challenge = EmailOtpChallenge::query()
            ->where('user_id', $user->id)
            ->whereNull('used_at')
            ->where('expires_at', '>', now())
            ->latest('id')
            ->first();

        if (! $challenge) {
            return 'missing';
        }

        if ($challenge->failed_attempts >= $this->maxFailedAttempts()) {
            $challenge->forceFill(['used_at' => now()])->save();

            return 'locked';
        }

        if (! Hash::check($digits, $challenge->code_hash)) {
            $challenge->increment('failed_attempts');
            if ($challenge->fresh()->failed_attempts >= $this->maxFailedAttempts()) {
                $challenge->forceFill(['used_at' => now()])->save();

                return 'locked';
            }

            return 'invalid';
        }

        $challenge->forceFill(['used_at' => now()])->save();

        return 'valid';
    }
}