@auth
@php
    $navUnreadCount = \App\Support\Marketplace\InboxStats::unreadCount(auth()->user());
@endphp
<script{!! $cspScriptAttr ?? '' !!}>
window.mpInboxNavUnread = {
    pollUrl: @json(route('marketplace.inbox.unread.poll')),
    pollMs: {{ (int) config('marketplace.inbox.poll_interval_ms', 2000) }},
    initialCount: {{ (int) $navUnreadCount }},
};
</script>
<script{!! $cspScriptAttr ?? '' !!}>
(function () {
    var cfg = window.mpInboxNavUnread;
    if (!cfg || !cfg.pollUrl) {
        return;
    }

    var pollTimer = null;
    var pollInFlight = false;
    var lastCount = parseInt(String(cfg.initialCount || 0), 10);

    function displayCount(count) {
        return count > 99 ? '99+' : String(count);
    }

    function srLabel(count) {
        return count + ' unread ' + (count === 1 ? 'message' : 'messages');
    }

    function updateSlot(slot, count) {
        if (!slot) {
            return;
        }
        var slotKind = slot.getAttribute('data-mp-inbox-badge-slot') || '';
        var isMobile = slotKind === 'mobile';
        var isGreen = slotKind === 'sidebar-head';
        var badgeClass = isGreen ? 'mp-inbox-sidebar-unread-badge' : 'mp-inbox-unread-badge';
        var badge = slot.querySelector('.' + badgeClass);
        var sr = slot.querySelector('.mp-inbox-unread-sr');

        if (count <= 0) {
            if (badge) {
                badge.remove();
            }
            if (sr) {
                sr.remove();
            }
            return;
        }

        if (!badge) {
            badge = document.createElement('span');
            badge.className = badgeClass + (isMobile ? ' mp-inbox-unread-badge--mobile' : '');
            badge.setAttribute('aria-hidden', 'true');
            slot.appendChild(badge);
        }
        badge.textContent = displayCount(count);

        if (!sr) {
            sr = document.createElement('span');
            sr.className = 'mp-sr-only mp-inbox-unread-sr';
            slot.appendChild(sr);
        }
        sr.textContent = srLabel(count);
    }

    function updateSidebarRowUnread(rowSlot, count) {
        if (!rowSlot) {
            return;
        }
        var badge = rowSlot.querySelector('.mp-inbox-sidebar-unread-badge');
        if (count <= 0) {
            if (badge) {
                badge.remove();
            }
            return;
        }
        if (!badge) {
            badge = document.createElement('span');
            badge.className = 'mp-inbox-sidebar-unread-badge';
            badge.setAttribute('aria-hidden', 'true');
            rowSlot.appendChild(badge);
        }
        badge.textContent = displayCount(count);
    }

    function setUnreadCount(count) {
        count = Math.max(0, parseInt(String(count), 10) || 0);
        if (count !== lastCount) {
            lastCount = count;
            document.querySelectorAll('[data-mp-inbox-badge-slot]').forEach(function (slot) {
                updateSlot(slot, count);
            });
        }
    }

    window.mpInboxUpdateSidebarRowUnread = updateSidebarRowUnread;

    function poll() {
        if (pollInFlight || document.visibilityState !== 'visible') {
            return;
        }
        pollInFlight = true;
        fetch(cfg.pollUrl, {
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
            credentials: 'same-origin',
        })
            .then(function (res) { return res.ok ? res.json() : null; })
            .then(function (data) {
                if (data && data.unread_count !== undefined) {
                    setUnreadCount(data.unread_count);
                }
            })
            .catch(function () {})
            .finally(function () {
                pollInFlight = false;
            });
    }

    window.mpInboxSetUnreadCount = setUnreadCount;
    window.mpInboxPollNavUnread = poll;

    function startPolling() {
        var interval = parseInt(String(cfg.pollMs || 2000), 10);
        if (interval < 1200) {
            interval = 1200;
        }
        if (pollTimer) {
            clearInterval(pollTimer);
        }
        pollTimer = setInterval(poll, interval);
        poll();
    }

    if (document.readyState === 'complete') {
        window.setTimeout(startPolling, 400);
    } else {
        window.addEventListener('load', function () {
            window.setTimeout(startPolling, 400);
        }, { once: true });
    }

    document.addEventListener('visibilitychange', function () {
        if (document.visibilityState === 'visible') {
            poll();
        }
    });
})();
</script>
@endauth