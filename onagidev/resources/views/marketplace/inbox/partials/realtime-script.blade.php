@php
    /** @var array<string, mixed> $inboxRealtime */
@endphp
<script>
window.mpInboxRealtime = @json($inboxRealtime);
</script>
@if (! empty($inboxRealtime['echo']))
    <script src="https://js.pusher.com/8.4.0-rc2/pusher.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/laravel-echo@1.19.0/dist/echo.iife.min.js" defer></script>
@endif
<script>
(function () {
    var cfg = window.mpInboxRealtime;
    if (!cfg) {
        return;
    }

    var thread = document.getElementById('mpInboxThread');
    var scrollRoot = document.querySelector('.mp-inbox-thread-scroll');
    var lastId = parseInt(String(cfg.lastMessageId || 0), 10);
    var pollTimer = null;
    var pollInFlight = false;

    function scrollToBottom() {
        if (!scrollRoot) {
            return;
        }
        scrollRoot.scrollTop = scrollRoot.scrollHeight;
    }

    function hasMessageId(id) {
        if (!thread) {
            return false;
        }
        return !!thread.querySelector('[data-message-id="' + id + '"]');
    }

    function appendMessages(messages) {
        if (!thread || !messages || !messages.length) {
            return;
        }
        var added = false;
        messages.forEach(function (item) {
            var id = parseInt(String(item.id), 10);
            if (!id || hasMessageId(id) || !item.html) {
                return;
            }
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

    function poll() {
        if (pollInFlight || document.visibilityState !== 'visible' || !cfg.pollUrl) {
            return;
        }
        pollInFlight = true;
        var url = cfg.pollUrl + (cfg.pollUrl.indexOf('?') >= 0 ? '&' : '?') + 'after=' + encodeURIComponent(String(lastId));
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

    if (cfg.echo) {
        if (typeof window.Echo === 'function') {
            setupEcho();
        } else {
            window.addEventListener('load', setupEcho);
        }
    } else {
        startPolling();
    }

    scrollToBottom();
})();
</script>