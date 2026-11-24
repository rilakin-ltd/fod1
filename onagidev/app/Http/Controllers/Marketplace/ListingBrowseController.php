<?php

namespace App\Http\Controllers\Marketplace;

use App\Http\Controllers\Controller;
use App\Enums\SellerStatus;
use App\Models\County;
use App\Models\SellerProfile;
use App\Services\Marketplace\DemoCatalog;
use App\Support\Marketplace\CategoryCatalog;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class ListingBrowseController extends Controller
{
    public function index(Request $request): View
    {
        $query = strtolower(trim((string) $request->query('q', '')));
        $listings = DemoCatalog::listings();

        if ($query !== '') {
            $listings = array_values(array_filter($listings, function (array $listing) use ($query) {
                return str_contains(strtolower($listing['title']), $query)
                    || str_contains(strtolower($listing['county']), $query)
                    || str_contains(strtolower($listing['shop_name']), $query);
            }));
        }

        return view('marketplace.browse.products-index', [
            'listings' => $listings,
            'query' => $request->query('q', ''),
        ]);
    }

    public function categories(): View
    {
        return view('marketplace.browse.categories-index', [
            'categories' => CategoryCatalog::rootsForViews(),
        ]);
    }

    public function category(string $slug): View
    {
        $dbCategory = CategoryCatalog::findBySlug($slug);
        $category = $dbCategory
            ? ['slug' => $dbCategory->slug, 'name' => $dbCategory->name, 'icon' => $dbCategory->icon ?? 'box']
            : collect(config('marketplace.categories', []))->firstWhere('slug', $slug);

        if (! $category) {
            throw new NotFoundHttpException();
        }

        return view('marketplace.browse.category-show', [
            'category' => $category,
            'listings' => DemoCatalog::listingsForCategory($slug),
        ]);
    }

    public function show(string $slug): View
    {
        $listing = DemoCatalog::findListing($slug);
        if (! $listing) {
            throw new NotFoundHttpException();
        }

        return view('marketplace.browse.product-show', [
            'listing' => $listing,
        ]);
    }

    public function shops(): View
    {
        $shops = SellerProfile::query()
            ->with('county')
            ->where('status', SellerStatus::Active)
            ->orderBy('display_name')
            ->get()
            ->map(fn (SellerProfile $profile) => [
                'slug' => $profile->slug,
                'name' => $profile->display_name,
                'county' => $profile->county?->name ?? '',
                'listings_count' => DemoCatalog::listingsForShop($profile->slug) !== []
                    ? count(DemoCatalog::listingsForShop($profile->slug))
                    : 0,
                'verified' => $profile->verified_at !== null,
            ]);

        if ($shops->isEmpty()) {
            $shops = collect(DemoCatalog::shops());
        }

        return view('marketplace.browse.shops-index', [
            'shops' => $shops,
        ]);
    }

    public function shop(string $slug): View
    {
        $profile = SellerProfile::query()->with('county')->where('slug', $slug)->first();
        if ($profile) {
            $listings = DemoCatalog::listingsForShop($slug);

            return view('marketplace.browse.shop-show', [
                'shop' => [
                    'slug' => $profile->slug,
                    'name' => $profile->display_name,
                    'county' => $profile->county?->name ?? '',
                    'listings_count' => count($listings),
                    'verified' => $profile->verified_at !== null,
                    'description' => $profile->description,
                ],
                'listings' => $listings,
                'isDbShop' => true,
            ]);
        }

        $shop = DemoCatalog::findShop($slug);
        if (! $shop) {
            throw new NotFoundHttpException();
        }

        return view('marketplace.browse.shop-show', [
            'shop' => $shop,
            'listings' => DemoCatalog::listingsForShop($slug),
            'isDbShop' => false,
        ]);
    }

    public function locations(): View
    {
        $demoCounts = [];
        foreach (DemoCatalog::listings() as $listing) {
            $county = $listing['county'];
            $demoCounts[$county] = ($demoCounts[$county] ?? 0) + 1;
        }

        $counties = County::query()->active()->ordered()->get()->map(function (County $county) use ($demoCounts) {
            return [
                'name' => $county->name,
                'slug' => $county->slug,
                'listings_count' => $demoCounts[$county->name] ?? 0,
            ];
        });

        return view('marketplace.browse.locations-index', [
            'counties' => $counties,
        ]);
    }
}