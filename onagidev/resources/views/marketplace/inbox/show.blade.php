@extends('marketplace.layouts.app')

@php
    $pageTitle = 'Conversation';
    $hasListingIntro = $conversation->messages->contains(fn ($m) => $m->isListingIntro());
    $viewerId = auth()->id();
@endphp

@section('content')
    <section class="mp-section mp-inbox-conversation">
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
                <div class="mp-alert mp-alert-success mp-inbox-status" role="status">{{ session('status') }}</div>
            @endif

            <div class="mp-inbox-thread-scroll">
            <div
                class="mp-thread"
                id="mpInboxThread"
                data-conversation-id="{{ $conversation->id }}"
            >
                @if (! $hasListingIntro && $conversation->listing)
                    <div class="mp-thread-bubble is-theirs is-listing-context" data-legacy-listing-intro="1">
                        @include('marketplace.inbox.partials.listing-link-preview', ['listing' => $conversation->listing])
                        <span class="mp-thread-meta">
                            {{ $conversation->buyer?->name }} · Product context
                        </span>
                    </div>
                @endif

                @foreach ($conversation->messages as $message)
                    @include('marketplace.inbox.partials.message-bubble', [
                        'message' => $message,
                        'conversation' => $conversation,
                        'viewerId' => $viewerId,
                    ])
                @endforeach
            </div>
            </div>
        </div>

        <div class="mp-inbox-compose-dock">
            <div class="mp-container mp-inbox-compose-dock-inner">
                @include('marketplace.inbox.partials.compose-bar')
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    @include('marketplace.inbox.partials.realtime-script', ['inboxRealtime' => $inboxRealtime])
    @include('marketplace.inbox.partials.compose-script')
@endpush