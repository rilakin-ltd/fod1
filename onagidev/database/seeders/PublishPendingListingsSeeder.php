<?php

namespace Database\Seeders;

use App\Enums\ListingModerationStatus;
use App\Enums\ListingStatus;
use App\Models\Listing;
use Illuminate\Database\Seeder;

/**
 * One-off helper: publish listings that were left in the old admin-review queue.
 */
class PublishPendingListingsSeeder extends Seeder
{
    public function run(): void
    {
        Listing::query()
            ->whereIn('status', [ListingStatus::Pending, ListingStatus::Draft])
            ->where('moderation_status', ListingModerationStatus::Pending)
            ->each(function (Listing $listing) {
                $listing->update([
                    'status' => ListingStatus::Published,
                    'moderation_status' => ListingModerationStatus::Approved,
                    'published_at' => $listing->published_at ?? now(),
                    'rejection_reason' => null,
                ]);
            });
    }
}