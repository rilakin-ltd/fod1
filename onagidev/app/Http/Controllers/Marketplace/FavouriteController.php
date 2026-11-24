<?php

namespace App\Http\Controllers\Marketplace;

use App\Http\Controllers\Controller;
use App\Models\Listing;
use App\Models\ListingFavourite;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FavouriteController extends Controller
{
    public function index(Request $request): View
    {
        $favourites = ListingFavourite::query()
            ->with(['listing.category', 'listing.county', 'listing.sellerProfile', 'listing.images'])
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(24);

        return view('marketplace.saved.index', [
            'favourites' => $favourites,
        ]);
    }

    public function toggle(Request $request, Listing $listing): RedirectResponse
    {
        $listing = Listing::query()->whereKey($listing->id)->publicCatalog()->firstOrFail();

        $existing = ListingFavourite::query()
            ->where('user_id', $request->user()->id)
            ->where('listing_id', $listing->id)
            ->first();

        if ($existing) {
            $existing->delete();

            return back()->with('status', 'Removed from saved products.');
        }

        ListingFavourite::query()->create([
            'user_id' => $request->user()->id,
            'listing_id' => $listing->id,
        ]);

        return back()->with('status', 'Saved to your favourites.');
    }
}