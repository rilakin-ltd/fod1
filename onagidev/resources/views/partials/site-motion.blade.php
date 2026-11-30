<style>
    @view-transition {
        navigation: auto;
    }
    ::view-transition-old(root) {
        animation: site-fade-out 0.2s ease forwards;
    }
    ::view-transition-new(root) {
        animation: site-fade-in 0.38s cubic-bezier(0.22, 1, 0.36, 1) forwards;
    }
    @keyframes site-fade-in {
        from { opacity: 0; transform: translateY(8px); }
        to { opacity: 1; transform: translateY(0); }
    }
    @keyframes site-fade-out {
        from { opacity: 1; }
        to { opacity: 0.94; }
    }
    html { background: var(--color-cloud, #fff); }
    html[data-theme='dark'] { background: #0a1210; }
    #main-content {
        animation: site-fade-in 0.5s cubic-bezier(0.22, 1, 0.36, 1) backwards;
    }
    .navbar,
    .footer {
        transition: opacity 0.25s ease;
    }
    @media (prefers-reduced-motion: reduce) {
        #main-content,
        ::view-transition-old(root),
        ::view-transition-new(root) {
            animation: none !important;
        }
    }
</style>
<script{!! $cspScriptAttr ?? '' !!}>
    (function () {
        if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            return;
        }
        document.addEventListener('click', function (event) {
            if (event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
                return;
            }
            var anchor = event.target.closest('a[href]');
            if (!anchor || anchor.target === '_blank' || anchor.hasAttribute('download')) {
                return;
            }
            var href = anchor.getAttribute('href');
            if (!href || href.charAt(0) === '#') {
                return;
            }
            var url = new URL(anchor.href, window.location.origin);
            if (url.origin !== window.location.origin) {
                return;
            }
            if (!document.startViewTransition) {
                return;
            }
            event.preventDefault();
            document.startViewTransition(function () {
                window.location.href = anchor.href;
            });
        });
    })();
</script>