@php
    /** @var \App\Models\User|null $profileUser */
    /** @var \App\Models\SellerProfile|null $sellerProfile */
    $sellerProfile = $sellerProfile ?? null;
    $profileUser = $profileUser ?? null;
    $displayName = $displayName ?? ($sellerProfile?->display_name ?? $profileUser?->name);
    $subtitle = $subtitle ?? null;
    $averageRating = $averageRating ?? null;
    $reviewCount = (int) ($reviewCount ?? 0);
    $coverEditUrl = $coverEditUrl ?? null;
    $headingId = $headingId ?? null;
    $coverEditLabel = $coverEditLabel ?? 'Edit profile';

    $coverUrl = $sellerProfile?->publicCoverUrl() ?? $profileUser?->coverUrl();
    $avatarUrl = $sellerProfile?->publicAvatarUrl() ?? $profileUser?->avatarUrl();
    $coverAspectClass = $sellerProfile
        ? \App\Support\Marketplace\CoverAspect::cssClass($sellerProfile->publicCoverAspect())
        : \App\Support\Marketplace\CoverAspect::cssClass($profileUser?->cover_aspect ?? 'banner-standard');

    $initials = '';
    if (! $avatarUrl) {
        if ($sellerProfile) {
            $initials = $sellerProfile->publicAvatarInitials();
        } elseif ($profileUser) {
            $initials = $profileUser->profileInitials();
        } else {
            $initials = '?';
        }
    }
@endphp
<div class="mp-profile-header">
    <div class="mp-profile-cover {{ $coverAspectClass }}{{ $coverUrl ? '' : ' mp-profile-cover--default' }}">
        @if ($coverUrl)
            <img src="{{ $coverUrl }}" alt="" role="presentation">
        @endif
        @if ($coverEditUrl)
            <a href="{{ $coverEditUrl }}" class="mp-profile-cover-edit-btn" aria-label="{{ $coverEditLabel }}">
                <i data-lucide="pencil" style="width:18px;height:18px;" aria-hidden="true"></i>
            </a>
        @endif
    </div>
    <div class="mp-profile-header-body">
        <div class="mp-profile-avatar{{ $avatarUrl ? '' : ' mp-profile-avatar--initials' }}">
            @if ($avatarUrl)
                <img src="{{ $avatarUrl }}" alt="{{ $displayName }}" loading="lazy" decoding="async">
            @else
                <span aria-hidden="true">{{ $initials }}</span>
            @endif
        </div>
        <div class="mp-profile-header-text">
            <h1 class="mp-page-title mp-profile-header-name" @if ($headingId) id="{{ $headingId }}" @endif>{{ $displayName }}</h1>
            @if ($subtitle)
                <p class="mp-profile-header-subtitle">{{ $subtitle }}</p>
            @endif
            @if ($averageRating !== null && $reviewCount > 0)
                <p class="mp-profile-header-rating">
                    @include('marketplace.partials.star-rating', ['rating' => $averageRating, 'size' => 'md'])
                    <span>{{ number_format($averageRating, 1) }} · {{ $reviewCount }} {{ $reviewCount === 1 ? 'review' : 'reviews' }}</span>
                </p>
            @endif
        </div>
    </div>
</div>