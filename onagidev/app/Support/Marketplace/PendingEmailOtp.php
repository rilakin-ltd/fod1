<?php

namespace App\Support\Marketplace;

use App\Models\User;

class PendingEmailOtp
{
    public const SESSION_USER = 'marketplace.pending_otp_user_id';

    public const SESSION_REMEMBER = 'marketplace.pending_otp_remember';

    public static function start(User $user, bool $remember = false): void
    {
        session([
            self::SESSION_USER => $user->id,
            self::SESSION_REMEMBER => $remember,
        ]);
    }

    public static function user(): ?User
    {
        $id = session(self::SESSION_USER);

        return $id ? User::query()->find($id) : null;
    }

    public static function remember(): bool
    {
        return (bool) session(self::SESSION_REMEMBER, false);
    }

    public static function clear(): void
    {
        session()->forget([self::SESSION_USER, self::SESSION_REMEMBER]);
    }
}