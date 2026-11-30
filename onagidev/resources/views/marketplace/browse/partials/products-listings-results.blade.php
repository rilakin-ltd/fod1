@if ($listings->isEmpty())
    <div class="mp-empty">No listings match your search yet.</div>
@else
    <div class="mp-listings">
        @foreach ($listings as $listing)
            @include('marketplace.partials.listing-card', ['listing' => $listing])
        @endforeach
    </div>
    <div class="mp-pagination-wrap" data-mp-products-pagination>
        {{ $listings->links() }}
    </div>
@endif