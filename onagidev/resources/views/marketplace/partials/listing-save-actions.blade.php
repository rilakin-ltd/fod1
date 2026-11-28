@php
    /** @var \App\Models\Listing $listing */
    $isLiked = $isLiked ?? false;
    $isBookmarked = $isBookmarked ?? false;
@endphp
<div class="mp-save-actions">
    @auth
        @unless ($isOwner ?? false)
            <form method="post" action="{{ route('marketplace.favourites.toggle', $listing) }}" class="mp-save-actions-form">
                @csrf
                <input type="hidden" name="type" value="like">
                <button type="submit" class="mp-save-btn {{ $isLiked ? 'is-active' : '' }}" title="{{ $isLiked ? 'Unlike' : 'Like' }}">
                    <i data-lucide="heart" style="width:17px;height:17px;" aria-hidden="true"></i>
                    <span>{{ $isLiked ? 'Liked' : 'Like' }}</span>
                </button>
            </form>
            <form method="post" action="{{ route('marketplace.favourites.toggle', $listing) }}" class="mp-save-actions-form">
                @csrf
                <input type="hidden" name="type" value="bookmark">
                <button type="submit" class="mp-save-btn {{ $isBookmarked ? 'is-active' : '' }}" title="{{ $isBookmarked ? 'Remove bookmark' : 'Bookmark' }}">
                    <i data-lucide="bookmark" style="width:17px;height:17px;" aria-hidden="true"></i>
                    <span>{{ $isBookmarked ? 'Bookmarked' : 'Bookmark' }}</span>
                </button>
            </form>
        @endunless
    @else
        <a href="{{ route('marketplace.login') }}" class="mp-save-btn">
            <i data-lucide="heart" style="width:17px;height:17px;" aria-hidden="true"></i>
            <span>Like</span>
        </a>
        <a href="{{ route('marketplace.login') }}" class="mp-save-btn">
            <i data-lucide="bookmark" style="width:17px;height:17px;" aria-hidden="true"></i>
            <span>Bookmark</span>
        </a>
    @endauth
    @if (! empty($shareUrl))
        @include('marketplace.partials.share-trigger', [
            'url' => $shareUrl,
            'title' => $shareTitle ?? '',
            'text' => $shareText ?? ($shareTitle ?? ''),
        ])
    @endif
</div>