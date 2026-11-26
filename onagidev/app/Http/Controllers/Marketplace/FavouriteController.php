<?php

namespace App\Http\Controllers\Marketplace;

use App\Enums\ListingFavouriteType;
use App\Http\Controllers\Controller;
use App\Models\Listing;
use App\Models\ListingFavourite;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class FavouriteController extends Controller
{
    public function index(Request $request): View
    {
        $filter = $request->string('tab')->toString();
        if (! in_array($filter, ['likes', 'bookmarks', 'all'], true)) {
            $filter = 'all';
        }

        $query = ListingFavourite::query()
            ->with(['listing.category', 'listing.county', 'listing.sellerProfile', 'listing.images'])
            ->where('user_id', $request->user()->id)
            ->whereHas('listing', fn ($builder) => $builder->publicCatalog());

        if ($filter === 'likes') {
            $query->where('type', ListingFavouriteType::Like);
        } elseif ($filter === 'bookmarks') {
            $query->where('type', ListingFavouriteType::Bookmark);
        }

        $favourites = $query->latest()->paginate(24)->withQueryString();

        $user = $request->user();

        return view('marketplace.saved.index', [
            'favourites' => $favourites,
            'tab' => $filter,
            'likesCount' => $user->likedListingsCount(),
            'bookmarksCount' => $user->bookmarkedListingsCount(),
        ]);
    }

    public function toggle(Request $request, Listing $listing): RedirectResponse
    {
        $request->validate([
            'type' => ['required', Rule::enum(ListingFavouriteType::class)],
        ]);

        $type = ListingFavouriteType::from($request->string('type')->toString());

        $listing = Listing::query()->whereKey($listing->id)->publicCatalog()->firstOrFail();

        $existing = ListingFavourite::query()
            ->where('user_id', $request->user()->id)
            ->where('listing_id', $listing->id)
            ->where('type', $type)
            ->first();

        if ($existing) {
            $existing->delete();

            $message = $type === ListingFavouriteType::Like
                ? 'Removed like.'
                : 'Removed bookmark.';

            return back()->with('status', $message);
        }

        ListingFavourite::query()->create([
            'user_id' => $request->user()->id,
            'listing_id' => $listing->id,
            'type' => $type,
        ]);

        $message = $type === ListingFavouriteType::Like
            ? 'You liked this listing.'
            : 'Listing bookmarked.';

        return back()->with('status', $message);
    }
}