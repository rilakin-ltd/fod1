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

    public function markReadFor(User $user): void
    {
        $this->messages()
            ->where('sender_id', '!=', $user->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);
    }
}