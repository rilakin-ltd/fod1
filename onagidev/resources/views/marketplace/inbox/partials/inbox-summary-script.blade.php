@php
    /** @var array<string, mixed> $inboxSummaryPoll */
@endphp
<script{!! $cspScriptAttr ?? '' !!}>
window.mpInboxSummary = @json($inboxSummaryPoll);
</script>
<script{!! $cspScriptAttr ?? '' !!}>
(function () {
    var cfg = window.mpInboxSummary;
    if (!cfg || !cfg.url) {
        return;
    }

    var pollTimer = null;
    var pollInFlight = false;
    var nav = document.querySelector('.mp-inbox-sidebar-list');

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

    function ensureNav() {
        if (nav) {
            return nav;
        }
        var sidebar = document.querySelector('.mp-inbox-sidebar');
        if (!sidebar) {
            return null;
        }
        var empty = sidebar.querySelector('.mp-inbox-sidebar-empty');
        if (empty) {
            empty.remove();
        }
        nav = document.createElement('nav');
        nav.className = 'mp-inbox-sidebar-list';
        nav.setAttribute('aria-label', 'Conversations');
        var head = sidebar.querySelector('.mp-inbox-sidebar-head');
        if (head && head.nextSibling) {
            sidebar.insertBefore(nav, head.nextSibling);
        } else {
            sidebar.appendChild(nav);
        }
        return nav;
    }

    function ensureRow(item) {
        var row = document.querySelector('.mp-inbox-sidebar-item[data-conversation-id="' + item.id + '"]');
        if (row) {
            return row;
        }
        if (!ensureNav()) {
            return null;
        }
        row = document.createElement('a');
        row.href = item.url;
        row.className = 'mp-inbox-sidebar-item';
        row.setAttribute('data-conversation-id', String(item.id));
        row.innerHTML =
            '<span class="mp-inbox-sidebar-item-title"></span>' +
            '<span class="mp-inbox-sidebar-item-party"></span>' +
            '<span class="mp-inbox-sidebar-item-preview">' +
                '<span class="mp-inbox-sidebar-item-preview-text"></span>' +
            '</span>' +
            '<span class="mp-inbox-sidebar-item-foot">' +
                '<span class="mp-inbox-sidebar-item-time"></span>' +
                '<span class="mp-inbox-sidebar-row-unread-slot" data-sidebar-unread-row="' + String(item.id) + '"></span>' +
            '</span>';
        nav.appendChild(row);
        return row;
    }

    function updateRowUnread(row, count) {
        if (typeof window.mpInboxUpdateSidebarRowUnread !== 'function') {
            return;
        }
        var slot = row.querySelector('.mp-inbox-sidebar-row-unread-slot');
        window.mpInboxUpdateSidebarRowUnread(slot, count);
    }

    function updateRow(row, item) {
        if (!row) {
            return;
        }
        row.href = item.url;
        row.classList.toggle('is-active', !!item.is_active);

        var title = row.querySelector('.mp-inbox-sidebar-item-title');
        var party = row.querySelector('.mp-inbox-sidebar-item-party');
        var previewWrap = row.querySelector('.mp-inbox-sidebar-item-preview');
        var previewText = row.querySelector('.mp-inbox-sidebar-item-preview-text');
        var time = row.querySelector('.mp-inbox-sidebar-item-time');

        if (item.unread_count !== undefined) {
            updateRowUnread(row, item.unread_count);
        }

        if (title) {
            title.textContent = item.title || '';
        }
        if (party) {
            party.textContent = item.party || '';
        }
        if (time) {
            time.textContent = item.time || '';
        }

        if (previewText) {
            if (item.typing) {
                row.classList.add('is-typing');
                if (!previewText.dataset.fullPreview) {
                    previewText.dataset.fullPreview = item.preview || previewText.textContent;
                }
                previewText.textContent = 'typing…';
            } else {
                row.classList.remove('is-typing');
                previewText.textContent = item.preview || '';
                previewText.dataset.fullPreview = item.preview || '';
            }
        }

        if (previewWrap) {
            var receipt = previewWrap.querySelector('.mp-msg-receipt');
            if (item.receipt_html) {
                if (receipt) {
                    receipt.outerHTML = item.receipt_html;
                } else {
                    previewWrap.insertAdjacentHTML('afterbegin', item.receipt_html);
                }
                receipt = previewWrap.querySelector('.mp-msg-receipt');
            } else if (receipt) {
                receipt.remove();
            }
            if (receipt && item.receipt) {
                setReceiptStatus(receipt, item.receipt);
            }
        }
    }

    function applySummary(data) {
        if (!data) {
            return;
        }
        if (data.unread_count !== undefined && typeof window.mpInboxSetUnreadCount === 'function') {
            window.mpInboxSetUnreadCount(data.unread_count);
        }
        if (!data.conversations) {
            return;
        }
        ensureNav();
        if (!nav) {
            return;
        }

        var ordered = data.conversations.slice().sort(function (a, b) {
            return (b.last_message_ts || 0) - (a.last_message_ts || 0);
        });

        ordered.forEach(function (item) {
            var row = ensureRow(item);
            updateRow(row, item);
            if (row && nav.contains(row)) {
                nav.appendChild(row);
            }
        });
    }

    function poll() {
        if (pollInFlight) {
            return;
        }
        pollInFlight = true;
        var url = cfg.url;
        var active = parseInt(String(cfg.activeConversationId || '0'), 10);
        url += (url.indexOf('?') >= 0 ? '&' : '?') + 'active=' + encodeURIComponent(String(active));
        fetch(url, {
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
            credentials: 'same-origin',
        })
            .then(function (res) { return res.ok ? res.json() : null; })
            .then(applySummary)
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

    if (document.readyState === 'complete') {
        window.setTimeout(startPolling, 450);
    } else {
        window.addEventListener('load', function () {
            window.setTimeout(startPolling, 450);
        }, { once: true });
    }

    window.mpInboxApplySummary = applySummary;
    window.mpInboxPollSidebar = poll;
})();
</script>