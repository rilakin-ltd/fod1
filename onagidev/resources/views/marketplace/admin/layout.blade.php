@extends('marketplace.layouts.app')

@section('content')
    <section class="mp-section mp-seller-section mp-admin-section">
        <div class="mp-container mp-seller-layout">
            @include('marketplace.admin.partials.nav')
            <div class="mp-seller-main">
                @yield('admin-content')
            </div>
        </div>
    </section>
@endsection