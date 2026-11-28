@php
    /** @var \App\Models\Message $message */
    $mine = (int) $message->sender_id === (int) $viewerId;
    $isIntro = $message->isListingIntro();
@endphp
<div
    class="mp-thread-bubble {{ $mine ? 'is-mine' : 'is-theirs' }} {{ $isIntro ? 'is-listing-context' : '' }}"
    data-message-id="{{ $message->id }}"
>
    @if ($isIntro)
        @include('marketplace.inbox.partials.listing-link-preview', ['listing' => $conversation->listing])
        <p class="mp-thread-intro-note">Customer contacted you about this product.</p>
    @else
        @include('marketplace.inbox.partials.message-attachments', ['message' => $message])
        @if (trim((string) $message->body) !== '')
            <p class="mp-thread-text">{{ $message->body }}</p>
        @endif
    @endif
    <span class="mp-thread-meta">
        {{ $message->sender?->name }} · {{ $message->created_at->format('M j, H:i') }}
    </span>
</div>