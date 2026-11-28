<?php

namespace App\Support\Marketplace;

use App\Models\Conversation;
use App\Models\User;
use Illuminate\Support\Facades\Cache;

class InboxTyping
{
    public static function pulse(Conversation $conversation, User $user): void
    {
        if (! $conversation->includesUser($user)) {
            return;
        }

        $ttl = (int) config('marketplace.inbox.typing_ttl_seconds', 5);

        Cache::put(
            self::cacheKey($conversation->id, $user->id),
            true,
            now()->addSeconds($ttl)
        );
    }

    public static function isTyping(Conversation $conversation, User $viewer): bool
    {
        $counterparty = $conversation->counterpartyUser($viewer);
        if (! $counterparty) {
            return false;
        }

        return Cache::get(self::cacheKey($conversation->id, $counterparty->id)) === true;
    }

    public static function typingLabel(Conversation $conversation, User $viewer): ?string
    {
        if (! self::isTyping($conversation, $viewer)) {
            return null;
        }

        $counterparty = $conversation->counterpartyUser($viewer);

        return ($counterparty?->name ?? 'Contact').' is typing…';
    }

    private static function cacheKey(int $conversationId, int $userId): string
    {
        return 'marketplace.inbox.typing.'.$conversationId.'.'.$userId;
    }
}