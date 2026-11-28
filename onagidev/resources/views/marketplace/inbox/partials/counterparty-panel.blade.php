@php
    $contact = $counterpartyContact ?? [];
    $listing = $conversation->listing;
@endphp
<header class="mp-inbox-contact-panel">
    <div class="mp-inbox-contact-main">
        @if (! empty($contact['seller_profile']))
            @php $seller = $contact['seller_profile']; @endphp
            <span class="mp-inbox-contact-avatar-wrap">
                @if ($seller->publicAvatarUrl())
                    <img src="{{ $seller->publicAvatarUrl() }}" alt="" class="mp-inbox-contact-avatar">
                @else
                    <span class="mp-inbox-contact-avatar mp-inbox-contact-avatar--initials">{{ $seller->publicAvatarInitials() }}</span>
                @endif
            </span>
        @elseif (! empty($contact['profile_user']))
            @php $person = $contact['profile_user']; @endphp
            <span class="mp-inbox-contact-avatar-wrap">
                @if ($person->avatarUrl())
                    <img src="{{ $person->avatarUrl() }}" alt="" class="mp-inbox-contact-avatar">
                @else
                    <span class="mp-inbox-contact-avatar mp-inbox-contact-avatar--initials">{{ $person->profileInitials() }}</span>
                @endif
            </span>
        @endif
        <div class="mp-inbox-contact-text">
            <p class="mp-inbox-contact-eyebrow">{{ $contact['label'] ?? 'Contact' }}</p>
            <h2 class="mp-inbox-contact-name">{{ $contact['display_name'] ?? 'Contact' }}</h2>
            @php $presence = $contact['presence'] ?? []; @endphp
            <p
                class="mp-inbox-contact-presence {{ ! empty($presence['online']) ? 'is-online' : '' }}"
                id="mpInboxPresenceLine"
            >
                @if (! empty($presence['online']))
                    <span class="mp-inbox-presence-dot" aria-hidden="true"></span>
                @endif
                <span class="mp-inbox-presence-label" id="mpInboxPresenceLabel">{{ $presence['label'] ?? 'Last active recently' }}</span>
            </p>
            @if ($listing)
                <p class="mp-inbox-contact-listing">
                    Re: <a href="{{ route('marketplace.products.show', $listing->slug) }}">{{ \Illuminate\Support\Str::limit($listing->title, 50) }}</a>
                </p>
            @endif
        </div>
    </div>
    <dl class="mp-inbox-contact-details">
        @if (! empty($contact['email']))
            <div>
                <dt>Email</dt>
                <dd><a href="mailto:{{ $contact['email'] }}">{{ $contact['email'] }}</a></dd>
            </div>
        @endif
        @if (! empty($contact['phone']))
            <div>
                <dt>Phone</dt>
                <dd><a href="tel:{{ preg_replace('/\s+/', '', $contact['phone']) }}">{{ $contact['phone'] }}</a></dd>
            </div>
        @endif
        @if (! empty($contact['shop_url']))
            <div>
                <dt>Shop</dt>
                <dd><a href="{{ $contact['shop_url'] }}">{{ $contact['shop_name'] }}</a></dd>
            </div>
        @endif
    </dl>
    <p class="mp-inbox-contact-note">You can use these details to reach them outside the marketplace if needed.</p>
</header>