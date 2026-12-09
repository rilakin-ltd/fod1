<?php

namespace App\Support\Marketplace;

use App\Models\User;

class PendingEmailOtp
{
    public const SESSION_USER = 'marketplace.pending_otp_user_id';

    public const SESSION_REMEMBER = 'marketplace.pending_otp_remember';

    public const SESSION_PURPOSE = 'marketplace.pending_otp_purpose';

    public const PURPOSE_REGISTER = 'register';

    public const PURPOSE_LOGIN = 'login';

    public const PURPOSE_EMAIL_CHANGE = 'email_change';

    public static function start(User $user, bool $remember = false, string $purpose = self::PURPOSE_LOGIN): void
    {
        session([
            self::SESSION_USER => $user->id,
            self::SESSION_REMEMBER => $remember,
            self::SESSION_PURPOSE => $purpose,
        ]);
    }

    public static function purpose(): string
    {
        return (string) session(self::SESSION_PURPOSE, self::PURPOSE_LOGIN);
    }

    public static function isRegistration(): bool
    {
        return self::purpose() === self::PURPOSE_REGISTER;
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
        session()->forget([self::SESSION_USER, self::SESSION_REMEMBER, self::SESSION_PURPOSE]);
    }
}