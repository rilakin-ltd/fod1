<?php

namespace App\Http\Controllers\Marketplace;

use App\Http\Controllers\Controller;
use App\Models\Listing;
use App\Support\Marketplace\CategoryCatalog;
use App\Support\Marketplace\PopularSellerRanker;

class HomeController extends Controller
{
    public function index()
    {
        return view('marketplace.home', [
            'categories' => CategoryCatalog::featuredRootsForHome(8),
            'recentListings' => Listing::query()
                ->recentPublic()
                ->with(['county', 'sellerProfile', 'images'])
                ->limit(8)
                ->get(),
            'popularRetailers' => PopularSellerRanker::popularProductRetailers(8),
            'popularServiceProviders' => PopularSellerRanker::popularServiceProviders(8),
        ]);
    }
}