@extends('marketplace.layouts.app')

@section('content')
    <section class="mp-section mp-seller-section">
        <div class="mp-container mp-seller-layout">
            @include('marketplace.seller.partials.nav', ['seller' => auth()->user()->sellerWorkspace()])
            <div class="mp-seller-main">
                @yield('seller-content')
            </div>
        </div>
    </section>
@endsection