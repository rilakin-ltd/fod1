@extends('marketplace.layouts.app')

@php
    use App\Support\Marketplace\MarketplaceSeo;

    $activeCategoryId = $activeCategory['id'] ?? ($filters['category_id'] ?? $filters['category'] ?? null);
    $countyName = ! empty($filters['county_id'])
        ? $counties->firstWhere('id', (int) $filters['county_id'])?->name
        : null;
    $productsSeo = MarketplaceSeo::productsIndexMeta(
        request(),
        $query,
        $activeCategory['name'] ?? null,
        $countyName,
        $filters['condition'] ?? null,
    );
    $pageTitle = $productsSeo['title_primary'];
    $pageDescription = $productsSeo['description'];
    $canonicalUrl = $productsSeo['canonical'];
    $pageRobots = $productsSeo['robots'];

    $breadcrumbItems = [
        ['name' => 'Home', 'url' => route('marketplace.home')],
        ['name' => 'Products', 'url' => route('marketplace.products.index')],
    ];
    if ($activeCategory) {
        $breadcrumbItems[] = ['name' => $activeCategory['name']];
    }

    $structuredData = array_values(array_filter([
        MarketplaceSeo::breadcrumbSchema($breadcrumbItems),
        ((int) request()->query('page', 1) === 1)
            ? MarketplaceSeo::itemListFromListings($listings, $pageTitle)
            : null,
    ]));

    $preserve = collect(request()->query())
        ->except(['page', 'category', 'category_id'])
        ->filter(fn ($value) => $value !== null && $value !== '')
        ->all();

    $mobileFilterParams = array_filter([
        'q' => $query !== '' ? $query : null,
        'category_id' => $filters['category_id'] ?? null,
        'county_id' => $filters['county_id'] ?? null,
        'condition' => $filters['condition'] ?? null,
        'sort' => ($filters['sort'] ?? 'newest') !== 'newest' ? ($filters['sort'] ?? null) : null,
    ], fn ($v) => $v !== null && $v !== '');

    $mobileFiltersActive = count($mobileFilterParams) > ($query !== '' ? 1 : 0)
        || (($filters['sort'] ?? 'newest') !== 'newest');
@endphp

@section('content')
    <section class="mp-section mp-products-page" aria-labelledby="mp-products-heading">
        <div class="mp-container mp-products-container">
            <header class="mp-products-page-head">
                <h1 class="mp-page-title" id="mp-products-heading">{{ $pageTitle }}</h1>
                @include('marketplace.partials.breadcrumb-nav', ['items' => $breadcrumbItems])
            </header>

            <div class="mp-products-layout">
                <div class="mp-products-main">
                    <div class="mp-products-mobile-toolbar">
                        <form
                            id="mp-products-filter-form"
                            action="{{ route('marketplace.products.index') }}"
                            method="get"
                            class="mp-filter-bar mp-filter-bar--live"
                            data-results-url="{{ route('marketplace.products.results') }}"
                        >
                            <input type="hidden" name="category_id" id="mp-filter-category-id" value="{{ $filters['category_id'] ?? '' }}">
                            <input type="hidden" name="county_id" id="mp-filter-county-id" value="{{ $filters['county_id'] ?? '' }}">
                            <input type="hidden" name="condition" id="mp-filter-condition" value="{{ $filters['condition'] ?? '' }}">
                            <input type="hidden" name="sort" id="mp-filter-sort" value="{{ $filters['sort'] ?? 'newest' }}">

                            <div class="mp-products-toolbar-search-row">
                                <input
                                    type="search"
                                    name="q"
                                    class="mp-input mp-products-search"
                                    value="{{ $query }}"
                                    placeholder="Search products"
                                    autocomplete="off"
                                    enterkeyhint="search"
                                >
                                <a
                                    href="{{ route('marketplace.products.filters', $mobileFilterParams) }}"
                                    class="mp-btn mp-btn-outline mp-products-filter-btn {{ $mobileFiltersActive ? 'is-active' : '' }}"
                                    data-mp-products-filter-link
                                >
                                    <svg class="mp-products-filter-btn-icon" viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true">
                                        <rect x="3" y="5" width="18" height="2" rx="1"/>
                                        <rect x="6" y="11" width="12" height="2" rx="1"/>
                                        <rect x="9" y="17" width="6" height="2" rx="1"/>
                                    </svg>
                                    Filter
                                </a>
                            </div>

                            <div class="mp-products-filter-fields-desktop" aria-label="Refine results">
                                <select data-mp-filter-sync="county_id" class="mp-input mp-products-filter-select mp-products-filter-select--desktop" aria-label="County">
                                    <option value="">All counties</option>
                                    @foreach ($counties as $county)
                                        <option value="{{ $county->id }}" @selected(($filters['county_id'] ?? '') == $county->id)>{{ $county->name }}</option>
                                    @endforeach
                                </select>
                                <select data-mp-filter-sync="condition" class="mp-input mp-products-filter-select mp-products-filter-select--desktop" aria-label="Condition">
                                    <option value="">Any condition</option>
                                    @foreach ($conditions as $condition)
                                        <option value="{{ $condition->value }}" @selected(($filters['condition'] ?? '') === $condition->value)>{{ $condition->label() }}</option>
                                    @endforeach
                                </select>
                                <select data-mp-filter-sync="sort" class="mp-input mp-products-filter-select mp-products-filter-select--desktop" aria-label="Sort by">
                                    <option value="newest" @selected(($filters['sort'] ?? 'newest') === 'newest')>Newest</option>
                                    <option value="price_asc" @selected(($filters['sort'] ?? '') === 'price_asc')>Price: low to high</option>
                                    <option value="price_desc" @selected(($filters['sort'] ?? '') === 'price_desc')>Price: high to low</option>
                                </select>
                            </div>
                        </form>
                    </div>

                    <div id="mp-products-results" class="mp-products-results" aria-live="polite" aria-busy="false">
                        @include('marketplace.browse.partials.products-listings-results', ['listings' => $listings])
                    </div>
                </div>

                <aside class="mp-products-sidebar mp-products-sidebar--desktop" aria-label="Browse by category">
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
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    @include('marketplace.browse.partials.products-live-filter-script')
    @include('marketplace.browse.partials.products-scroll-chrome-script')
@endpush