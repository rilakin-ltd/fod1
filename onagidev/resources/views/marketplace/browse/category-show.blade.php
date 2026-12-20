@extends('marketplace.layouts.app')

@php
    use App\Support\Marketplace\MarketplaceSeo;

    $pageTitle = $category['name'].' - products in Kenya';
    $pageDescription = MarketplaceSeo::clip(
        'Shop '.$category['name'].' listings from Kenyan sellers. Compare prices, counties, and conditions on '.config('marketplace.short_name').'.'
    );
    $canonicalUrl = route('marketplace.categories.show', $category['slug'], absolute: true);

    $breadcrumbItems = [
        ['name' => 'Home', 'url' => route('marketplace.home')],
        ['name' => 'Categories', 'url' => route('marketplace.categories.index')],
        ['name' => $category['name']],
    ];
    $structuredData = [
        MarketplaceSeo::breadcrumbSchema($breadcrumbItems),
    ];
    if ((int) request()->query('page', 1) === 1 && $listings->isNotEmpty()) {
        $structuredData[] = MarketplaceSeo::itemListFromListings($listings, $category['name'].' listings');
    }
@endphp

@section('content')
    <section class="mp-section" aria-labelledby="mp-category-heading">
        <div class="mp-container">
            <header>
                <h1 class="mp-page-title" id="mp-category-heading">{{ $category['name'] }}</h1>
                @include('marketplace.partials.breadcrumb-nav', ['items' => $breadcrumbItems])
            </header>

            @if ($listings->isEmpty())
                <p class="mp-empty" role="status">No published listings in this category yet.</p>
            @else
                <div class="mp-listings" role="list">
                    @foreach ($listings as $listing)
                        @include('marketplace.partials.listing-card', ['listing' => $listing])
                    @endforeach
                </div>
                <nav class="mp-pagination-wrap" aria-label="Category listings pagination">
                    {{ $listings->links() }}
                </nav>
            @endif
        </div>
    </section>
@endsection