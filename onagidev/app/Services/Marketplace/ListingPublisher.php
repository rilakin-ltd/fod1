<?php

namespace App\Services\Marketplace;

use App\Enums\ListingModerationStatus;
use App\Enums\ListingStatus;
use App\Models\Listing;
use App\Models\MarketplaceSetting;
use App\Models\SellerProfile;
use Illuminate\Validation\ValidationException;

class ListingPublisher
{
    public function maxActiveListings(): int
    {
        $max = MarketplaceSetting::getValue('max_free_listings');

        return is_numeric($max) ? (int) $max : 20;
    }

    public function assertCanPublish(SellerProfile $seller): void
    {
        if ($seller->activePublishedListingsCount() >= $this->maxActiveListings()) {
            throw ValidationException::withMessages([
                'listing' => 'You have reached the maximum number of active listings for your current plan.',
            ]);
        }
    }

    public function requiresModeration(): bool
    {
        if (MarketplaceSetting::query()->where('key', 'listing_moderation')->exists()) {
            return MarketplaceSetting::getBool('listing_moderation');
        }

        return (bool) config('marketplace.settings.listing_moderation', false);
    }

    public function submit(Listing $listing): void
    {
        $this->assertCanPublish($listing->sellerProfile);

        if ($this->requiresModeration()) {
            $listing->fill([
                'status' => ListingStatus::Pending,
                'moderation_status' => ListingModerationStatus::Pending,
                'rejection_reason' => null,
            ])->save();

            return;
        }

        $listing->fill([
            'status' => ListingStatus::Published,
            'moderation_status' => ListingModerationStatus::Approved,
            'published_at' => $listing->published_at ?? now(),
            'rejection_reason' => null,
        ])->save();
    }

    public function approve(Listing $listing): void
    {
        $this->assertCanPublish($listing->sellerProfile);

        $listing->update([
            'status' => ListingStatus::Published,
            'moderation_status' => ListingModerationStatus::Approved,
            'published_at' => $listing->published_at ?? now(),
            'rejection_reason' => null,
        ]);
    }

    public function reject(Listing $listing, string $reason): void
    {
        $listing->update([
            'status' => ListingStatus::Rejected,
            'moderation_status' => ListingModerationStatus::Rejected,
            'rejection_reason' => $reason,
        ]);
    }
}