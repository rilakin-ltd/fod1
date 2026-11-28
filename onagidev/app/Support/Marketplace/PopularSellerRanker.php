<?php

namespace App\Support\Marketplace;

use App\Enums\ListingModerationStatus;
use App\Enums\ListingOfferType;
use App\Enums\ListingStatus;
use App\Enums\SellerStatus;
use App\Enums\SellerType;
use App\Models\SellerProfile;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class PopularSellerRanker
{
    /**
     * Popularity score blends catalogue size, engagement, enquiries, and customer reviews.
     *
     * weights: listings×3 + min(views,50k)×0.05 + enquiries×8 + avg_rating×25 + review_count×4 + verified bonus
     */
    public static function score(SellerProfile $seller): float
    {
        $listings = (int) ($seller->published_listings_count ?? 0);
        $views = min((int) ($seller->total_views_sum ?? 0), 50000);
        $enquiries = (int) ($seller->enquiries_count ?? 0);
        $avgRating = (float) ($seller->average_rating ?? 0);
        $reviewCount = (int) ($seller->reviews_count ?? 0);
        $verifiedBonus = $seller->verified_at ? 10 : 0;

        return ($listings * 3)
            + ($views * 0.05)
            + ($enquiries * 8)
            + ($avgRating * 25)
            + ($reviewCount * 4)
            + $verifiedBonus;
    }

    /**
     * @return Collection<int, SellerProfile>
     */
    public static function popularProductRetailers(int $limit = 8): Collection
    {
        $serviceTypes = [
            SellerType::Consultant->value,
            SellerType::Graduate->value,
            SellerType::ServiceProvider->value,
        ];

        $candidates = self::baseQuery()
            ->where(function (Builder $query) use ($serviceTypes) {
                $query->whereNotIn('seller_type', $serviceTypes)
                    ->orWhereHas('listings', function (Builder $listing) {
                        self::applyPublicCatalog($listing)
                            ->where('offer_type', ListingOfferType::Product);
                    });
            })
            ->get()
            ->filter(function (SellerProfile $seller) {
                return (int) ($seller->product_listings_count ?? 0) > 0;
            });

        return self::rankAndTake($candidates, $limit);
    }

    /**
     * @return Collection<int, SellerProfile>
     */
    public static function popularServiceProviders(int $limit = 8): Collection
    {
        $serviceTypes = [
            SellerType::Consultant,
            SellerType::Graduate,
            SellerType::ServiceProvider,
        ];

        $candidates = self::baseQuery()
            ->where(function (Builder $query) use ($serviceTypes) {
                $query->whereIn('seller_type', $serviceTypes)
                    ->orWhereHas('listings', function (Builder $listing) {
                        self::applyPublicCatalog($listing)
                            ->where('offer_type', ListingOfferType::Service);
                    });
            })
            ->get()
            ->filter(function (SellerProfile $seller) {
                $serviceCount = (int) ($seller->service_listings_count ?? 0);
                $productCount = (int) ($seller->product_listings_count ?? 0);

                return $serviceCount > 0 && $serviceCount >= $productCount;
            });

        return self::rankAndTake($candidates, $limit);
    }

    /**
     * @param  Collection<int, SellerProfile>  $candidates
     * @return Collection<int, SellerProfile>
     */
    private static function rankAndTake(Collection $candidates, int $limit): Collection
    {
        return $candidates
            ->sortByDesc(fn (SellerProfile $seller) => self::score($seller))
            ->take($limit)
            ->values();
    }

    /**
     * @return Builder<SellerProfile>
     */
    private static function baseQuery(): Builder
    {
        return SellerProfile::query()
            ->with(['county', 'user'])
            ->where('status', SellerStatus::Active)
            ->whereHas('listings', fn (Builder $q) => self::applyPublicCatalog($q))
            ->withCount([
                'listings as published_listings_count' => fn (Builder $q) => self::applyPublicCatalog($q),
                'listings as product_listings_count' => fn (Builder $q) => self::applyPublicCatalog($q)
                    ->where('offer_type', ListingOfferType::Product),
                'listings as service_listings_count' => fn (Builder $q) => self::applyPublicCatalog($q)
                    ->where('offer_type', ListingOfferType::Service),
                'conversations as enquiries_count',
                'reviews as reviews_count',
            ])
            ->withSum([
                'listings as total_views_sum' => fn (Builder $q) => self::applyPublicCatalog($q),
            ], 'views_count')
            ->withAvg('reviews as average_rating', 'rating')
            ->limit(60);
    }

    private static function applyPublicCatalog(Builder $query): Builder
    {
        return $query
            ->where('status', ListingStatus::Published)
            ->where('moderation_status', ListingModerationStatus::Approved)
            ->where(function (Builder $q) {
                $q->whereNull('expires_at')->orWhere('expires_at', '>', now());
            });
    }
}