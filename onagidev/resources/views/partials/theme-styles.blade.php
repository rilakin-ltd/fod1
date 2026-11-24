<style>
    :root,
    html[data-theme='light'] {
        color-scheme: light;
        --mp-input-bg: #eef2f0;
        --color-surface: #ffffff;
        --color-heading: #081c15;
        --color-navbar-bg: #ffffff;
        --color-navbar-text: #1b4332;
        --color-navbar-muted: #4a6358;
    }

    html[data-theme='dark'] {
        color-scheme: dark;

        /* Page canvas (light sections only) */
        --color-cloud: #0a1210;
        --color-surface: #141f1b;
        --color-text: #c8d6ce;
        --color-text-muted: #91a398;
        --color-border: rgba(255, 255, 255, 0.12);
        --color-border-light: rgba(255, 255, 255, 0.08);
        --color-heading: #eef5f0;

        /* Brand colours stay the same in dark mode (footers, heroes, overlays) */
        --color-midnight: #081c15;
        --color-midnight-soft: #0b3d2e;
        --color-emerald: #1b4332;
        --color-emerald-light: #2d6a4f;
        --color-royal: #1b4332;
        --color-cyan: #2d6a4f;
        --color-white: #ffffff;

        --mp-bg: #0a1210;
        --mp-white: #141f1b;
        --mp-input-bg: #1c2924;
        --mp-midnight: #081c15;
        --mp-slate: #c8d6ce;
        --mp-muted: #91a398;
        --mp-emerald: #1b4332;
        --mp-emerald-dark: #081c15;
        --mp-cyan: #2d6a4f;
        --mp-border: rgba(255, 255, 255, 0.12);
        --mp-shadow: 0 1px 3px rgba(0, 0, 0, 0.35);
        --mp-shadow-md: 0 10px 28px rgba(0, 0, 0, 0.45);

        --color-navbar-bg: #141f1b;
        --color-navbar-text: #eef5f0;
        --color-navbar-muted: #91a398;
        --shadow-sm: 0 1px 2px rgba(0, 0, 0, 0.35);
        --shadow-md: 0 8px 30px rgba(0, 0, 0, 0.4);
        --shadow-lg: 0 20px 60px rgba(0, 0, 0, 0.45);
    }

    .theme-toggle-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 2.35rem;
        height: 2.35rem;
        padding: 0;
        border-radius: 8px;
        border: 1px solid var(--mp-border, var(--color-border, rgba(27, 67, 50, 0.14)));
        background: var(--mp-white, var(--color-surface, #fff));
        color: var(--color-heading, var(--color-midnight, #081c15));
        cursor: pointer;
        flex-shrink: 0;
        transition: background 0.2s, border-color 0.2s, color 0.2s;
    }
    .theme-toggle-btn:hover {
        border-color: var(--mp-emerald, var(--color-emerald, #1b4332));
        color: var(--color-emerald-light, #2d6a4f);
    }
    .theme-toggle-btn:focus-visible {
        outline: 2px solid var(--color-emerald-light, #2d6a4f);
        outline-offset: 2px;
    }
    .theme-toggle-btn svg {
        width: 1.05rem;
        height: 1.05rem;
    }
    .theme-toggle-btn .theme-icon-sun { display: none; }
    html[data-theme='dark'] .theme-toggle-btn .theme-icon-moon { display: none; }
    html[data-theme='dark'] .theme-toggle-btn .theme-icon-sun { display: block; }

    /* ── Keep intentional dark brand surfaces unchanged ── */
    html[data-theme='dark'] .footer,
    html[data-theme='dark'] .mp-footer {
        background: #081c15 !important;
        color: rgba(255, 255, 255, 0.65);
        border-top-color: rgba(255, 255, 255, 0.06);
    }
    html[data-theme='dark'] .footer-brand {
        color: #ffffff;
    }
    html[data-theme='dark'] .footer p {
        color: rgba(255, 255, 255, 0.4);
    }
    html[data-theme='dark'] .footer-legal {
        color: rgba(255, 255, 255, 0.3) !important;
    }
    html[data-theme='dark'] .mp-footer a {
        color: rgba(255, 255, 255, 0.85);
    }
    html[data-theme='dark'] .mp-footer h4 {
        color: #ffffff;
    }
    html[data-theme='dark'] .mp-footer-copy {
        border-top-color: rgba(255, 255, 255, 0.08);
    }

    html[data-theme='dark'] .hero,
    html[data-theme='dark'] .page-hero,
    html[data-theme='dark'] .section-dark,
    html[data-theme='dark'] .cta-section,
    html[data-theme='dark'] .mp-hero {
        background: #081c15;
        color: #ffffff;
    }

    html[data-theme='dark'] .mp-auth-overlay-track,
    html[data-theme='dark'] .mp-auth-card-side,
    html[data-theme='dark'] .mp-auth-overlay-wrap {
        background: #1b4332;
    }

    html[data-theme='dark'] .navbar.scrolled {
        background: var(--color-navbar-bg) !important;
        border-bottom-color: var(--color-border);
        box-shadow: var(--shadow-sm);
    }
    html[data-theme='dark'] .navbar.scrolled .navbar-brand,
    html[data-theme='dark'] .navbar.scrolled .navbar-links a {
        color: var(--color-navbar-muted);
    }
    html[data-theme='dark'] .navbar.scrolled .navbar-links a:hover {
        color: var(--color-navbar-text);
    }
    html[data-theme='dark'] .mobile-menu-panel {
        background: var(--color-surface);
        color: var(--color-text);
    }
    html[data-theme='dark'] .mobile-menu-links a {
        color: var(--color-text);
    }
    html[data-theme='dark'] .mobile-menu-links a:hover {
        background: var(--mp-input-bg, #1c2924);
        color: var(--color-white);
    }

    /* Light/content areas on dark canvas */
    html[data-theme='dark'] .pillar-card,
    html[data-theme='dark'] .sector-cluster-card,
    html[data-theme='dark'] .welfare-card,
    html[data-theme='dark'] .about-card,
    html[data-theme='dark'] .track-card,
    html[data-theme='dark'] .county-card,
    html[data-theme='dark'] .highlight-box,
    html[data-theme='dark'] .core-card,
    html[data-theme='dark'] .roadmap-card {
        background: var(--color-surface);
        border-color: var(--color-border);
    }
    html[data-theme='dark'] .pillar-card h3,
    html[data-theme='dark'] .sector-cluster-card h3,
    html[data-theme='dark'] .welfare-card h4,
    html[data-theme='dark'] .about-card h3,
    html[data-theme='dark'] .track-card h3,
    html[data-theme='dark'] .county-card h3,
    html[data-theme='dark'] .section-header h2,
    html[data-theme='dark'] .mp-page-title,
    html[data-theme='dark'] .mp-brand {
        color: var(--color-heading);
    }
    html[data-theme='dark'] .mp-brand span {
        color: var(--color-text-muted);
    }
    html[data-theme='dark'] .pillar-card p,
    html[data-theme='dark'] .sector-cluster-card p,
    html[data-theme='dark'] .welfare-card p,
    html[data-theme='dark'] .about-card p,
    html[data-theme='dark'] .highlight-box p {
        color: var(--color-text-muted);
    }
    html[data-theme='dark'] .section:not(.section-dark) .section-header h2 {
        color: var(--color-heading);
    }
    html[data-theme='dark'] .section-dark .section-header h2,
    html[data-theme='dark'] .section-dark .section-header-dark h2,
    html[data-theme='dark'] .section-header-dark h2 {
        color: #ffffff;
    }
    html[data-theme='dark'] .section-dark .section-header p,
    html[data-theme='dark'] .section-dark .section-header-dark p {
        color: rgba(255, 255, 255, 0.65);
    }
    html[data-theme='dark'] .cta-section h2,
    html[data-theme='dark'] .cta-section p {
        color: #ffffff;
    }

    html[data-theme='dark'] .mp-hero-search .mp-input {
        background: #ffffff;
        color: #1b4332;
    }
    html[data-theme='dark'] .mp-category-card,
    html[data-theme='dark'] .mp-listing-card,
    html[data-theme='dark'] .mp-inbox-row,
    html[data-theme='dark'] .mp-form-card,
    html[data-theme='dark'] .mp-auth-card {
        background: var(--mp-white);
        color: var(--mp-slate);
        box-shadow: var(--mp-shadow-md);
    }
    html[data-theme='dark'] .mp-auth-form-title {
        color: var(--color-emerald-light);
    }
    html[data-theme='dark'] .mp-input-icon-wrap {
        background: var(--mp-input-bg);
    }
    html[data-theme='dark'] .mp-btn-outline {
        background: var(--mp-white);
        color: var(--color-heading);
    }
    html[data-theme='dark'] .mp-btn-primary {
        color: #ffffff;
    }
    html[data-theme='dark'] .mp-mobile-nav {
        background: var(--mp-white);
        border-top-color: var(--mp-border);
    }
    html[data-theme='dark'] .mp-safety {
        background: var(--mp-input-bg);
        border-color: var(--mp-border);
        color: var(--mp-slate);
    }
    html[data-theme='dark'] .mp-badge {
        background: var(--mp-input-bg);
        color: var(--mp-muted);
    }
</style>