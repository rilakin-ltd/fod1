@extends('marketplace.layouts.app')

@php
    $pageTitle = 'Conversation';
    $hasListingIntro = $conversation->messages->contains(fn ($m) => $m->isListingIntro());
@endphp

@section('content')
    <section class="mp-section">
        <div class="mp-container" style="max-width:760px;">
            <p class="mp-breadcrumb">
                <a href="{{ route('marketplace.inbox.index') }}">Inbox</a> / Conversation
            </p>

            <div class="mp-form-card" style="margin-bottom:1rem;">
                <p style="font-size:0.85rem;color:var(--mp-muted);margin:0;">
                    {{ $conversation->otherPartyName(auth()->user()) }}
                </p>
            </div>

            @if (session('status'))
                <div class="mp-alert mp-alert-success">{{ session('status') }}</div>
            @endif

            <div class="mp-thread">
                @if (! $hasListingIntro && $conversation->listing)
                    <div class="mp-thread-bubble is-theirs is-listing-context">
                        @include('marketplace.inbox.partials.listing-link-preview', ['listing' => $conversation->listing])
                        <span class="mp-thread-meta">
                            {{ $conversation->buyer?->name }} · Product context
                        </span>
                    </div>
                @endif

                @foreach ($conversation->messages as $message)
                    @php
                        $mine = $message->sender_id === auth()->id();
                        $isIntro = $message->isListingIntro();
                    @endphp
                    <div class="mp-thread-bubble {{ $mine ? 'is-mine' : 'is-theirs' }} {{ $isIntro ? 'is-listing-context' : '' }}">
                        @if ($isIntro)
                            @include('marketplace.inbox.partials.listing-link-preview', ['listing' => $conversation->listing])
                            <p class="mp-thread-intro-note">Customer contacted you about this product.</p>
                        @else
                            <p style="margin:0;white-space:pre-line;">{{ $message->body }}</p>
                        @endif
                        <span class="mp-thread-meta">
                            {{ $message->sender?->name }} · {{ $message->created_at->format('M j, H:i') }}
                        </span>
                    </div>
                @endforeach
            </div>

            <form method="post" action="{{ route('marketplace.inbox.messages.store', $conversation) }}" class="mp-form-card" style="margin-top:1rem;">
                @csrf
                <div class="mp-field">
                    <label for="body">Your message</label>
                    <textarea id="body" name="body" class="mp-input" rows="4" required placeholder="Type your message...">{{ old('body') }}</textarea>
                    @error('body')<p class="mp-field-error">{{ $message }}</p>@enderror
                </div>
                <button type="submit" class="mp-btn mp-btn-primary">Send</button>
            </form>

            <form method="post" action="{{ route('marketplace.inbox.archive', $conversation) }}" style="margin-top:0.75rem;">
                @csrf
                <button type="submit" class="mp-btn mp-btn-outline">Archive conversation</button>
            </form>
        </div>
    </section>
@endsection