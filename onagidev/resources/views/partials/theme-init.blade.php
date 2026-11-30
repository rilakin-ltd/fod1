<script{!! $cspScriptAttr ?? '' !!}>
    (function () {
        try {
            var storageKey = 'fod-theme';
            var stored = localStorage.getItem(storageKey);
            var prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
            var theme = stored === 'dark' || stored === 'light' ? stored : (prefersDark ? 'dark' : 'light');
            document.documentElement.setAttribute('data-theme', theme);
        } catch (e) {
            document.documentElement.setAttribute('data-theme', 'light');
        }
    })();
</script>