<?php

namespace App\Support\Marketplace;

use App\Models\Message;
use App\Models\SellerProfileMember;
use App\Models\User;

class InboxStats
{
    public static function unreadCount(User $user): int
    {
        return Message::query()
            ->whereNull('read_at')
            ->where('sender_id', '!=', $user->id)
            ->whereHas('conversation', function ($query) use ($user) {
                $sellerIds = SellerProfileMember::query()
                    ->where('user_id', $user->id)
                    ->pluck('seller_profile_id');
                if ($user->sellerProfile) {
                    $sellerIds = $sellerIds->push($user->sellerProfile->id);
                }

                $query->where(function ($inner) use ($user, $sellerIds) {
                    $inner->where('buyer_id', $user->id);
                    if ($sellerIds->isNotEmpty()) {
                        $inner->orWhereIn('seller_profile_id', $sellerIds->unique());
                    }
                });
            })
            ->count();
    }
}