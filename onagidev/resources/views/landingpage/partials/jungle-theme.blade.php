<style>
    /* FOD landing: jungle green brand (after shared theme-styles + Vite) */
    :root,
    html[data-theme='light'] {
        --color-midnight: #081C15;
        --color-midnight-soft: #0B3D2E;
        --color-emerald: #1B4332;
        --color-emerald-light: #2D6A4F;
        --color-royal: #1B4332;
        --color-cyan: #2D6A4F;
        --color-cyan-glow: rgba(27, 67, 50, 0.12);
        --color-cloud: #ffffff;
        --color-white: #ffffff;
        --color-text: #1B4332;
        --color-text-muted: #4a6358;
        --color-border: rgba(27, 67, 50, 0.14);
        --color-border-light: rgba(255, 255, 255, 0.12);
        --color-heading: #081C15;
        --color-surface: #ffffff;
        --color-navbar-bg: #ffffff;
        --color-navbar-text: #1B4332;
        --color-navbar-muted: #4a6358;
        --color-link: #1B4332;
        --color-link-hover: #2D6A4F;
    }

    body.fod-landing {
        font-family: 'Merriweather', Georgia, serif;
        background: var(--color-cloud);
        color: var(--color-text);
    }

    body.fod-landing #main-content {
        background: var(--color-cloud);
    }

    html[data-theme='dark'] body.fod-landing {
        --color-cloud: #0a1210;
        --color-surface: #141f1b;
        --color-card-bg: #141f1b;
        --color-white: #ffffff;
        --color-text: #c8d6ce;
        --color-text-muted: #91a398;
        --color-border: rgba(255, 255, 255, 0.12);
        --color-border-light: rgba(255, 255, 255, 0.1);
        --color-heading: #eef5f0;
        --color-midnight: #081c15;
        --color-midnight-soft: #0b3d2e;
        --color-emerald: #1b4332;
        --color-emerald-light: #8fd4a8;
        --color-link: #8fd4a8;
        --color-link-hover: #c8edd6;
        --color-navbar-bg: #141f1b;
        --color-navbar-text: #eef5f0;
        --color-navbar-muted: #91a398;
    }

    /* Dark cards on light sections use surface, not page white */
    html[data-theme='dark'] body.fod-landing .about-card,
    html[data-theme='dark'] body.fod-landing .pillar-card,
    html[data-theme='dark'] body.fod-landing .track-card,
    html[data-theme='dark'] body.fod-landing .sector-cluster-card,
    html[data-theme='dark'] body.fod-landing .sector-card,
    html[data-theme='dark'] body.fod-landing .welfare-card,
    html[data-theme='dark'] body.fod-landing .county-card,
    html[data-theme='dark'] body.fod-landing .core-card,
    html[data-theme='dark'] body.fod-landing .roadmap-card,
    html[data-theme='dark'] body.fod-landing .info-card,
    html[data-theme='dark'] body.fod-landing .issue-card,
    html[data-theme='dark'] body.fod-landing .strategy-card {
        background: var(--color-card-bg);
        border-color: var(--color-border);
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.35);
        color: var(--color-text);
    }

    html[data-theme='dark'] body.fod-landing .highlight-box {
        background: rgba(45, 106, 79, 0.12);
        border-color: rgba(143, 212, 168, 0.22);
    }

    html[data-theme='dark'] body.fod-landing .section:not(.section-dark) .section-header h2,
    html[data-theme='dark'] body.fod-landing .section-subtitle,
    html[data-theme='dark'] body.fod-landing .about-card h3,
    html[data-theme='dark'] body.fod-landing .about-card strong,
    html[data-theme='dark'] body.fod-landing .pillar-card h4,
    html[data-theme='dark'] body.fod-landing .track-card h3,
    html[data-theme='dark'] body.fod-landing .sector-cluster-card h3,
    html[data-theme='dark'] body.fod-landing .sector-card h3,
    html[data-theme='dark'] body.fod-landing .welfare-card h4,
    html[data-theme='dark'] body.fod-landing .county-card h3,
    html[data-theme='dark'] body.fod-landing .county-card h4,
    html[data-theme='dark'] body.fod-landing .info-card h3,
    html[data-theme='dark'] body.fod-landing .issue-card h4,
    html[data-theme='dark'] body.fod-landing .strategy-card h4,
    html[data-theme='dark'] body.fod-landing .track-card strong,
    html[data-theme='dark'] body.fod-landing .highlight-box strong,
    html[data-theme='dark'] body.fod-landing .content-block strong,
    html[data-theme='dark'] body.fod-landing .section:not(.section-dark) .section-header strong {
        color: var(--color-heading);
    }

    html[data-theme='dark'] body.fod-landing .about-card p,
    html[data-theme='dark'] body.fod-landing .pillar-card p,
    html[data-theme='dark'] body.fod-landing .track-card p,
    html[data-theme='dark'] body.fod-landing .track-list li,
    html[data-theme='dark'] body.fod-landing .section:not(.section-dark) .section-header p,
    html[data-theme='dark'] body.fod-landing .disclaimer,
    html[data-theme='dark'] body.fod-landing .disclaimer p,
    html[data-theme='dark'] body.fod-landing .info-card p,
    html[data-theme='dark'] body.fod-landing .issue-card p,
    html[data-theme='dark'] body.fod-landing .strategy-card p,
    html[data-theme='dark'] body.fod-landing .sector-card p,
    html[data-theme='dark'] body.fod-landing .highlight-box p,
    html[data-theme='dark'] body.fod-landing .content-block p {
        color: var(--color-text-muted);
    }

    html[data-theme='dark'] body.fod-landing .section:not(.section-dark) .section-label {
        color: var(--color-emerald-light);
        border-color: var(--color-border);
        background: rgba(45, 106, 79, 0.15);
    }

    html[data-theme='dark'] body.fod-landing .section-alt,
    html[data-theme='dark'] body.fod-landing .disclaimer {
        background: var(--color-cloud);
        border-color: var(--color-border);
    }

    html[data-theme='dark'] body.fod-landing .hero,
    html[data-theme='dark'] body.fod-landing .page-hero,
    html[data-theme='dark'] body.fod-landing .section-dark {
        background: var(--color-midnight);
        color: #ffffff;
    }

    html[data-theme='dark'] body.fod-landing .section-dark .section-header h2,
    html[data-theme='dark'] body.fod-landing .section-header-dark h2,
    html[data-theme='light'] body.fod-landing .section-dark .section-header h2,
    html[data-theme='light'] body.fod-landing .section-header-dark h2,
    html[data-theme='dark'] body.fod-landing .page-hero h1,
    html[data-theme='light'] body.fod-landing .page-hero h1 {
        color: #ffffff;
    }

    html[data-theme='dark'] body.fod-landing .section-dark .section-header p,
    html[data-theme='dark'] body.fod-landing .section-header-dark p,
    html[data-theme='light'] body.fod-landing .section-dark .section-header p,
    html[data-theme='light'] body.fod-landing .section-header-dark p,
    html[data-theme='dark'] body.fod-landing .page-hero-intro p,
    html[data-theme='light'] body.fod-landing .page-hero-intro p {
        color: rgba(255, 255, 255, 0.7);
    }

    html[data-theme='dark'] body.fod-landing .section-dark .section-label,
    html[data-theme='dark'] body.fod-landing .section-dark .section-label-cyan,
    html[data-theme='dark'] body.fod-landing .section-header-dark .section-label,
    html[data-theme='dark'] body.fod-landing .section-header-dark .section-label-light,
    html[data-theme='light'] body.fod-landing .section-dark .section-label,
    html[data-theme='light'] body.fod-landing .section-dark .section-label-cyan,
    html[data-theme='light'] body.fod-landing .section-header-dark .section-label,
    html[data-theme='light'] body.fod-landing .section-header-dark .section-label-light {
        color: #b8e6c8;
        background: rgba(255, 255, 255, 0.08);
        border-color: rgba(255, 255, 255, 0.16);
    }

    body.fod-landing .section:not(.section-dark) .section-header h2,
    body.fod-landing .section:not(.section-dark) .section-subtitle {
        color: var(--color-midnight);
    }

    html[data-theme='dark'] body.fod-landing .section:not(.section-dark) .section-header h2,
    html[data-theme='dark'] body.fod-landing .section:not(.section-dark) .section-subtitle {
        color: var(--color-heading);
    }

    html[data-theme='dark'] body.fod-landing .hero-slide-bg img {
        opacity: 1;
    }

    html[data-theme='dark'] body.fod-landing .hero-heading {
        color: #ffffff;
    }

    html[data-theme='dark'] body.fod-landing .hero-sub {
        color: rgba(255, 255, 255, 0.78);
    }

    html[data-theme='dark'] body.fod-landing .hero-eyebrow {
        color: #b8e6c8;
        background: rgba(45, 106, 79, 0.35);
        border-color: rgba(255, 255, 255, 0.15);
    }

    html[data-theme='light'] body.fod-landing .hero-eyebrow {
        color: #b8e6c8;
    }

    body.fod-landing .section-dark .plain-icon,
    body.fod-landing .section-dark .partner-card .icon-circle {
        color: rgba(255, 255, 255, 0.88);
    }

    html[data-theme='dark'] body.fod-landing .cta-section {
        background: var(--color-emerald);
    }

    html[data-theme='dark'] body.fod-landing .cta-section h2,
    html[data-theme='dark'] body.fod-landing .cta-section p {
        color: #ffffff;
    }

    html[data-theme='dark'] body.fod-landing .btn-white {
        background: #ffffff;
        color: var(--color-midnight);
    }

    html[data-theme='dark'] body.fod-landing .vision-banner {
        background: var(--color-midnight-soft);
        border-color: var(--color-border);
    }

    html[data-theme='dark'] body.fod-landing .hero-stat-value,
    html[data-theme='dark'] body.fod-landing .hero-stat-value span {
        color: #ffffff !important;
    }

    html[data-theme='dark'] body.fod-landing .navbar.scrolled {
        background: rgba(20, 31, 27, 0.94) !important;
        border-bottom-color: var(--color-border);
    }

    html[data-theme='dark'] body.fod-landing .navbar.scrolled .navbar-brand,
    html[data-theme='dark'] body.fod-landing .navbar.scrolled .navbar-links a {
        color: var(--color-navbar-muted);
    }

    html[data-theme='dark'] body.fod-landing .navbar.scrolled .navbar-links a:hover,
    html[data-theme='dark'] body.fod-landing .navbar.scrolled .navbar-brand:hover {
        color: var(--color-navbar-text);
    }

    html[data-theme='dark'] body.fod-landing .navbar.scrolled .navbar-toggle {
        background: var(--color-surface);
    }

    html[data-theme='dark'] body.fod-landing .navbar.scrolled .navbar-toggle-bar {
        background: var(--color-heading);
    }

    html[data-theme='dark'] body.fod-landing .navbar:not(.scrolled) .navbar-sign-in-link,
    html[data-theme='dark'] body.fod-landing .navbar:not(.scrolled) .navbar-marketplace-link {
        color: rgba(255, 255, 255, 0.92);
    }

    html[data-theme='dark'] body.fod-landing .navbar.scrolled .navbar-sign-in-link,
    html[data-theme='dark'] body.fod-landing .navbar.scrolled .navbar-marketplace-link {
        color: var(--color-navbar-text);
    }

    html[data-theme='light'] body.fod-landing .navbar.scrolled .navbar-sign-in-link,
    html[data-theme='light'] body.fod-landing .navbar.scrolled .navbar-marketplace-link {
        color: var(--color-midnight);
    }

    html[data-theme='dark'] body.fod-landing .navbar-cta {
        background: #ffffff !important;
        color: var(--color-midnight) !important;
    }

    html[data-theme='dark'] body.fod-landing .mobile-menu-panel {
        background: var(--color-surface);
        color: var(--color-text);
        box-shadow: -8px 0 30px rgba(0, 0, 0, 0.45);
    }

    html[data-theme='dark'] body.fod-landing .mobile-menu-title,
    html[data-theme='dark'] body.fod-landing .mobile-menu-close {
        color: var(--color-heading);
        background: var(--color-cloud);
    }

    html[data-theme='dark'] body.fod-landing .mobile-menu-header {
        border-bottom-color: var(--color-border);
    }

    html[data-theme='dark'] body.fod-landing .mobile-menu-links a {
        color: var(--color-text);
    }

    html[data-theme='dark'] body.fod-landing .mobile-menu-links a:hover,
    html[data-theme='dark'] body.fod-landing .mobile-menu-links a:focus {
        background: rgba(45, 106, 79, 0.12);
        color: var(--color-heading);
    }

    html[data-theme='dark'] body.fod-landing .footer {
        background: var(--color-midnight) !important;
        color: rgba(255, 255, 255, 0.65);
        border-top-color: rgba(255, 255, 255, 0.06) !important;
    }

    html[data-theme='dark'] body.fod-landing .footer-brand {
        color: #ffffff;
    }

    html[data-theme='dark'] body.fod-landing .footer p {
        color: rgba(255, 255, 255, 0.4);
    }

    html[data-theme='dark'] body.fod-landing #main-content a:not(.btn):not(.btn-white):not(.btn-primary):not(.navbar-brand):not(.navbar-links a):not(.navbar-cta):not(.navbar-marketplace-link) {
        color: var(--color-link);
    }

    html[data-theme='dark'] body.fod-landing #main-content a:not(.btn):not(.btn-white):not(.btn-primary):not(.navbar-brand):not(.navbar-links a):hover {
        color: var(--color-link-hover);
    }

    html[data-theme='dark'] body.fod-landing .theme-toggle-btn {
        color: rgba(255, 255, 255, 0.9);
        border-color: rgba(255, 255, 255, 0.25);
        background: rgba(255, 255, 255, 0.08);
    }

    html[data-theme='dark'] body.fod-landing .navbar.scrolled .theme-toggle-btn {
        color: var(--color-navbar-text);
        border-color: var(--color-border);
        background: transparent;
    }

    html[data-theme='light'] body.fod-landing .theme-toggle-btn {
        color: rgba(255, 255, 255, 0.92);
        border-color: rgba(255, 255, 255, 0.35);
    }

    html[data-theme='light'] body.fod-landing .navbar.scrolled .theme-toggle-btn {
        color: var(--color-midnight);
        border-color: var(--color-border);
    }

    html[data-theme='dark'] body.fod-landing .plain-icon,
    html[data-theme='dark'] body.fod-landing .icon-circle,
    html[data-theme='dark'] body.fod-landing .track-list li i {
        color: var(--color-text-muted);
    }
</style>