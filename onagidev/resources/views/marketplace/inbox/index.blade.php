@extends('marketplace.layouts.app')

@php
    $pageTitle = 'Inbox';
@endphp

@section('content')
    <section class="mp-section mp-inbox-shell">
        <div class="mp-container mp-inbox-shell-inner">
            @include('marketplace.inbox.partials.conversation-sidebar', [
                'conversations' => $conversations,
                'activeConversationId' => $activeConversationId,
            ])

            <div class="mp-inbox-main mp-inbox-main--empty">
                <div class="mp-inbox-empty-state">
                    <h2 class="mp-inbox-empty-title">Select a conversation</h2>
                    <p class="mp-inbox-empty-text">Choose a chat on the left to view messages and contact details.</p>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    @include('marketplace.inbox.partials.inbox-summary-script', ['inboxSummaryPoll' => $inboxSummaryPoll])
@endpush