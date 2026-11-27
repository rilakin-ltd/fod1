<?php

namespace App\Http\Controllers\Marketplace;

use App\Http\Controllers\Controller;
use App\Models\Listing;
use App\Support\Marketplace\CategoryCatalog;

class HomeController extends Controller
{
    public function index()
    {
        return view('marketplace.home', [
            'recentListings' => Listing::query()
                ->recentPublic()
                ->with(['county', 'sellerProfile', 'images'])
                ->limit(8)
                ->get(),
            'categories' => CategoryCatalog::rootsForViews(),
        ]);
    }
}