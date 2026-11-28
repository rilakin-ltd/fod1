<?php

namespace App\Support\Marketplace;

use App\Models\User;
use Illuminate\Support\Carbon;

class InboxPresence
{
    public static function touch(User $user): void
    {
        $now = now();
        $last = $user->last_seen_at;

        if ($last instanceof Carbon && $last->greaterThan($now->copy()->subSeconds(25))) {
            return;
        }

        User::query()->whereKey($user->id)->update(['last_seen_at' => $now]);
        $user->last_seen_at = $now;
    }

    public static function isOnline(?User $user): bool
    {
        if (! $user || ! $user->last_seen_at) {
            return false;
        }

        $seconds = (int) config('marketplace.inbox.presence_online_seconds', 120);

        return $user->last_seen_at->greaterThan(now()->subSeconds($seconds));
    }

    /**
     * @return array{online: bool, label: string, last_seen_at: string|null}
     */
    public static function payload(?User $user): array
    {
        if (! $user) {
            return [
                'online' => false,
                'label' => 'Last active recently',
                'last_seen_at' => null,
            ];
        }

        if (self::isOnline($user)) {
            return [
                'online' => true,
                'label' => 'Online',
                'last_seen_at' => $user->last_seen_at?->toIso8601String(),
            ];
        }

        if ($user->last_seen_at) {
            return [
                'online' => false,
                'label' => 'Last active '.$user->last_seen_at->diffForHumans(),
                'last_seen_at' => $user->last_seen_at->toIso8601String(),
            ];
        }

        return [
            'online' => false,
            'label' => 'Last active recently',
            'last_seen_at' => null,
        ];
    }
}