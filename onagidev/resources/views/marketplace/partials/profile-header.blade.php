@php
    /** @var \App\Models\User $profileUser */
    $displayName = $displayName ?? $profileUser->name;
    $subtitle = $subtitle ?? null;
@endphp
<div class="mp-profile-header">
    <div class="mp-profile-cover{{ $profileUser->coverUrl() ? '' : ' mp-profile-cover--default' }}">
        @if ($profileUser->coverUrl())
            <img src="{{ $profileUser->coverUrl() }}" alt="">
        @endif
    </div>
    <div class="mp-profile-header-body">
        <div class="mp-profile-avatar{{ $profileUser->avatarUrl() ? '' : ' mp-profile-avatar--initials' }}">
            @if ($profileUser->avatarUrl())
                <img src="{{ $profileUser->avatarUrl() }}" alt="">
            @else
                <span aria-hidden="true">{{ $profileUser->profileInitials() }}</span>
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