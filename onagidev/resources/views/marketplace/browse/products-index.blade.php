@extends('marketplace.layouts.app')

@php
    $pageTitle = 'All products';
    $activeCategoryId = $activeCategory['id'] ?? ($filters['category_id'] ?? $filters['category'] ?? null);

    $preserve = collect(request()->query())
        ->except(['page', 'category', 'category_id'])
        ->filter(fn ($value) => $value !== null && $value !== '')
        ->all();
@endphp

@section('content')
    <section class="mp-section">
        <div class="mp-container">
            <h1 class="mp-page-title">All products</h1>
            <p class="mp-breadcrumb">
                <a href="{{ route('marketplace.home') }}">Home</a> / Products
                @if ($activeCategory)
                    / {{ $activeCategory['name'] }}
                @endif
            </p>

            <div class="mp-products-layout">
                <aside class="mp-products-sidebar" aria-label="Browse by category">
                    <h2 class="mp-products-sidebar-title">Categories</h2>
                    <nav class="mp-products-category-list">
                        <a
                            href="{{ route('marketplace.products.index', $preserve) }}"
                            class="mp-products-category-link {{ empty($activeCategoryId) ? 'is-active' : '' }}"
                        >
                            <span class="mp-products-category-label">All categories</span>
                        </a>
                        @foreach ($categories as $category)
                            @php
                                $params = array_merge($preserve, ['category_id' => $category['id']]);
                                $isActive = $activeCategoryId && \App\Support\Marketplace\CategoryCatalog::isAncestorOrSelf($category['id'], (string) $activeCategoryId);
                            @endphp
                            <div class="mp-products-category-item {{ ($category['has_children'] ?? false) ? 'has-children' : '' }}">
                                <a
                                    href="{{ route('marketplace.products.index', $params) }}"
                                    class="mp-products-category-link {{ $isActive ? 'is-active' : '' }}"
                                >
                                    <i data-lucide="{{ $category['icon'] }}" class="mp-products-category-icon" aria-hidden="true"></i>
                                    <span class="mp-products-category-label">{{ $category['name'] }}</span>
                                    @if (($category['listings_count'] ?? 0) > 0 || ($category['has_children'] ?? false))
                                        <span class="mp-products-category-meta">
                                            @if (($category['listings_count'] ?? 0) > 0)
                                                <span class="mp-products-category-count">{{ $category['listings_count'] }}</span>
                                            @endif
                                            @if ($category['has_children'] ?? false)
                                                <span class="mp-products-category-chevron" aria-hidden="true">&rsaquo;</span>
                                            @endif
                                        </span>
                                    @endif
                                </a>
                                @if (! empty($category['children']))
                                    @include('marketplace.browse.partials.products-category-flyout', [
                                        'children' => $category['children'],
                                        'preserve' => $preserve,
                                        'activeCategoryId' => $activeCategoryId,
                                    ])
                                @endif
                            </div>
                        @endforeach
                    </nav>
                </aside>

                <div class="mp-products-main">
                    <form action="{{ route('marketplace.products.index') }}" method="get" class="mp-filter-bar">
                        @if (! empty($filters['category_id']))
                            <input type="hidden" name="category_id" value="{{ $filters['category_id'] }}">
                        @elseif (! empty($filters['category']))
                            <input type="hidden" name="category" value="{{ $filters['category'] }}">
                        @endif
                        <input type="search" name="q" class="mp-input" value="{{ $query }}" placeholder="Search listings">
                        <select name="county_id" class="mp-input">
                            <option value="">All counties</option>
                            @foreach ($counties as $county)
                                <option value="{{ $county->id }}" @selected(($filters['county_id'] ?? '') == $county->id)>{{ $county->name }}</option>
                            @endforeach
                        </select>
                        <select name="condition" class="mp-input">
                            <option value="">Any condition</option>
                            @foreach ($conditions as $condition)
                                <option value="{{ $condition->value }}" @selected(($filters['condition'] ?? '') === $condition->value)>{{ $condition->label() }}</option>
                            @endforeach
                        </select>
                        <select name="sort" class="mp-input">
                            <option value="newest" @selected(($filters['sort'] ?? 'newest') === 'newest')>Newest</option>
                            <option value="price_asc" @selected(($filters['sort'] ?? '') === 'price_asc')>Price: low to high</option>
                            <option value="price_desc" @selected(($filters['sort'] ?? '') === 'price_desc')>Price: high to low</option>
                        </select>
                        <button type="submit" class="mp-btn mp-btn-primary">Filter</button>
                    </form>

                    @if ($listings->isEmpty())
                        <div class="mp-empty">No listings match your search yet.</div>
                    @else
                        <div class="mp-listings">
                            @foreach ($listings as $listing)
                                @include('marketplace.partials.listing-card', ['listing' => $listing])
                            @endforeach
                        </div>
                        <div class="mp-pagination-wrap">{{ $listings->links() }}</div>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection