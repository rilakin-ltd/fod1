@php
    /** @var array<string, mixed> $inboxRealtime */
@endphp
<script{!! $cspScriptAttr ?? '' !!}>
window.mpInboxRealtime = @json($inboxRealtime);
</script>
@if (! empty($inboxRealtime['echo']))
    <script src="https://js.pusher.com/8.4.0-rc2/pusher.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/laravel-echo@1.19.0/dist/echo.iife.min.js" defer></script>
@endif
<script{!! $cspScriptAttr ?? '' !!}>
(function () {
    var cfg = window.mpInboxRealtime;
    if (!cfg) {
        return;
    }

    var thread = document.getElementById('mpInboxThread');
    var scrollRoot = document.querySelector('.mp-inbox-thread-scroll');
    var typingLine = document.getElementById('mpInboxTypingLine');
    var presenceLine = document.getElementById('mpInboxPresenceLine');
    var lastId = parseInt(String(cfg.lastMessageId || 0), 10);
    var pollTimer = null;
    var pollInFlight = false;
    var seenMessageIds = new Set();

    if (thread) {
        thread.querySelectorAll('[data-message-id]').forEach(function (el) {
            var seedId = parseInt(String(el.getAttribute('data-message-id') || ''), 10);
            if (seedId > 0) {
                seenMessageIds.add(seedId);
            }
        });
    }

    function scrollToBottom() {
        if (!scrollRoot) {
            return;
        }
        scrollRoot.scrollTop = scrollRoot.scrollHeight;
    }

    function hasMessageId(id) {
        if (!id || seenMessageIds.has(id)) {
            return true;
        }
        if (!thread) {
            return false;
        }
        return !!thread.querySelector('[data-message-id="' + id + '"]');
    }

    function setReceiptStatus(receiptEl, status) {
        if (!receiptEl || !status) {
            return;
        }
        receiptEl.className = 'mp-msg-receipt mp-msg-receipt--' + status;
        receiptEl.setAttribute('data-receipt-status', status);
        var title = status === 'read' ? 'Read' : (status === 'delivered' ? 'Delivered' : 'Sent');
        receiptEl.setAttribute('title', title);
        receiptEl.setAttribute('aria-label', 'Message ' + title.toLowerCase());
    }

    function updateReceipts(receipts) {
        if (!thread || !receipts || !receipts.length) {
            return;
        }
        receipts.forEach(function (item) {
            var bubble = thread.querySelector('[data-message-id="' + item.id + '"]');
            if (!bubble) {
                return;
            }
            var receipt = bubble.querySelector('.mp-msg-receipt');
            if (receipt) {
                setReceiptStatus(receipt, item.status);
            }
        });
    }

    function updatePresence(presence) {
        if (!presenceLine || !presence) {
            return;
        }
        var labelEl = document.getElementById('mpInboxPresenceLabel');
        if (labelEl) {
            labelEl.textContent = presence.label || '';
        }
        presenceLine.classList.toggle('is-online', !!presence.online);
        if (presence.online && !presenceLine.querySelector('.mp-inbox-presence-dot')) {
            var dot = document.createElement('span');
            dot.className = 'mp-inbox-presence-dot';
            dot.setAttribute('aria-hidden', 'true');
            presenceLine.insertBefore(dot, presenceLine.firstChild);
        }
        if (!presence.online) {
            var existing = presenceLine.querySelector('.mp-inbox-presence-dot');
            if (existing) {
                existing.remove();
            }
        }
    }

    function updateTyping(typing, label) {
        if (!typingLine) {
            return;
        }
        if (typing && label) {
            typingLine.textContent = label;
            typingLine.hidden = false;
        } else {
            typingLine.hidden = true;
            typingLine.textContent = '';
        }
    }

    function appendMessages(messages) {
        if (!thread || !messages || !messages.length) {
            return;
        }
        var added = false;
        messages.forEach(function (item) {
            var id = parseInt(String(item.id), 10);
            if (!id || !item.html || hasMessageId(id)) {
                return;
            }
            seenMessageIds.add(id);
            thread.insertAdjacentHTML('beforeend', item.html);
            if (id > lastId) {
                lastId = id;
            }
            added = true;
        });
        if (added && window.lucide) {
            window.lucide.createIcons();
        }
        if (added) {
            scrollToBottom();
        }
    }

    window.mpInboxAppendMessages = appendMessages;
    window.mpInboxGetLastMessageId = function () { return lastId; };
    window.mpInboxSetLastMessageId = function (id) {
        lastId = parseInt(String(id), 10) || lastId;
    };
    window.mpInboxSetReceiptStatus = setReceiptStatus;

    function poll() {
        if (pollInFlight || !cfg.pollUrl) {
            return;
        }
        pollInFlight = true;
        var readAck = document.visibilityState === 'visible' ? '1' : '0';
        var url = cfg.pollUrl + (cfg.pollUrl.indexOf('?') >= 0 ? '&' : '?') + 'after=' + encodeURIComponent(String(lastId)) + '&read=' + readAck;
        fetch(url, {
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
            credentials: 'same-origin',
        })
            .then(function (res) { return res.ok ? res.json() : null; })
            .then(function (data) {
                if (!data) {
                    return;
                }
                if (data.messages && data.messages.length) {
                    appendMessages(data.messages);
                }
                if (data.last_id) {
                    lastId = Math.max(lastId, parseInt(String(data.last_id), 10));
                }
                if (data.receipts) {
                    updateReceipts(data.receipts);
                }
                if (data.typing !== undefined) {
                    updateTyping(!!data.typing, data.typing_label || '');
                }
                if (data.presence) {
                    updatePresence(data.presence);
                }
                if (data.unread_count !== undefined && typeof window.mpInboxSetUnreadCount === 'function') {
                    window.mpInboxSetUnreadCount(data.unread_count);
                }
                if (typeof window.mpInboxPollSidebar === 'function') {
                    window.mpInboxPollSidebar();
                }
            })
            .catch(function () {})
            .finally(function () {
                pollInFlight = false;
            });
    }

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

    function setupEcho() {
        if (!cfg.echo || typeof window.Echo !== 'function' || typeof window.Pusher === 'undefined') {
            startPolling();
            return;
        }

        var echoOpts = cfg.echo;
        window.Pusher = window.Pusher;
        var echoConfig = {
            broadcaster: 'pusher',
            key: echoOpts.key,
            cluster: echoOpts.cluster || 'mt1',
            wsHost: echoOpts.wsHost,
            wsPort: echoOpts.wsPort,
            wssPort: echoOpts.wssPort,
            forceTLS: !!echoOpts.forceTLS,
            enabledTransports: echoOpts.enabledTransports || ['ws', 'wss'],
            authEndpoint: echoOpts.authEndpoint,
            auth: {
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
                },
            },
        };
        if (echoOpts.driver === 'pusher') {
            echoConfig = {
                broadcaster: 'pusher',
                key: echoOpts.key,
                cluster: echoOpts.cluster || 'mt1',
                authEndpoint: echoOpts.authEndpoint,
                auth: echoConfig.auth,
            };
        }

        try {
            window.Echo = new window.Echo(echoConfig);
            window.Echo.private('marketplace.conversation.' + cfg.conversationId)
                .listen('.message.sent', function () {
                    poll();
                });
            startPolling();
        } catch (e) {
            startPolling();
        }
    }

    document.addEventListener('visibilitychange', function () {
        if (document.visibilityState === 'visible') {
            poll();
        }
    });

    function bootRealtime() {
        if (cfg.echo) {
            if (typeof window.Echo === 'function') {
                setupEcho();
            } else {
                window.addEventListener('load', setupEcho, { once: true });
            }
        } else {
            startPolling();
        }
    }

    if (document.readyState === 'complete') {
        window.setTimeout(bootRealtime, 500);
    } else {
        window.addEventListener('load', function () {
            window.setTimeout(bootRealtime, 500);
        }, { once: true });
    }

    scrollToBottom();
})();
</script>