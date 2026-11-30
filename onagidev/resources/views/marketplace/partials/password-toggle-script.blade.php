<script{!! $cspScriptAttr ?? '' !!}>
    (function () {
        function bindPasswordToggles(root) {
            root.querySelectorAll('[data-password-toggle]').forEach(function (btn) {
                if (btn.dataset.bound === '1') {
                    return;
                }
                btn.dataset.bound = '1';
                btn.addEventListener('click', function () {
                    var wrap = btn.closest('.mp-password-wrap');
                    if (!wrap) {
                        return;
                    }
                    var input = wrap.querySelector('input');
                    if (!input) {
                        return;
                    }
                    var reveal = input.type === 'password';
                    input.type = reveal ? 'text' : 'password';
                    btn.setAttribute('aria-pressed', reveal ? 'true' : 'false');
                    btn.setAttribute('aria-label', reveal ? 'Hide password' : 'Show password');
                    var icon = btn.querySelector('[data-lucide]');
                    if (icon) {
                        icon.setAttribute('data-lucide', reveal ? 'eye-off' : 'eye');
                        if (window.lucide) {
                            lucide.createIcons();
                        }
                    }
                });
            });
        }
        bindPasswordToggles(document);
        document.addEventListener('DOMContentLoaded', function () {
            bindPasswordToggles(document);
        });
    })();
</script>