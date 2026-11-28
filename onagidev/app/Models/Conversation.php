<?php

namespace App\Models;

use App\Support\Marketplace\SellerAccess;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Conversation extends Model
{
    protected $fillable = [
        'listing_id',
        'buyer_id',
        'seller_profile_id',
        'last_message_at',
        'archived_at',
    ];

    protected function casts(): array
    {
        return [
            'last_message_at' => 'datetime',
            'archived_at' => 'datetime',
        ];
    }

    public function listing(): BelongsTo
    {
        return $this->belongsTo(Listing::class);
    }

    public function buyer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    public function sellerProfile(): BelongsTo
    {
        return $this->belongsTo(SellerProfile::class);
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class)->orderBy('created_at');
    }

    public function latestMessage(): HasOne
    {
        return $this->hasOne(Message::class)->latestOfMany();
    }

    public function includesUser(User $user): bool
    {
        if ($this->buyer_id === $user->id) {
            return true;
        }

        $profile = $this->sellerProfile;
        if (! $profile) {
            return false;
        }

        return SellerAccess::canAccess($user, $profile->id);
    }

    public function otherPartyName(User $user): string
    {
        if ($this->buyer_id === $user->id) {
            return $this->sellerProfile?->display_name ?? 'Seller';
        }

        return $this->buyer?->name ?? 'Buyer';
    }

    public function counterpartyUser(User $viewer): ?User
    {
        if ($this->buyer_id === $viewer->id) {
            $this->loadMissing('sellerProfile.user');

            return $this->sellerProfile?->user;
        }

        $this->loadMissing('buyer');

        return $this->buyer;
    }

    /**
     * Contact details shown in an open inbox thread (participants only).
     *
     * @return array{
     *     label: string,
     *     display_name: string,
     *     email: string|null,
     *     phone: string|null,
     *     shop_name: string|null,
     *     shop_url: string|null,
     *     profile_user: \App\Models\User|null,
     *     seller_profile: \App\Models\SellerProfile|null
     * }
     */
    public function counterpartyContact(User $viewer): array
    {
        $isBuyer = $this->buyer_id === $viewer->id;
        $this->loadMissing(['buyer', 'sellerProfile.user']);

        if ($isBuyer) {
            $seller = $this->sellerProfile;
            $user = $seller?->user;

            return [
                'label' => 'Seller',
                'display_name' => $seller?->display_name ?? $user?->name ?? 'Seller',
                'email' => $user?->email,
                'phone' => $user?->phone,
                'shop_name' => $seller?->display_name,
                'shop_url' => $seller ? route('marketplace.shops.show', $seller->slug) : null,
                'profile_user' => $user,
                'seller_profile' => $seller,
                'presence' => \App\Support\Marketplace\InboxPresence::payload($user),
            ];
        }

        $buyer = $this->buyer;

        return [
            'label' => 'Buyer',
            'display_name' => $buyer?->name ?? 'Buyer',
            'email' => $buyer?->email,
            'phone' => $buyer?->phone,
            'shop_name' => null,
            'shop_url' => null,
            'profile_user' => $buyer,
            'seller_profile' => null,
            'presence' => \App\Support\Marketplace\InboxPresence::payload($buyer),
        ];
    }

    public function markDeliveredFor(User $user): void
    {
        $now = now();

        $this->messages()
            ->where('sender_id', '!=', $user->id)
            ->whereNull('delivered_at')
            ->update(['delivered_at' => $now]);
    }

    public function markReadFor(User $user): void
    {
        $now = now();
        $this->markDeliveredFor($user);

        $this->messages()
            ->where('sender_id', '!=', $user->id)
            ->whereNull('read_at')
            ->update([
                'read_at' => $now,
                'delivered_at' => $now,
            ]);
    }
}