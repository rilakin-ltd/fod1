@extends('marketplace.layouts.app')

@php
    $pageTitle = 'Inbox';
@endphp

@section('content')
    <section class="mp-section">
        <div class="mp-container" style="max-width:800px;">
            <div class="mp-section-head">
                <h1 class="mp-page-title">Inbox</h1>
                <a href="{{ route('marketplace.inbox.index', ['archived' => request('archived') ? null : 1]) }}" class="mp-btn mp-btn-outline">
                    {{ request('archived') ? 'Active' : 'Archived' }}
                </a>
            </div>

            @if ($conversations->isEmpty())
                <div class="mp-empty">No conversations yet. Send an enquiry from a product page.</div>
            @else
                <div class="mp-inbox-list">
                    @foreach ($conversations as $conversation)
                        @php
                            $latest = $conversation->latestMessage;
                        @endphp
                        <a href="{{ route('marketplace.inbox.show', $conversation) }}" class="mp-inbox-row">
                            <div>
                                <strong style="color:var(--mp-text-strong, var(--mp-midnight));">{{ $conversation->listing?->title }}</strong>
                                <p style="font-size:0.8rem;color:var(--mp-muted);margin-top:0.2rem;">
                                    {{ auth()->id() === $conversation->buyer_id ? 'To: ' : 'From: ' }}
                                    {{ $conversation->otherPartyName(auth()->user()) }}
                                </p>
                                @if ($latest)
                                    <p style="font-size:0.85rem;color:var(--mp-slate);margin-top:0.35rem;">
                                        {{ \Illuminate\Support\Str::limit($latest->inboxPreviewText($conversation->listing), 100) }}
                                    </p>
                                @endif
                            </div>
                            <span style="font-size:0.75rem;color:var(--mp-muted);white-space:nowrap;">
                                {{ $conversation->last_message_at?->diffForHumans() }}
                            </span>
                        </a>
                    @endforeach
                </div>
                <div style="margin-top:1rem;">{{ $conversations->links() }}</div>
            @endif
        </div>
    </section>
@endsection