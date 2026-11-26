<?php

namespace App\Http\Controllers\Marketplace\Api;

use App\Http\Controllers\Controller;
use App\Models\Listing;
use App\Services\Marketplace\CategoryCatalogue;
use App\Support\Marketplace\PublicListingQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ListingCatalogueController extends Controller
{
    public function index(Request $request, CategoryCatalogue $catalogue): JsonResponse
    {
        $category = trim((string) $request->query('category', ''));
        if ($category !== '') {
            $leafIds = $catalogue->browseLeafIds($category);
            if ($leafIds === [] && ! $catalogue->node($category)) {
                return response()->json([
                    'message' => 'Unknown category.',
                ], 422);
            }

            $request->merge(['category_id' => $category]);
        }

        $paginator = PublicListingQuery::fromRequest($request)
            ->paginate(min((int) $request->query('per_page', 24), 48))
            ->withQueryString();

        return response()->json([
            'category' => $category !== '' ? $category : null,
            'category_leaf_ids' => $category !== '' ? $catalogue->browseLeafIds($category) : null,
            'data' => $paginator->getCollection()->map(fn (Listing $listing) => [
                'id' => $listing->id,
                'slug' => $listing->slug,
                'title' => $listing->title,
                'category_id' => $listing->category_id,
                'category_name' => $listing->catalogueCategoryName(),
                'listing_type' => $listing->listing_type,
                'price' => $listing->price,
                'currency' => $listing->currency,
                'price_mode' => $listing->price_mode,
                'county' => $listing->county?->name,
                'town' => $listing->town,
                'cover_url' => $listing->coverUrl(),
                'published_at' => $listing->published_at?->toIso8601String(),
            ]),
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
            ],
        ]);
    }
}