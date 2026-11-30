<script{!! $cspScriptAttr ?? '' !!}>
(function () {
    var OPEN_MS = 320;

    function prefersReducedMotion() {
        return window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    }

    function panelEl(root) {
        return root.querySelector('.mp-overlay-panel');
    }

    window.MpOverlay = {
        isOpen: function (root) {
            return root && !root.hidden;
        },
        open: function (root, options) {
            options = options || {};
            if (!root) {
                return;
            }
            root.hidden = false;
            root.classList.remove('is-closing');
            if (options.bodyClass) {
                document.body.classList.add(options.bodyClass);
            }
            if (prefersReducedMotion()) {
                root.classList.add('is-open');
            } else {
                root.classList.remove('is-open');
                window.requestAnimationFrame(function () {
                    window.requestAnimationFrame(function () {
                        root.classList.add('is-open');
                    });
                });
            }
            if (typeof options.onOpen === 'function') {
                options.onOpen();
            }
        },
        close: function (root, options) {
            options = options || {};
            if (!root || root.hidden) {
                return;
            }
            var finish = function () {
                root.classList.remove('is-open', 'is-closing');
                root.hidden = true;
                if (options.bodyClass) {
                    document.body.classList.remove(options.bodyClass);
                }
                if (typeof options.onClose === 'function') {
                    options.onClose();
                }
            };

            root.classList.remove('is-open');
            root.classList.add('is-closing');

            if (prefersReducedMotion()) {
                finish();
                return;
            }

            var panel = panelEl(root);
            var closed = false;
            var timer = window.setTimeout(function () {
                if (!closed) {
                    closed = true;
                    finish();
                }
            }, OPEN_MS);

            if (!panel) {
                window.clearTimeout(timer);
                finish();
                return;
            }

            function onEnd(e) {
                if (e.target !== panel || closed) {
                    return;
                }
                closed = true;
                window.clearTimeout(timer);
                panel.removeEventListener('transitionend', onEnd);
                finish();
            }

            panel.addEventListener('transitionend', onEnd);
        },
    };
})();
</script>