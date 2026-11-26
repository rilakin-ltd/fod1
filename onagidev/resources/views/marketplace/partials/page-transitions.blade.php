<style id="mp-critical-surface">
    html { background: #ffffff; }
    html[data-theme='dark'] { background: #0a1210; }
</style>
<style>
    :root {
        --mp-motion-duration: 0.42s;
        --mp-motion-ease: cubic-bezier(0.22, 1, 0.36, 1);
        --mp-motion-stagger: 0.045s;
    }

    @view-transition {
        navigation: auto;
    }

    ::view-transition-old(root) {
        animation: mp-page-fade-out 0.22s ease forwards;
    }

    ::view-transition-new(root) {
        animation: mp-page-fade-in var(--mp-motion-duration) var(--mp-motion-ease) forwards;
    }

  .mp-route-progress {
        position: fixed;
        top: 0;
        left: 0;
        z-index: 500;
        height: 2px;
        width: 0;
        background: linear-gradient(90deg, #2d6a4f, #1b4332);
        opacity: 0;
        transition: opacity 0.2s ease, width 0.35s var(--mp-motion-ease);
        pointer-events: none;
    }

    body.mp-is-leaving .mp-route-progress {
        opacity: 1;
        width: 72%;
    }

    body.mp-is-leaving .mp-page-shell {
        opacity: 0;
        transform: translateY(6px);
        transition: opacity 0.22s ease, transform 0.22s ease;
    }

    .mp-page-shell {
        opacity: 0;
        transform: translateY(14px);
        transition: opacity var(--mp-motion-duration) var(--mp-motion-ease),
            transform var(--mp-motion-duration) var(--mp-motion-ease);
    }

    body.mp-enter-active .mp-page-shell,
    body.mp-enter-done .mp-page-shell {
        opacity: 1;
        transform: translateY(0);
    }

    .mp-header,
    .mp-footer,
    .mp-mobile-nav {
        transition: opacity 0.25s ease;
    }

    body.mp-is-leaving .mp-header,
    body.mp-is-leaving .mp-footer,
    body.mp-is-leaving .mp-mobile-nav {
        opacity: 0.92;
    }

    @keyframes mp-page-fade-in {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    @keyframes mp-page-fade-out {
        from { opacity: 1; }
        to { opacity: 0.92; }
    }

    @keyframes mp-rise-in {
        from {
            opacity: 0;
            transform: translateY(14px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    body.mp-enter-done .mp-section,
    body.mp-enter-done .mp-seller-section,
    body.mp-enter-done .mp-hero {
        animation: mp-rise-in 0.55s var(--mp-motion-ease) backwards;
    }

    body.mp-enter-done .mp-section:nth-of-type(2),
    body.mp-enter-done .mp-seller-section .mp-seller-layout {
        animation-delay: calc(var(--mp-motion-stagger) * 2);
    }

    body.mp-enter-done .mp-section:nth-of-type(3) {
        animation-delay: calc(var(--mp-motion-stagger) * 4);
    }

    body.mp-enter-done .mp-page-title,
    body.mp-enter-done .mp-breadcrumb {
        animation: mp-rise-in 0.5s var(--mp-motion-ease) backwards;
    }

    body.mp-enter-done .mp-breadcrumb {
        animation-delay: var(--mp-motion-stagger);
    }

    body.mp-enter-done .mp-categories > .mp-category-card,
    body.mp-enter-done .mp-listings > .mp-listing-card,
    body.mp-enter-done .mp-listings > article {
        animation: mp-rise-in 0.48s var(--mp-motion-ease) backwards;
    }

    body.mp-enter-done .mp-categories > .mp-category-card:nth-child(1),
    body.mp-enter-done .mp-listings > .mp-listing-card:nth-child(1),
    body.mp-enter-done .mp-listings > article:nth-child(1) { animation-delay: calc(var(--mp-motion-stagger) * 1); }
    body.mp-enter-done .mp-categories > .mp-category-card:nth-child(2),
    body.mp-enter-done .mp-listings > .mp-listing-card:nth-child(2),
    body.mp-enter-done .mp-listings > article:nth-child(2) { animation-delay: calc(var(--mp-motion-stagger) * 2); }
    body.mp-enter-done .mp-categories > .mp-category-card:nth-child(3),
    body.mp-enter-done .mp-listings > .mp-listing-card:nth-child(3),
    body.mp-enter-done .mp-listings > article:nth-child(3) { animation-delay: calc(var(--mp-motion-stagger) * 3); }
    body.mp-enter-done .mp-categories > .mp-category-card:nth-child(4),
    body.mp-enter-done .mp-listings > .mp-listing-card:nth-child(4),
    body.mp-enter-done .mp-listings > article:nth-child(4) { animation-delay: calc(var(--mp-motion-stagger) * 4); }
    body.mp-enter-done .mp-categories > .mp-category-card:nth-child(5),
    body.mp-enter-done .mp-listings > .mp-listing-card:nth-child(5),
    body.mp-enter-done .mp-listings > article:nth-child(5) { animation-delay: calc(var(--mp-motion-stagger) * 5); }
    body.mp-enter-done .mp-categories > .mp-category-card:nth-child(6),
    body.mp-enter-done .mp-listings > .mp-listing-card:nth-child(6),
    body.mp-enter-done .mp-listings > article:nth-child(6) { animation-delay: calc(var(--mp-motion-stagger) * 6); }
    body.mp-enter-done .mp-categories > .mp-category-card:nth-child(7),
    body.mp-enter-done .mp-listings > .mp-listing-card:nth-child(7) { animation-delay: calc(var(--mp-motion-stagger) * 7); }
    body.mp-enter-done .mp-categories > .mp-category-card:nth-child(8),
    body.mp-enter-done .mp-listings > .mp-listing-card:nth-child(8) { animation-delay: calc(var(--mp-motion-stagger) * 8); }

    body.mp-enter-done .mp-form-card,
    body.mp-enter-done .mp-dashboard-panel,
    body.mp-enter-done .mp-stat-card,
    body.mp-enter-done .mp-seller-listing-row,
    body.mp-enter-done .mp-inbox-row,
    body.mp-enter-done .mp-profile-header {
        animation: mp-rise-in 0.5s var(--mp-motion-ease) backwards;
        animation-delay: calc(var(--mp-motion-stagger) * 2);
    }

    .mp-category-card {
        transition: transform 0.28s var(--mp-motion-ease), box-shadow 0.28s ease, border-color 0.2s ease;
    }

    .mp-category-card:hover {
        transform: translateY(-3px);
    }

    .mp-category-card:active {
        transform: translateY(-1px);
    }

    .mp-btn,
    .mp-icon-btn,
    .mp-listing-filters a {
        transition: background 0.2s ease, color 0.2s ease, border-color 0.2s ease,
            transform 0.18s var(--mp-motion-ease), box-shadow 0.2s ease;
    }

    .mp-btn:active:not(:disabled),
    .mp-icon-btn:active {
        transform: scale(0.98);
    }

    .mp-input,
    .mp-input--auth,
    select.mp-input,
    textarea.mp-input {
        transition: border-color 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
    }

    .mp-input:focus,
    .mp-input--auth:focus,
    select.mp-input:focus,
    textarea.mp-input:focus {
        box-shadow: 0 0 0 3px rgba(45, 106, 79, 0.18);
    }

    .mp-listing-card,
    .mp-inbox-row,
    .mp-shop-row {
        transition: transform 0.28s var(--mp-motion-ease), box-shadow 0.28s ease, border-color 0.2s ease;
    }

    @media (prefers-reduced-motion: reduce) {
        ::view-transition-old(root),
        ::view-transition-new(root),
        .mp-page-shell,
        body.mp-enter-done .mp-section,
        body.mp-enter-done .mp-seller-section,
        body.mp-enter-done .mp-hero,
        body.mp-enter-done .mp-page-title,
        body.mp-enter-done .mp-breadcrumb,
        body.mp-enter-done .mp-categories > .mp-category-card,
        body.mp-enter-done .mp-listings > .mp-listing-card,
        body.mp-enter-done .mp-listings > article,
        body.mp-enter-done .mp-form-card,
        body.mp-enter-done .mp-dashboard-panel,
        body.mp-enter-done .mp-stat-card,
        body.mp-enter-done .mp-seller-listing-row,
        body.mp-enter-done .mp-inbox-row,
        body.mp-enter-done .mp-profile-header {
            animation: none !important;
            transition: none !important;
        }

        .mp-category-card:hover,
        .mp-listing-card:hover {
            transform: none;
        }
    }
</style>
<div class="mp-route-progress" id="mp-route-progress" aria-hidden="true"></div>
<script>
    (function () {
        var reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        function runEnter() {
            document.body.classList.remove('mp-is-leaving');
            document.body.classList.add('mp-enter-active');
            window.requestAnimationFrame(function () {
                document.body.classList.add('mp-enter-done');
            });
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', runEnter);
        } else {
            runEnter();
        }

        window.addEventListener('pageshow', function (event) {
            if (event.persisted) {
                runEnter();
            }
        });

        if (reduced) {
            return;
        }

        function shouldHandleLink(anchor) {
            if (!anchor || anchor.tagName !== 'A') {
                return false;
            }
            if (anchor.target === '_blank' || anchor.hasAttribute('download')) {
                return false;
            }
            if (anchor.dataset.mpNoTransition === 'true') {
                return false;
            }
            var href = anchor.getAttribute('href');
            if (!href || href.charAt(0) === '#') {
                return false;
            }
            if (href.indexOf('javascript:') === 0) {
                return false;
            }
            var url = new URL(anchor.href, window.location.origin);
            if (url.origin !== window.location.origin) {
                return false;
            }
            if (url.href === window.location.href) {
                return false;
            }
            return true;
        }

        function navigate(url) {
            if (document.startViewTransition) {
                document.startViewTransition(function () {
                    window.location.href = url;
                });
                return;
            }

            document.body.classList.add('mp-is-leaving');
            window.setTimeout(function () {
                window.location.href = url;
            }, 210);
        }

        document.addEventListener('click', function (event) {
            if (event.defaultPrevented) {
                return;
            }
            if (event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
                return;
            }
            var anchor = event.target.closest('a[href]');
            if (!shouldHandleLink(anchor)) {
                return;
            }
            event.preventDefault();
            navigate(anchor.href);
        });
    })();
</script>