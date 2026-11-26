<?php

namespace App\Support\Marketplace;

use App\Enums\ListingCondition;
use App\Models\Listing;
use App\Services\Marketplace\CategoryCatalogue;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class PublicListingQuery
{
    /**
     * @return Builder<Listing>
     */
    public static function fromRequest(Request $request): Builder
    {
        $query = Listing::query()
            ->publicCatalog()
            ->with(['county', 'sellerProfile', 'images']);

        $search = trim((string) $request->query('q', ''));
        if ($search !== '') {
            $query->where(function (Builder $q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                    ->orWhere('description', 'like', '%' . $search . '%')
                    ->orWhere('town', 'like', '%' . $search . '%');
            });
        }

        $categoryRef = $request->query('category_id') ?? $request->query('category');
        if ($categoryRef) {
            $catalogue = app(CategoryCatalogue::class);
            $categoryRef = (string) $categoryRef;
            if ($catalogue->node($categoryRef)) {
                $leafIds = $catalogue->browseLeafIds($categoryRef);
                if ($leafIds !== []) {
                    $query->whereIn('category_id', $leafIds);
                }
            } else {
                $root = $catalogue->findRootBySlug($categoryRef);
                if ($root) {
                    $leafIds = $catalogue->browseLeafIds($root['id']);
                    if ($leafIds !== []) {
                        $query->whereIn('category_id', $leafIds);
                    }
                }
            }
        }

        if ($request->filled('county_id')) {
            $query->where('county_id', (int) $request->query('county_id'));
        }

        if ($request->filled('condition')) {
            $condition = ListingCondition::tryFrom((string) $request->query('condition'));
            if ($condition) {
                $query->where('condition', $condition);
            }
        }

        $sort = (string) $request->query('sort', 'newest');
        if ($sort === 'price_asc') {
            $query->orderByRaw('price IS NULL')->orderBy('price');
        } elseif ($sort === 'price_desc') {
            $query->orderByDesc('price');
        } else {
            $query->latest('published_at');
        }

        return $query;
    }
}