@extends('marketplace.layouts.app')

@php
    use App\Support\Marketplace\MarketplaceSeo;

    $pageTitle = 'Marketplace categories';
    $pageDescription = MarketplaceSeo::clip(
        'Explore every '.config('marketplace.short_name').' category - electronics, agriculture, vehicles, services, property and more - to find products and providers across Kenya.'
    );
    $canonicalUrl = route('marketplace.categories.index', absolute: true);

    $breadcrumbItems = [
        ['name' => 'Home', 'url' => route('marketplace.home')],
        ['name' => 'Categories'],
    ];
    $structuredData = [MarketplaceSeo::breadcrumbSchema($breadcrumbItems)];
@endphp

@section('content')
    <section class="mp-section" aria-labelledby="mp-categories-heading">
        <div class="mp-container">
            <header>
                <h1 class="mp-page-title" id="mp-categories-heading">Categories</h1>
                @include('marketplace.partials.breadcrumb-nav', ['items' => $breadcrumbItems])
            </header>
            <nav class="mp-categories" style="grid-template-columns:repeat(auto-fit,minmax(140px,1fr));" aria-label="All marketplace categories">
                @foreach ($categories as $category)
                    <a href="{{ route('marketplace.categories.show', $category['slug']) }}" class="mp-category-card">
                        <i data-lucide="{{ $category['icon'] }}" style="width:22px;height:22px;" aria-hidden="true"></i>
                        {{ $category['name'] }}
                    </a>
                @endforeach
            </nav>
        </div>
    </section>
@endsection