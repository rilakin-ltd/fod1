@php
    $count = (int) ($inboxUnreadCount ?? 0);
    $display = $count > 99 ? '99+' : (string) $count;
@endphp
@if ($count > 0)
    <span
        class="mp-inbox-unread-badge {{ $badgeClass ?? '' }}"
        aria-hidden="true"
    >{{ $display }}</span>
    <span class="mp-sr-only mp-inbox-unread-sr">{{ $count }} unread {{ $count === 1 ? 'message' : 'messages' }}</span>
@endif