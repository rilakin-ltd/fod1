<?php

namespace App\Models;

use App\Enums\ListingFavouriteType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ListingFavourite extends Model
{
    protected $fillable = [
        'user_id',
        'listing_id',
        'type',
    ];

    protected function casts(): array
    {
        return [
            'type' => ListingFavouriteType::class,
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function listing(): BelongsTo
    {
        return $this->belongsTo(Listing::class);
    }
}