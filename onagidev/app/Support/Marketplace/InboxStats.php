<?php

namespace App\Support\Marketplace;

use App\Models\Message;
use App\Models\User;

class InboxStats
{
    public static function unreadCount(User $user): int
    {
        return Message::query()
            ->whereNull('read_at')
            ->where('sender_id', '!=', $user->id)
            ->whereHas('conversation', function ($query) use ($user) {
                $query->where(function ($inner) use ($user) {
                    $inner->where('buyer_id', $user->id)
                        ->orWhereHas('sellerProfile', fn ($sellerQuery) => $sellerQuery->where('user_id', $user->id));
                });
            })
            ->count();
    }
}