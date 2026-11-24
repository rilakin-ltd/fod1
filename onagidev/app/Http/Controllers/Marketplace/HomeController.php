<?php

namespace App\Http\Controllers\Marketplace;

use App\Http\Controllers\Controller;
use App\Services\Marketplace\DemoCatalog;

class HomeController extends Controller
{
    public function index()
    {
        return view('marketplace.home', [
            'recentListings' => DemoCatalog::listings(),
            'categories' => config('marketplace.categories'),
        ]);
    }
}