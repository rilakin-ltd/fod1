<?php

namespace App\Http\Controllers\Marketplace\Seller;

use App\Enums\ListingModerationStatus;
use App\Enums\ListingOfferType;
use App\Enums\ListingStatus;
use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\Listing;
use App\Services\Marketplace\ListingPublisher;
use App\Support\Marketplace\InboxStats;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private ListingPublisher $publisher,
    ) {
    }

    public function index(Request $request): View
    {
        $user = $request->user();
        $seller = $user->sellerProfile;
        $sellerId = $seller->id;

        $baseQuery = Listing::query()->where('seller_profile_id', $sellerId);

        $stats = [
            'total' => (clone $baseQuery)->count(),
            'draft' => (clone $baseQuery)->where('status', ListingStatus::Draft)->count(),
            'published' => (clone $baseQuery)->where('status', ListingStatus::Published)->count(),
            'pending_review' => (clone $baseQuery)->where('moderation_status', ListingModerationStatus::Pending)->count(),
            'sold' => (clone $baseQuery)->where('status', ListingStatus::Sold)->count(),
            'products' => (clone $baseQuery)->where('offer_type', ListingOfferType::Product)->count(),
            'services' => (clone $baseQuery)->where('offer_type', ListingOfferType::Service)->count(),
            'views' => (int) (clone $baseQuery)->sum('views_count'),
            'inbox_unread' => InboxStats::unreadCount($user),
            'active' => $seller->activePublishedListingsCount(),
            'max_active' => $this->publisher->maxActiveListings(),
        ];

        $recentListings = Listing::query()
            ->with(['category', 'county'])
            ->where('seller_profile_id', $sellerId)
            ->latest()
            ->limit(6)
            ->get();

        $recentEnquiries = Conversation::query()
            ->with(['listing', 'buyer', 'latestMessage'])
            ->where('seller_profile_id', $sellerId)
            ->whereNull('archived_at')
            ->latest('last_message_at')
            ->limit(5)
            ->get();

        return view('marketplace.seller.dashboard', [
            'seller' => $seller,
            'stats' => $stats,
            'recentListings' => $recentListings,
            'recentEnquiries' => $recentEnquiries,
        ]);
    }
}