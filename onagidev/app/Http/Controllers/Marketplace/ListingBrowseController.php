<?php

namespace App\Http\Controllers\Marketplace;

use App\Enums\ListingCondition;
use App\Enums\ListingModerationStatus;
use App\Enums\ListingStatus;
use App\Enums\SellerStatus;
use App\Http\Controllers\Controller;
use App\Models\County;
use App\Models\Listing;
use App\Models\SellerProfile;
use App\Services\Marketplace\CategoryCatalogue;
use App\Support\Marketplace\CategoryCatalog;
use App\Support\Marketplace\PublicListingQuery;
use App\Support\Marketplace\ReservedPathSegments;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class ListingBrowseController extends Controller
{
    public function index(Request $request): View
    {
        $listings = PublicListingQuery::fromRequest($request)->paginate(24)->withQueryString();

        $categoryRef = (string) ($request->query('category_id') ?? $request->query('category') ?? '');
        $activeCategory = null;
        if ($categoryRef !== '') {
            $catalogue = app(CategoryCatalogue::class);
            $activeCategory = $catalogue->node($categoryRef)
                ? ['id' => $categoryRef, 'name' => $catalogue->categoryName($categoryRef) ?? $categoryRef]
                : null;
            if ($activeCategory === null) {
                $root = $catalogue->findRootBySlug($categoryRef);
                if ($root) {
                    $activeCategory = ['id' => (string) $root['id'], 'name' => (string) ($root['name'] ?? $categoryRef)];
                }
            }
        }

        $categories = CategoryCatalog::rootsForViews()
            ->sortBy('name', SORT_NATURAL | SORT_FLAG_CASE)
            ->map(function (array $root) {
                $children = CategoryCatalog::directChildrenForBrowse($root['id']);
                foreach ($children as $index => $child) {
                    if ($child['has_children']) {
                        $children[$index]['children'] = CategoryCatalog::directChildrenForBrowse($child['id']);
                    }
                }

                return array_merge($root, [
                    'has_children' => $children !== [],
                    'children' => $children,
                ]);
            })
            ->values();

        return view('marketplace.browse.products-index', [
            'listings' => $listings,
            'query' => $request->query('q', ''),
            'counties' => County::query()->active()->ordered()->get(),
            'conditions' => ListingCondition::cases(),
            'filters' => $request->only(['category', 'category_id', 'county_id', 'condition', 'sort']),
            'categories' => $categories,
            'activeCategory' => $activeCategory,
        ]);
    }

    public function results(Request $request): JsonResponse
    {
        $listings = PublicListingQuery::fromRequest($request)->paginate(24)->withQueryString();

        return response()->json([
            'html' => view('marketplace.browse.partials.products-listings-results', [
                'listings' => $listings,
            ])->render(),
            'total' => $listings->total(),
        ]);
    }

    public function filters(Request $request): View
    {
        $categoryRef = (string) ($request->query('category_id') ?? $request->query('category') ?? '');
        $activeCategory = null;
        if ($categoryRef !== '') {
            $catalogue = app(CategoryCatalogue::class);
            $activeCategory = $catalogue->node($categoryRef)
                ? ['id' => $categoryRef, 'name' => $catalogue->categoryName($categoryRef) ?? $categoryRef]
                : null;
        }

        $categories = CategoryCatalog::rootsForViews()
            ->sortBy('name', SORT_NATURAL | SORT_FLAG_CASE)
            ->values();

        return view('marketplace.browse.products-filters', [
            'query' => $request->query('q', ''),
            'counties' => County::query()->active()->ordered()->get(),
            'conditions' => ListingCondition::cases(),
            'filters' => $request->only(['category', 'category_id', 'county_id', 'condition', 'sort']),
            'categories' => $categories,
            'activeCategory' => $activeCategory,
        ]);
    }

    public function categories(): View
    {
        return view('marketplace.browse.categories-index', [
            'categories' => CategoryCatalog::rootsForViews(),
        ]);
    }

    public function category(string $slug, Request $request): View
    {
        $meta = CategoryCatalog::findBySlug($slug);
        if (! $meta) {
            throw new NotFoundHttpException();
        }

        $category = [
            'id' => $meta['id'],
            'slug' => $meta['slug'],
            'name' => $meta['name'],
            'icon' => $meta['icon'] ?? 'box',
        ];

        $request->merge(['category_id' => $meta['id']]);
        $listings = PublicListingQuery::fromRequest($request)->paginate(24)->withQueryString();

        return view('marketplace.browse.category-show', [
            'category' => $category,
            'listings' => $listings,
        ]);
    }

    public function show(string $slug): View
    {
        $listing = Listing::query()
            ->with(['county', 'sellerProfile.county', 'sellerProfile.user', 'images'])
            ->where('slug', $slug)
            ->publicCatalog()
            ->first();

        if (! $listing) {
            throw new NotFoundHttpException();
        }

        $listing->increment('views_count');

        $user = auth()->user();
        $listing->loadMissing('sellerProfile.user');
        $isOwner = $user && $listing->sellerProfile
            && \App\Support\Marketplace\SellerAccess::canManageListings($user, $listing->sellerProfile);
        $profile = $listing->sellerProfile;
        $sellerOffersPhone = (bool) $profile?->show_public_phone;
        $sellerPhoneForViewer = ($user && $sellerOffersPhone)
            ? $profile?->user?->phone
            : null;

        return view('marketplace.browse.product-show', [
            'listing' => $listing,
            'isOwner' => $isOwner,
            'isLiked' => $listing->isLikedBy($user),
            'isBookmarked' => $listing->isBookmarkedBy($user),
            'sellerPhoneForViewer' => $sellerPhoneForViewer,
            'sellerOffersPhone' => $sellerOffersPhone,
        ]);
    }

    public function shops(): View
    {
        $shops = SellerProfile::query()
            ->with(['county', 'user'])
            ->withCount(['listings as published_listings_count' => function ($query) {
                $query->where('status', ListingStatus::Published)
                    ->where('moderation_status', ListingModerationStatus::Approved);
            }])
            ->where('status', SellerStatus::Active)
            ->orderBy('display_name')
            ->get();

        return view('marketplace.browse.shops-index', [
            'shops' => $shops,
        ]);
    }

    public function shop(string $slug): View
    {
        if (ReservedPathSegments::isReserved($slug)) {
            throw new NotFoundHttpException();
        }

        $profile = SellerProfile::query()
            ->with(['county', 'user'])
            ->withCount([
                'listings as published_listings_count' => function ($query) {
                    $query->where('status', ListingStatus::Published)
                        ->where('moderation_status', ListingModerationStatus::Approved);
                },
                'conversations as enquiries_count',
                'reviews as reviews_count',
            ])
            ->withSum('listings as total_views_sum', 'views_count')
            ->withAvg('reviews as average_rating', 'rating')
            ->where('slug', $slug)
            ->where('status', SellerStatus::Active)
            ->firstOrFail();

        $reviews = $profile->reviews()
            ->with('reviewer')
            ->latest()
            ->limit(20)
            ->get();

        $viewerReview = auth()->check()
            ? $profile->reviews()->where('reviewer_id', auth()->id())->first()
            : null;

        $listings = Listing::query()
            ->publicCatalog()
            ->with(['county', 'sellerProfile', 'images'])
            ->where('seller_profile_id', $profile->id)
            ->latest('published_at')
            ->paginate(24)
            ->withQueryString();

        return view('marketplace.browse.shop-show', [
            'shop' => $profile,
            'listings' => $listings,
            'shopReviews' => $reviews,
            'viewerShopReview' => $viewerReview,
        ]);
    }

    public function locations(): View
    {
        $counts = Listing::query()
            ->publicCatalog()
            ->selectRaw('county_id, COUNT(*) as total')
            ->groupBy('county_id')
            ->pluck('total', 'county_id');

        $counties = County::query()->active()->ordered()->get()->map(fn (County $county) => [
            'name' => $county->name,
            'slug' => $county->slug,
            'id' => $county->id,
            'listings_count' => (int) ($counts[$county->id] ?? 0),
        ]);

        return view('marketplace.browse.locations-index', [
            'counties' => $counties,
        ]);
    }
}