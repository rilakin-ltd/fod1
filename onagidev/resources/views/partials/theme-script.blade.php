<script{!! $cspScriptAttr ?? '' !!}>
    (function () {
        var storageKey = 'fod-theme';

        function syncThemeUi() {
            var theme = document.documentElement.getAttribute('data-theme') || 'light';
            var isDark = theme === 'dark';
            var meta = document.querySelector('meta[name="theme-color"]');
            if (meta) {
                meta.setAttribute('content', isDark ? '#0a1210' : '#1B4332');
            }
            document.querySelectorAll('[data-theme-toggle]').forEach(function (btn) {
                btn.setAttribute('aria-label', isDark ? 'Switch to light mode' : 'Switch to dark mode');
                btn.setAttribute('title', isDark ? 'Light mode' : 'Dark mode');
            });
        }

        function setTheme(theme) {
            document.documentElement.setAttribute('data-theme', theme);
            try {
                localStorage.setItem(storageKey, theme);
            } catch (e) {}
            syncThemeUi();
            if (window.lucide) {
                lucide.createIcons();
            }
        }

        document.addEventListener('click', function (event) {
            var btn = event.target.closest('[data-theme-toggle]');
            if (!btn) {
                return;
            }
            var next = document.documentElement.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
            setTheme(next);
        });

        syncThemeUi();
    })();
</script>