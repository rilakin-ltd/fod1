<?php

namespace App\Http\Controllers\Marketplace\Admin;

use App\Enums\ListingModerationStatus;
use App\Enums\ListingStatus;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\Listing;
use App\Models\ListingFavourite;
use App\Models\SellerProfile;
use App\Models\User;
use App\Services\Marketplace\CategoryCatalogue;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(CategoryCatalogue $catalogue): View
    {
        $users = User::query()
            ->selectRaw('role, count(*) as total')
            ->groupBy('role')
            ->get()
            ->mapWithKeys(fn ($row) => [$row->getRawOriginal('role') => (int) $row->total]);

        $listingStatuses = Listing::query()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->get()
            ->mapWithKeys(fn ($row) => [$row->getRawOriginal('status') => (int) $row->total]);

        $pendingModeration = Listing::query()
            ->where('moderation_status', ListingModerationStatus::Pending)
            ->whereIn('status', [ListingStatus::Pending, ListingStatus::Draft])
            ->count();

        $publishedListings = (int) ($listingStatuses[ListingStatus::Published->value] ?? 0);

        $stats = [
            'users' => User::query()->count(),
            'buyers' => (int) ($users[UserRole::Buyer->value] ?? 0),
            'sellers' => (int) ($users[UserRole::Seller->value] ?? 0),
            'admins' => (int) ($users[UserRole::Admin->value] ?? 0),
            'shops' => SellerProfile::query()->count(),
            'listings_total' => Listing::query()->count(),
            'listings_published' => $publishedListings,
            'listings_draft' => (int) ($listingStatuses[ListingStatus::Draft->value] ?? 0),
            'listings_pending' => (int) ($listingStatuses[ListingStatus::Pending->value] ?? 0),
            'listings_rejected' => (int) ($listingStatuses[ListingStatus::Rejected->value] ?? 0),
            'listings_sold' => (int) ($listingStatuses[ListingStatus::Sold->value] ?? 0),
            'pending_moderation' => $pendingModeration,
            'conversations' => Conversation::query()->count(),
            'favourites' => ListingFavourite::query()->count(),
            'listing_views' => (int) Listing::query()->sum('views_count'),
        ];

        $recentListings = Listing::query()
            ->with(['sellerProfile'])
            ->latest()
            ->limit(8)
            ->get();

        $recentShops = SellerProfile::query()
            ->with('user')
            ->latest()
            ->limit(6)
            ->get();

        return view('marketplace.admin.dashboard', [
            'stats' => $stats,
            'catalogue' => $catalogue->adminCatalogueSnapshot(),
            'recentListings' => $recentListings,
            'recentShops' => $recentShops,
        ]);
    }
}