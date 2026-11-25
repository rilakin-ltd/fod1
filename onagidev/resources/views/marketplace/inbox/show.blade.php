@extends('marketplace.layouts.app')

@php
    $pageTitle = 'Conversation';
@endphp

@section('content')
    <section class="mp-section">
        <div class="mp-container" style="max-width:760px;">
            <p class="mp-breadcrumb">
                <a href="{{ route('marketplace.inbox.index') }}">Inbox</a> / Conversation
            </p>

            <div class="mp-form-card" style="margin-bottom:1rem;">
                <strong style="color:var(--mp-text-strong, var(--mp-midnight));">{{ $conversation->listing?->title }}</strong>
                <p style="font-size:0.85rem;color:var(--mp-muted);margin-top:0.35rem;">
                    {{ $conversation->listing?->formattedPrice() }}
                    ·
                    <a href="{{ route('marketplace.products.show', $conversation->listing?->slug) }}">View product</a>
                </p>
                <p style="font-size:0.85rem;color:var(--mp-muted);">
                    {{ $conversation->otherPartyName(auth()->user()) }}
                </p>
            </div>

            @if (session('status'))
                <div class="mp-alert mp-alert-success">{{ session('status') }}</div>
            @endif

            <div class="mp-thread">
                @foreach ($conversation->messages as $message)
                    @php
                        $mine = $message->sender_id === auth()->id();
                    @endphp
                    <div class="mp-thread-bubble {{ $mine ? 'is-mine' : 'is-theirs' }}">
                        <p style="margin:0;white-space:pre-line;">{{ $message->body }}</p>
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