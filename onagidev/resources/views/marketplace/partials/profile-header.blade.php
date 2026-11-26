@php
    /** @var \App\Models\User|null $profileUser */
    /** @var \App\Models\SellerProfile|null $sellerProfile */
    $displayName = $displayName ?? ($sellerProfile?->display_name ?? $profileUser?->name);
    $subtitle = $subtitle ?? null;

    $coverUrl = $sellerProfile?->publicCoverUrl() ?? $profileUser?->coverUrl();
    $avatarUrl = $sellerProfile?->publicAvatarUrl() ?? $profileUser?->avatarUrl();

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
    <div class="mp-profile-cover{{ $coverUrl ? '' : ' mp-profile-cover--default' }}">
        @if ($coverUrl)
            <img src="{{ $coverUrl }}" alt="">
        @endif
    </div>
    <div class="mp-profile-header-body">
        <div class="mp-profile-avatar{{ $avatarUrl ? '' : ' mp-profile-avatar--initials' }}">
            @if ($avatarUrl)
                <img src="{{ $avatarUrl }}" alt="">
            @else
                <span aria-hidden="true">{{ $initials }}</span>
            @endif
        </div>
        <div class="mp-profile-header-text">
            <h1 class="mp-page-title" style="margin:0;">{{ $displayName }}</h1>
            @if ($subtitle)
                <p class="mp-profile-header-subtitle">{{ $subtitle }}</p>
            @endif
        </div>
    </div>
</div>