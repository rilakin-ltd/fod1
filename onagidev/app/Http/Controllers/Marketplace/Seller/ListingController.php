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
use App\Models\County;
use App\Services\Marketplace\CategoryCatalogue;
use App\Services\Marketplace\ListingCatalogueAttributesValidator;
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
        private CategoryCatalogue $catalogue,
        private ListingCatalogueAttributesValidator $attributesValidator,
    ) {
    }

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Listing::class);
        $seller = $request->user()->sellerWorkspace();

        $listingsQuery = Listing::query()
            ->with(['county'])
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
        $seller = $request->user()->sellerWorkspace();
        $data = $request->validated();

        $categoryId = (string) $data['category_id'];
        $attributes = $this->attributesValidator->validateAndNormalize(
            $categoryId,
            $data['listing_attributes'] ?? []
        );

        $listing = Listing::query()->create([
            'seller_profile_id' => $seller->id,
            'offer_type' => $data['offer_type'],
            'category_id' => $categoryId,
            'category_catalogue_version' => $this->catalogue->catalogueVersion(),
            'listing_type' => $this->catalogue->listingTypeFor($categoryId),
            'listing_attributes' => $attributes,
            'price_mode' => $this->mapPriceMode($data['price_type']),
            'currency' => 'KES',
            'county_id' => $data['county_id'],
            'town' => $data['town'],
            'title' => $data['title'],
            'description' => $data['description'],
            'service_specialty' => $data['service_specialty'] ?? null,
            'price' => $data['price_type'] === PriceType::Contact->value ? null : $data['price'] ?? null,
            'compare_at_price' => $this->resolveCompareAtPrice($data),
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
                    ? 'Listing published.'
                    : 'Draft saved.',
                'listing_form_saved' => true,
            ]);
    }

    public function edit(Listing $listing): View
    {
        $this->authorize('update', $listing);
        $listing->load(['images' => fn ($query) => $query->orderBy('sort_order'), 'county']);

        return view('marketplace.seller.listings.form', $this->formViewData($listing, true));
    }

    public function update(UpdateListingRequest $request, Listing $listing): RedirectResponse
    {
        $this->authorize('update', $listing);
        $data = $request->validated();

        $categoryId = (string) $data['category_id'];
        $attributes = $this->attributesValidator->validateAndNormalize(
            $categoryId,
            $data['listing_attributes'] ?? []
        );

        $listing->update([
            'offer_type' => $data['offer_type'],
            'category_id' => $categoryId,
            'category_catalogue_version' => $this->catalogue->catalogueVersion(),
            'listing_type' => $this->catalogue->listingTypeFor($categoryId),
            'listing_attributes' => $attributes,
            'price_mode' => $this->mapPriceMode($data['price_type']),
            'currency' => 'KES',
            'county_id' => $data['county_id'],
            'town' => $data['town'],
            'title' => $data['title'],
            'description' => $data['description'],
            'service_specialty' => $data['service_specialty'] ?? null,
            'price' => $data['price_type'] === PriceType::Contact->value ? null : $data['price'] ?? null,
            'compare_at_price' => $this->resolveCompareAtPrice($data),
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
            ? 'Listing published.'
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

        return back()->with('status', 'Listing published.');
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
        $offerType = $listing->offer_type ?? ListingOfferType::Product;
        $isService = $offerType === ListingOfferType::Service;
        $categoryId = old('category_id', $listing->category_id);
        $listingTypeFilter = $this->catalogue->listingTypeFilterForOffer($isService);

        return [
            'listing' => $listing,
            'counties' => County::query()->active()->ordered()->get(),
            'isEdit' => $isEdit,
            'offerTypes' => ListingOfferType::options(),
            'categoryPicker' => [
                'listingType' => $listingTypeFilter,
                'initialCategoryId' => $categoryId,
                'initialChain' => $categoryId
                    ? $this->catalogue->ancestorIdsIncludingSelf((string) $categoryId)
                    : [],
                'initialOtherDetail' => old(
                    'listing_attributes.other_category_detail',
                    is_array($listing->listing_attributes)
                        ? ($listing->listing_attributes['other_category_detail'] ?? '')
                        : ''
                ),
                'roots' => $this->catalogue->rootsForApi($listingTypeFilter, withCounts: false),
                'categoriesIndexUrl' => route('marketplace.api.categories.index', ['listing_type' => $listingTypeFilter]),
            ],
        ];
    }

    private function mapPriceMode(string $priceType): string
    {
        return match (PriceType::tryFrom($priceType)) {
            PriceType::Fixed => 'fixed-price',
            PriceType::Negotiable => 'negotiable',
            PriceType::Contact => 'price-on-request',
            default => 'negotiable',
        };
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function resolveCompareAtPrice(array $data): ?float
    {
        if (($data['price_type'] ?? null) === PriceType::Contact->value) {
            return null;
        }

        if (! ($data['has_discount'] ?? false)) {
            return null;
        }

        if (! isset($data['compare_at_price']) || $data['compare_at_price'] === '') {
            return null;
        }

        return (float) $data['compare_at_price'];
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