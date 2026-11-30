<script{!! $cspScriptAttr ?? '' !!}>
(function () {
    var sheet = document.getElementById('mp-share-sheet');
    if (!sheet) {
        return;
    }

    var preview = document.getElementById('mp-share-sheet-preview');
    var statusEl = document.getElementById('mp-share-sheet-status');
    var nativeBtn = document.getElementById('mp-share-native-btn');
    var smsBtn = document.getElementById('mp-share-sms-btn');
    var state = { url: '', title: '', text: '' };

    function composeMessage() {
        var text = (state.text || state.title || '').trim();
        var url = state.url || '';
        if (!text) {
            return url;
        }
        if (!url) {
            return text;
        }
        return text + '\n' + url;
    }

    function encode(val) {
        return encodeURIComponent(val || '');
    }

    function setStatus(message, show) {
        if (!statusEl) {
            return;
        }
        if (!show) {
            statusEl.hidden = true;
            statusEl.textContent = '';
            return;
        }
        statusEl.textContent = message;
        statusEl.hidden = false;
        window.setTimeout(function () {
            setStatus('', false);
        }, 2400);
    }

    function updateLinks() {
        var url = state.url;
        var title = state.title;
        var message = composeMessage();

        sheet.querySelectorAll('[data-share-action]').forEach(function (el) {
            var action = el.getAttribute('data-share-action');
            if (action === 'copy' || action === 'native') {
                return;
            }
            var href = '#';
            switch (action) {
                case 'whatsapp':
                    href = 'https://wa.me/?text=' + encode(message);
                    break;
                case 'whatsapp-business':
                    href = 'https://api.whatsapp.com/send?text=' + encode(message);
                    break;
                case 'x':
                    href = 'https://twitter.com/intent/tweet?text=' + encode(title) + '&url=' + encode(url);
                    break;
                case 'facebook':
                    href = 'https://www.facebook.com/sharer/sharer.php?u=' + encode(url);
                    break;
                case 'linkedin':
                    href = 'https://www.linkedin.com/sharing/share-offsite/?url=' + encode(url);
                    break;
                case 'telegram':
                    href = 'https://t.me/share/url?url=' + encode(url) + '&text=' + encode(title);
                    break;
                case 'email':
                    href = 'mailto:?subject=' + encode(title) + '&body=' + encode(message);
                    break;
                case 'sms':
                    href = 'sms:?&body=' + encode(message);
                    break;
            }
            if (el.tagName === 'A') {
                el.setAttribute('href', href);
            }
        });

        if (preview) {
            preview.textContent = title;
            preview.hidden = !title;
        }
    }

    function openSheet(trigger) {
        state.url = trigger.getAttribute('data-share-url') || window.location.href;
        state.title = trigger.getAttribute('data-share-title') || document.title;
        state.text = trigger.getAttribute('data-share-text') || state.title;
        updateLinks();
        var supportsNative = typeof navigator !== 'undefined' && typeof navigator.share === 'function';
        if (nativeBtn) {
            nativeBtn.hidden = !supportsNative;
        }
        if (smsBtn) {
            smsBtn.hidden = supportsNative;
        }
        window.MpOverlay.open(sheet, {
            bodyClass: 'mp-share-sheet-open',
            onOpen: function () {
                if (typeof lucide !== 'undefined') {
                    lucide.createIcons();
                }
                var closeBtn = sheet.querySelector('.mp-share-sheet-close');
                if (closeBtn) {
                    closeBtn.focus();
                }
            },
        });
    }

    function closeSheet() {
        window.MpOverlay.close(sheet, {
            bodyClass: 'mp-share-sheet-open',
            onClose: function () {
                setStatus('', false);
            },
        });
    }

    document.querySelectorAll('[data-mp-share-open]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            openSheet(btn);
        });
    });

    sheet.querySelectorAll('[data-share-sheet-close]').forEach(function (el) {
        el.addEventListener('click', closeSheet);
    });

    var copyBtn = sheet.querySelector('[data-share-action="copy"]');
    if (copyBtn) {
        copyBtn.addEventListener('click', function () {
            var url = state.url;
            if (!url) {
                return;
            }
            function onCopied() {
                setStatus('Link copied to clipboard.', true);
            }
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(url).then(onCopied).catch(function () {
                    setStatus('Could not copy link.', true);
                });
            } else {
                var input = document.createElement('input');
                input.value = url;
                document.body.appendChild(input);
                input.select();
                try {
                    document.execCommand('copy');
                    onCopied();
                } catch (e) {
                    setStatus('Could not copy link.', true);
                }
                document.body.removeChild(input);
            }
        });
    }

    if (nativeBtn) {
        nativeBtn.addEventListener('click', function () {
            if (!navigator.share) {
                return;
            }
            navigator.share({
                title: state.title,
                text: composeMessage(),
                url: state.url,
            }).catch(function () {
                /* user cancelled */
            });
        });
    }

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && window.MpOverlay.isOpen(sheet)) {
            closeSheet();
        }
    });
})();
</script>