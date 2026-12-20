@extends('marketplace.layouts.app')

@php
    use App\Support\Marketplace\MarketplaceSeo;

    $pageTitle = 'Shops & service providers in Kenya';
    $pageDescription = MarketplaceSeo::clip(
        'Discover Kenyan shops, retailers, wholesalers, consultants and service providers on '.config('marketplace.short_name').'. Compare listings, ratings, and counties before you enquire.'
    );
    $canonicalUrl = route('marketplace.shops.index', absolute: true);

    $breadcrumbItems = [
        ['name' => 'Home', 'url' => route('marketplace.home')],
        ['name' => 'Sellers'],
    ];
    $structuredData = [MarketplaceSeo::breadcrumbSchema($breadcrumbItems)];
@endphp

@section('content')
    <section class="mp-section" aria-labelledby="mp-shops-heading">
        <div class="mp-container">
            <header>
                <h1 class="mp-page-title" id="mp-shops-heading">Shops &amp; service providers</h1>
                @include('marketplace.partials.breadcrumb-nav', ['items' => $breadcrumbItems])
            </header>
            @if ($shops->isEmpty())
                <p class="mp-empty" role="status">No active shops yet.</p>
            @else
                <ul class="mp-shops-directory" role="list">
                    @foreach ($shops as $shop)
                        @php
                            $shopUser = $shop->user;
                        @endphp
                        <li>
                            <a href="{{ route('marketplace.shops.show', $shop->slug) }}" class="mp-shop-row">
                                <span class="mp-shop-row-avatar">
                                    @if ($shop->publicAvatarUrl())
                                        <img src="{{ $shop->publicAvatarUrl() }}" alt="{{ $shop->display_name }} logo" width="48" height="48" loading="lazy" decoding="async">
                                    @else
                                        <span aria-hidden="true">{{ $shop->publicAvatarInitials() }}</span>
                                    @endif
                                </span>
                                <span>
                                    <strong style="color:var(--mp-text-strong, var(--mp-midnight));display:block;">{{ $shop->display_name }}</strong>
                                    <span style="display:block;font-size:0.85rem;color:var(--mp-muted);margin-top:0.25rem;">
                                        {{ $shop->seller_type->label() }} · {{ $shop->county?->name }} · {{ $shop->published_listings_count ?? 0 }} listing(s)
                                    </span>
                                </span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </section>
@endsection