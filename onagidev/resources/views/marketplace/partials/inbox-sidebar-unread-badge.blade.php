@php
    $count = (int) ($count ?? ($unreadCount ?? 0));
    $display = $count > 99 ? '99+' : (string) $count;
@endphp
@if ($count > 0)
    <span class="mp-inbox-sidebar-unread-badge {{ $badgeClass ?? '' }}" aria-hidden="true">{{ $display }}</span>
@endif