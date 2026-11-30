<?php

namespace App\Support\Marketplace;

use App\Enums\ListingModerationStatus;
use App\Enums\ListingStatus;
use App\Models\Conversation;
use App\Models\Listing;
use App\Services\Marketplace\CategoryCatalogue;
use Illuminate\Support\Collection;

class FeaturedCategoryRanker
{
    /**
     * Root categories for the home page: ranked by catalogue activity (aligned with popular sellers).
     *
     * Score: listings×3 + min(views, 50k)×0.05 + enquiries×8
     *
     * @return Collection<int, array{slug: string, name: string, icon: string, id: string, listings_count: int}>
     */
    public static function topRoots(int $limit = 8): Collection
    {
        $roots = CategoryCatalog::rootsForViews();
        if ($roots->isEmpty()) {
            return $roots;
        }

        $metrics = self::metricsByRootId(app(CategoryCatalogue::class));

        return $roots
            ->map(function (array $root) use ($metrics) {
                $id = $root['id'];
                $m = $metrics[$id] ?? ['listings' => 0, 'views' => 0, 'enquiries' => 0];
                $root['listings_count'] = $m['listings'];
                $root['_featured_score'] = self::score($m);

                return $root;
            })
            ->sort(function (array $a, array $b) {
                $cmp = $b['_featured_score'] <=> $a['_featured_score'];
                if ($cmp !== 0) {
                    return $cmp;
                }

                return strcasecmp($a['name'], $b['name']);
            })
            ->take($limit)
            ->map(function (array $root) {
                unset($root['_featured_score']);

                return $root;
            })
            ->values();
    }

    /**
     * @param  array{listings: int, views: int, enquiries: int}  $metrics
     */
    public static function score(array $metrics): float
    {
        $listings = (int) ($metrics['listings'] ?? 0);
        $views = min((int) ($metrics['views'] ?? 0), 50000);
        $enquiries = (int) ($metrics['enquiries'] ?? 0);

        return ($listings * 3)
            + ($views * 0.05)
            + ($enquiries * 8);
    }

    /**
     * @return array<string, array{listings: int, views: int, enquiries: int}>
     */
    private static function metricsByRootId(CategoryCatalogue $catalogue): array
    {
        $byRoot = [];

        $add = function (string $categoryId, int $listings, int $views, int $enquiries) use ($catalogue, &$byRoot): void {
            $ancestors = $catalogue->ancestorIdsIncludingSelf($categoryId);
            if ($ancestors === []) {
                return;
            }
            $rootId = $ancestors[0];
            $byRoot[$rootId] ??= ['listings' => 0, 'views' => 0, 'enquiries' => 0];
            $byRoot[$rootId]['listings'] += $listings;
            $byRoot[$rootId]['views'] += $views;
            $byRoot[$rootId]['enquiries'] += $enquiries;
        };

        $listingStats = Listing::query()
            ->publicCatalog()
            ->whereNotNull('category_id')
            ->selectRaw('category_id, COUNT(*) as listing_count, COALESCE(SUM(views_count), 0) as views_sum')
            ->groupBy('category_id')
            ->get();

        foreach ($listingStats as $row) {
            $add(
                (string) $row->category_id,
                (int) $row->listing_count,
                (int) $row->views_sum,
                0,
            );
        }

        $enquiryStats = Conversation::query()
            ->join('listings', 'listings.id', '=', 'conversations.listing_id')
            ->whereNotNull('listings.category_id')
            ->where('listings.status', ListingStatus::Published)
            ->where('listings.moderation_status', ListingModerationStatus::Approved)
            ->where(function ($query) {
                $query->whereNull('listings.expires_at')
                    ->orWhere('listings.expires_at', '>', now());
            })
            ->selectRaw('listings.category_id, COUNT(*) as enquiry_count')
            ->groupBy('listings.category_id')
            ->get();

        foreach ($enquiryStats as $row) {
            $add((string) $row->category_id, 0, 0, (int) $row->enquiry_count);
        }

        return $byRoot;
    }
}