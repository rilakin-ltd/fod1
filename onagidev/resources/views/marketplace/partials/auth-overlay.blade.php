<div class="mp-auth-card-side">
    <div class="mp-auth-card-side-inner">
        <p class="mp-auth-side-brand">{{ config('marketplace.short_name') }}</p>
        <h2 class="mp-auth-side-title">{{ $overlayTitle }}</h2>
        <p class="mp-auth-side-text">{{ $overlayText }}</p>
        <a href="{{ $overlayHref }}" class="mp-auth-ghost-btn">{{ $overlayCta }}</a>
    </div>
</div>