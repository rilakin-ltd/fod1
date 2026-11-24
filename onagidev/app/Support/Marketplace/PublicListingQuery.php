<?php

namespace App\Support\Marketplace;

use App\Enums\ListingCondition;
use App\Models\Listing;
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
            ->with(['category', 'county', 'sellerProfile', 'images']);

        $search = trim((string) $request->query('q', ''));
        if ($search !== '') {
            $query->where(function (Builder $q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                    ->orWhere('description', 'like', '%' . $search . '%')
                    ->orWhere('town', 'like', '%' . $search . '%');
            });
        }

        $categorySlug = $request->query('category');
        if ($categorySlug) {
            $category = CategoryCatalog::findBySlug((string) $categorySlug);
            if ($category) {
                $query->where('category_id', $category->id);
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