<?php

namespace App\Http\Controllers\Marketplace;

use App\Http\Controllers\Controller;
use App\Services\Marketplace\DemoCatalog;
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
            'categories' => config('marketplace.categories'),
        ]);
    }

    public function category(string $slug): View
    {
        $category = collect(config('marketplace.categories'))->firstWhere('slug', $slug);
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
        return view('marketplace.browse.shops-index', [
            'shops' => DemoCatalog::shops(),
        ]);
    }

    public function shop(string $slug): View
    {
        $shop = DemoCatalog::findShop($slug);
        if (! $shop) {
            throw new NotFoundHttpException();
        }

        return view('marketplace.browse.shop-show', [
            'shop' => $shop,
            'listings' => DemoCatalog::listingsForShop($slug),
        ]);
    }

    public function locations(): View
    {
        $byCounty = [];
        foreach (DemoCatalog::listings() as $listing) {
            $county = $listing['county'];
            $byCounty[$county] = ($byCounty[$county] ?? 0) + 1;
        }
        ksort($byCounty);

        return view('marketplace.browse.locations-index', [
            'counties' => $byCounty,
        ]);
    }
}