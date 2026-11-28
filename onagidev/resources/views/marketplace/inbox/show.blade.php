@extends('marketplace.layouts.app')

@php
    $pageTitle = 'Conversation';
    $hasListingIntro = $conversation->messages->contains(fn ($m) => $m->isListingIntro());
    $viewerId = auth()->id();
@endphp

@section('content')
    <section class="mp-section mp-inbox-shell mp-inbox-shell--show">
        <div class="mp-container mp-inbox-shell-inner">
            @include('marketplace.inbox.partials.conversation-sidebar', [
                'conversations' => $conversationSidebar,
                'activeConversationId' => $activeConversationId,
            ])

            <div class="mp-inbox-main mp-inbox-conversation">
                <div class="mp-inbox-conversation-top">
                    <a href="{{ route('marketplace.inbox.index') }}" class="mp-inbox-back-link">← All chats</a>

                    @include('marketplace.inbox.partials.counterparty-panel', [
                        'conversation' => $conversation,
                        'counterpartyContact' => $counterpartyContact,
                    ])

                    @if (session('status'))
                        <div class="mp-alert mp-alert-success mp-inbox-status" role="status">{{ session('status') }}</div>
                    @endif
                </div>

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

                <p class="mp-inbox-typing-line" id="mpInboxTypingLine" hidden></p>

                <div class="mp-inbox-compose-dock mp-inbox-compose-dock--pinned">
                    @include('marketplace.inbox.partials.compose-bar')
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    @include('marketplace.inbox.partials.realtime-script', ['inboxRealtime' => $inboxRealtime])
    @include('marketplace.inbox.partials.compose-script')
    @include('marketplace.inbox.partials.inbox-summary-script', ['inboxSummaryPoll' => $inboxSummaryPoll])
@endpush