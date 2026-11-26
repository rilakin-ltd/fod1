<?php

namespace App\Models;

use App\Enums\SellerMemberRole;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SellerProfileMember extends Model
{
    protected $fillable = [
        'seller_profile_id',
        'user_id',
        'role',
        'invited_by_user_id',
    ];

    protected function casts(): array
    {
        return [
            'role' => SellerMemberRole::class,
        ];
    }

    public function sellerProfile(): BelongsTo
    {
        return $this->belongsTo(SellerProfile::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function invitedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'invited_by_user_id');
    }
}