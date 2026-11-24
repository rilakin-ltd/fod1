<?php

namespace App\Http\Controllers\Marketplace\Seller;

use App\Enums\ListingModerationStatus;
use App\Enums\ListingStatus;
use App\Enums\PriceType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Marketplace\StoreListingRequest;
use App\Http\Requests\Marketplace\UpdateListingRequest;
use App\Models\Category;
use App\Models\County;
use App\Models\Listing;
use App\Models\ListingImage;
use App\Services\Marketplace\ListingImageUploader;
use App\Services\Marketplace\ListingPublisher;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ListingController extends Controller
{
    public function __construct(
        private ListingPublisher $publisher,
        private ListingImageUploader $imageUploader,
    ) {
    }

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Listing::class);
        $seller = $request->user()->sellerProfile;

        $listings = Listing::query()
            ->with(['category', 'county'])
            ->where('seller_profile_id', $seller->id)
            ->latest()
            ->paginate(15);

        return view('marketplace.seller.listings.index', [
            'listings' => $listings,
            'maxActive' => $this->publisher->maxActiveListings(),
            'activeCount' => $seller->activePublishedListingsCount(),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Listing::class);

        return view('marketplace.seller.listings.form', [
            'listing' => new Listing(),
            'categories' => Category::query()->active()->roots()->ordered()->with('children')->get(),
            'counties' => County::query()->active()->ordered()->get(),
            'isEdit' => false,
        ]);
    }

    public function store(StoreListingRequest $request): RedirectResponse
    {
        $this->authorize('create', Listing::class);
        $seller = $request->user()->sellerProfile;
        $data = $request->validated();

        $listing = Listing::query()->create([
            'seller_profile_id' => $seller->id,
            'category_id' => $data['category_id'],
            'county_id' => $data['county_id'],
            'town' => $data['town'],
            'title' => $data['title'],
            'description' => $data['description'],
            'price' => $data['price_type'] === PriceType::Contact->value ? null : $data['price'] ?? null,
            'price_type' => $data['price_type'],
            'condition' => $data['condition'],
            'status' => ListingStatus::Draft,
            'moderation_status' => ListingModerationStatus::Pending,
        ]);

        if ($request->hasFile('images')) {
            $this->imageUploader->storeMany($listing, $request->file('images', []));
        }

        if ($request->boolean('submit')) {
            $this->publisher->submit($listing->fresh('sellerProfile'));
        }

        return redirect()
            ->route('marketplace.seller.listings.edit', $listing)
            ->with('status', $request->boolean('submit')
                ? 'Listing submitted for review.'
                : 'Draft saved.');
    }

    public function edit(Listing $listing): View
    {
        $this->authorize('update', $listing);
        $listing->load(['images', 'category', 'county']);

        return view('marketplace.seller.listings.form', [
            'listing' => $listing,
            'categories' => Category::query()->active()->roots()->ordered()->get(),
            'counties' => County::query()->active()->ordered()->get(),
            'isEdit' => true,
        ]);
    }

    public function update(UpdateListingRequest $request, Listing $listing): RedirectResponse
    {
        $this->authorize('update', $listing);
        $data = $request->validated();

        $listing->update([
            'category_id' => $data['category_id'],
            'county_id' => $data['county_id'],
            'town' => $data['town'],
            'title' => $data['title'],
            'description' => $data['description'],
            'price' => $data['price_type'] === PriceType::Contact->value ? null : $data['price'] ?? null,
            'price_type' => $data['price_type'],
            'condition' => $data['condition'],
        ]);

        if ($request->hasFile('images')) {
            $this->imageUploader->storeMany($listing, $request->file('images', []));
        }

        if ($request->boolean('submit')) {
            $this->publisher->submit($listing->fresh('sellerProfile'));
        }

        return redirect()
            ->route('marketplace.seller.listings.edit', $listing)
            ->with('status', 'Listing updated.');
    }

    public function destroy(Listing $listing): RedirectResponse
    {
        $this->authorize('delete', $listing);
        $listing->update(['status' => ListingStatus::Archived]);
        $listing->delete();

        return redirect()
            ->route('marketplace.seller.listings.index')
            ->with('status', 'Listing archived.');
    }

    public function submit(Request $request, Listing $listing): RedirectResponse
    {
        $this->authorize('update', $listing);
        $this->publisher->submit($listing->fresh('sellerProfile'));

        return back()->with('status', 'Listing submitted for publication.');
    }

    public function markSold(Listing $listing): RedirectResponse
    {
        $this->authorize('update', $listing);
        $listing->update(['status' => ListingStatus::Sold]);

        return back()->with('status', 'Listing marked as sold.');
    }

    public function destroyImage(Request $request, Listing $listing, ListingImage $image): RedirectResponse
    {
        $this->authorize('update', $listing);
        if ($image->listing_id !== $listing->id) {
            abort(404);
        }

        $this->imageUploader->deleteImage($image);

        return back()->with('status', 'Image removed.');
    }
}