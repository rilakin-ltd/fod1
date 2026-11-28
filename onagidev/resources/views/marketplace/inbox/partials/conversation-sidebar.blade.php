@php
    /** @var iterable<\App\Models\Conversation> $conversations */
    /** @var int|null $activeConversationId */
    $viewer = auth()->user();
    $sidebarUnreadTotal = \App\Support\Marketplace\InboxStats::unreadCount($viewer);
@endphp
<aside class="mp-inbox-sidebar" aria-label="Conversations">
    <div class="mp-inbox-sidebar-head">
        <h1 class="mp-inbox-sidebar-title">
            Inbox
            <span class="mp-inbox-nav-badge-slot" data-mp-inbox-badge-slot="sidebar-head">
                @include('marketplace.partials.inbox-sidebar-unread-badge', ['count' => $sidebarUnreadTotal])
            </span>
        </h1>
    </div>
    @if ($conversations->count() === 0)
        <p class="mp-inbox-sidebar-empty">No conversations yet.</p>
    @else
        <nav class="mp-inbox-sidebar-list">
            @foreach ($conversations as $item)
                @php
                    $latest = $item->latestMessage;
                    $isActive = (int) $activeConversationId === (int) $item->id;
                @endphp
                <a
                    href="{{ route('marketplace.inbox.show', $item) }}"
                    class="mp-inbox-sidebar-item {{ $isActive ? 'is-active' : '' }}"
                    data-conversation-id="{{ $item->id }}"
                >
                    <span class="mp-inbox-sidebar-item-title">{{ \Illuminate\Support\Str::limit($item->listing?->title ?? 'Conversation', 42) }}</span>
                    <span class="mp-inbox-sidebar-item-party">
                        {{ $viewer->id === $item->buyer_id ? 'To' : 'From' }}:
                        {{ $item->otherPartyName($viewer) }}
                    </span>
                    @if ($latest)
                        <span class="mp-inbox-sidebar-item-preview">
                            @if ((int) $latest->sender_id === (int) $viewer->id && ! $latest->isListingIntro())
                                @include('marketplace.inbox.partials.message-receipt', ['message' => $latest])
                            @endif
                            <span class="mp-inbox-sidebar-item-preview-text">
                                {{ \Illuminate\Support\Str::limit($latest->inboxPreviewText($item->listing), 56) }}
                            </span>
                        </span>
                    @endif
                    <span class="mp-inbox-sidebar-item-foot">
                        @if ($item->last_message_at)
                            <span class="mp-inbox-sidebar-item-time">{{ $item->last_message_at->diffForHumans() }}</span>
                        @endif
                        <span class="mp-inbox-sidebar-row-unread-slot" data-sidebar-unread-row="{{ $item->id }}">
                            @include('marketplace.partials.inbox-sidebar-unread-badge', [
                                'count' => (int) ($item->unread_messages_count ?? 0),
                            ])
                        </span>
                    </span>
                </a>
            @endforeach
        </nav>
        @if ($conversations instanceof \Illuminate\Contracts\Pagination\Paginator && $conversations->hasPages())
            <div class="mp-inbox-sidebar-pagination">{{ $conversations->links() }}</div>
        @endif
    @endif
</aside>