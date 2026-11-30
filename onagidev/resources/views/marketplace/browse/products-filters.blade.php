@extends('marketplace.layouts.app')

@php
    $pageTitle = 'Filter products';
    $pageRobots = 'noindex, follow';
    $canonicalUrl = route('marketplace.products.filters', request()->query(), absolute: true);
    $activeCategoryId = $filters['category_id'] ?? $filters['category'] ?? '';
    $resetUrl = route('marketplace.products.index', array_filter(['q' => $query !== '' ? $query : null]));
@endphp

@section('content')
    <section class="mp-section mp-products-filters-page" data-mp-mobile-filter-screen>
        <div class="mp-container mp-products-container">
            <header class="mp-products-filters-head">
                <a href="{{ route('marketplace.products.index', request()->only(['q', 'category_id', 'county_id', 'condition', 'sort'])) }}" class="mp-products-filters-back">&larr; Products</a>
                <h1 class="mp-page-title">Filters</h1>
                <p class="mp-field-hint" style="margin:0.35rem 0 0;">Choose filters, then tap Apply to update results.</p>
            </header>

            <form method="get" action="{{ route('marketplace.products.index') }}" class="mp-form-card mp-products-filters-form">
                @if ($query !== '')
                    <input type="hidden" name="q" value="{{ $query }}">
                @endif

                <div class="mp-field">
                    <label for="filter-category">Category</label>
                    <select id="filter-category" name="category_id" class="mp-input">
                        <option value="">All categories</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category['id'] }}" @selected((string) $activeCategoryId === (string) $category['id'])>
                                {{ $category['name'] }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mp-field">
                    <label for="filter-county">County</label>
                    <select id="filter-county" name="county_id" class="mp-input">
                        <option value="">All counties</option>
                        @foreach ($counties as $county)
                            <option value="{{ $county->id }}" @selected((string) ($filters['county_id'] ?? '') === (string) $county->id)>
                                {{ $county->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mp-field">
                    <label for="filter-condition">Condition</label>
                    <select id="filter-condition" name="condition" class="mp-input">
                        <option value="">Any condition</option>
                        @foreach ($conditions as $condition)
                            <option value="{{ $condition->value }}" @selected(($filters['condition'] ?? '') === $condition->value)>
                                {{ $condition->label() }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mp-field">
                    <label for="filter-sort">Sort by</label>
                    <select id="filter-sort" name="sort" class="mp-input">
                        <option value="newest" @selected(($filters['sort'] ?? 'newest') === 'newest')>Newest</option>
                        <option value="price_asc" @selected(($filters['sort'] ?? '') === 'price_asc')>Price: low to high</option>
                        <option value="price_desc" @selected(($filters['sort'] ?? '') === 'price_desc')>Price: high to low</option>
                    </select>
                </div>

                <div class="mp-products-filters-actions">
                    <button type="submit" class="mp-btn mp-btn-primary mp-btn-block">Apply filters</button>
                    <a href="{{ $resetUrl }}" class="mp-btn mp-btn-outline mp-btn-block">Clear filters</a>
                </div>
            </form>
        </div>
    </section>
@endsection