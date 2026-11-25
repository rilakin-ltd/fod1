<?php

namespace App\Http\Controllers\Marketplace\Seller;

use App\Enums\ListingCondition;
use App\Enums\ListingModerationStatus;
use App\Enums\ListingOfferType;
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

        $listingsQuery = Listing::query()
            ->with(['category', 'county'])
            ->where('seller_profile_id', $seller->id)
            ->latest();

        if ($request->filled('offer')) {
            $offer = ListingOfferType::tryFrom($request->string('offer')->toString());
            if ($offer) {
                $listingsQuery->where('offer_type', $offer);
            }
        }

        $listings = $listingsQuery->paginate(15)->withQueryString();

        return view('marketplace.seller.listings.index', [
            'listings' => $listings,
            'maxActive' => $this->publisher->maxActiveListings(),
            'activeCount' => $seller->activePublishedListingsCount(),
            'filterOffer' => $request->string('offer')->toString(),
        ]);
    }

    public function create(Request $request): View
    {
        $this->authorize('create', Listing::class);

        $offerType = ListingOfferType::tryFrom($request->query('offer', ListingOfferType::Product->value))
            ?? ListingOfferType::Product;

        $listing = new Listing([
            'offer_type' => $offerType,
        ]);

        return view('marketplace.seller.listings.form', $this->formViewData($listing, false));
    }

    public function store(StoreListingRequest $request): RedirectResponse
    {
        $this->authorize('create', Listing::class);
        $seller = $request->user()->sellerProfile;
        $data = $request->validated();

        $listing = Listing::query()->create([
            'seller_profile_id' => $seller->id,
            'offer_type' => $data['offer_type'],
            'category_id' => $data['category_id'],
            'county_id' => $data['county_id'],
            'town' => $data['town'],
            'title' => $data['title'],
            'description' => $data['description'],
            'service_specialty' => $data['service_specialty'] ?? null,
            'price' => $data['price_type'] === PriceType::Contact->value ? null : $data['price'] ?? null,
            'price_type' => $data['price_type'],
            'condition' => $this->resolveCondition($data),
            'stock_quantity' => $this->resolveStockQuantity($data),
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
            ->with([
                'status' => $request->boolean('submit')
                    ? 'Listing submitted for review.'
                    : 'Draft saved.',
                'listing_form_saved' => true,
            ]);
    }

    public function edit(Listing $listing): View
    {
        $this->authorize('update', $listing);
        $listing->load(['images' => fn ($query) => $query->orderBy('sort_order'), 'category', 'county']);

        return view('marketplace.seller.listings.form', $this->formViewData($listing, true));
    }

    public function update(UpdateListingRequest $request, Listing $listing): RedirectResponse
    {
        $this->authorize('update', $listing);
        $data = $request->validated();

        $listing->update([
            'offer_type' => $data['offer_type'],
            'category_id' => $data['category_id'],
            'county_id' => $data['county_id'],
            'town' => $data['town'],
            'title' => $data['title'],
            'description' => $data['description'],
            'service_specialty' => $data['service_specialty'] ?? null,
            'price' => $data['price_type'] === PriceType::Contact->value ? null : $data['price'] ?? null,
            'price_type' => $data['price_type'],
            'condition' => $this->resolveCondition($data),
            'stock_quantity' => $this->resolveStockQuantity($data),
        ]);

        if ($request->hasFile('images')) {
            $this->imageUploader->storeMany($listing, $request->file('images', []));
        }

        if ($request->boolean('submit')) {
            $this->publisher->submit($listing->fresh('sellerProfile'));
        }

        $message = $request->boolean('submit')
            ? 'Listing submitted for review.'
            : 'Listing updated.';

        return redirect()
            ->route('marketplace.seller.listings.edit', $listing)
            ->with([
                'status' => $message,
                'listing_form_saved' => true,
            ]);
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

    /**
     * @return array<string, mixed>
     */
    private function formViewData(Listing $listing, bool $isEdit): array
    {
        return [
            'listing' => $listing,
            'categories' => $this->formCategories($listing->offer_type),
            'counties' => County::query()->active()->ordered()->get(),
            'isEdit' => $isEdit,
            'offerTypes' => ListingOfferType::options(),
        ];
    }

    private function formCategories(?ListingOfferType $offerType): \Illuminate\Support\Collection
    {
        $query = Category::query()->active()->ordered();

        if ($offerType === ListingOfferType::Service) {
            $servicesRoot = Category::query()->where('slug', 'services-professionals')->first();
            if ($servicesRoot) {
                return $query
                    ->where(function ($builder) use ($servicesRoot) {
                        $builder
                            ->where('id', $servicesRoot->id)
                            ->orWhere('parent_id', $servicesRoot->id);
                    })
                    ->get();
            }
        }

        return Category::query()
            ->active()
            ->roots()
            ->ordered()
            ->with(['children' => fn ($childQuery) => $childQuery->active()->ordered()])
            ->get()
            ->flatMap(fn (Category $root) => collect([$root])->merge($root->children));
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function resolveCondition(array $data): ListingCondition
    {
        if (($data['offer_type'] ?? null) === ListingOfferType::Service->value) {
            return ListingCondition::NotApplicable;
        }

        $condition = $data['condition'] ?? null;

        return $condition instanceof ListingCondition
            ? $condition
            : ListingCondition::from((string) $condition);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function resolveStockQuantity(array $data): ?int
    {
        if (($data['offer_type'] ?? null) === ListingOfferType::Service->value) {
            return null;
        }

        return isset($data['stock_quantity']) ? (int) $data['stock_quantity'] : null;
    }
}