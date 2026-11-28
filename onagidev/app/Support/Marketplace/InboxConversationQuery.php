<?php

namespace App\Support\Marketplace;

use App\Models\Conversation;
use App\Models\SellerProfileMember;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

class InboxConversationQuery
{
    /**
     * @return Builder<Conversation>
     */
    public static function forUser(User $user, bool $archived = false): Builder
    {
        $managedSellerIds = SellerProfileMember::query()
            ->where('user_id', $user->id)
            ->pluck('seller_profile_id');
        if ($user->sellerProfile) {
            $managedSellerIds = $managedSellerIds->push($user->sellerProfile->id);
        }

        return Conversation::query()
            ->with(['listing.images', 'buyer', 'sellerProfile.user', 'latestMessage'])
            ->withCount([
                'messages as unread_messages_count' => function ($query) use ($user) {
                    $query->where('sender_id', '!=', $user->id)->whereNull('read_at');
                },
            ])
            ->where(function ($query) use ($user, $managedSellerIds) {
                $query->where('buyer_id', $user->id);
                if ($managedSellerIds->isNotEmpty()) {
                    $query->orWhereIn('seller_profile_id', $managedSellerIds->unique());
                }
            })
            ->when($archived, fn ($q) => $q->whereNotNull('archived_at'))
            ->when(! $archived, fn ($q) => $q->whereNull('archived_at'))
            ->orderByDesc('last_message_at');
    }
}