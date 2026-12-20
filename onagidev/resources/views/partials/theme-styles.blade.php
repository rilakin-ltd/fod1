<style>
    :root,
    html[data-theme='light'] {
        color-scheme: light;
        --mp-input-bg: #eaf0f8;
        --color-surface: #ffffff;
        --color-heading: #102a43;
        --color-navbar-bg: #ffffff;
        --color-navbar-text: #102a43;
        --color-navbar-muted: #486581;

        --mp-auth-hero-bg: #102a43;
        --mp-auth-hero-text: #ffffff;
        --mp-auth-hero-muted: rgba(248, 250, 253, 0.58);
        --mp-auth-sheet-bg: #ffffff;
        --mp-auth-sheet-text: #102a43;
        --mp-auth-sheet-muted: #486581;
        --mp-auth-label: #102a43;
        --mp-auth-field-border: rgba(16, 42, 67, 0.18);
        --mp-auth-icon: #e85d04;
        --mp-auth-btn-bg: #e85d04;
        --mp-auth-btn-text: #ffffff;
        --mp-auth-btn-hover-bg: #c2410c;
        --mp-auth-accent-link: #c2410c;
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

        --mp-bg: #0a1628;
        --mp-white: #142033;
        --mp-surface-alt: #1a2d47;
        --mp-input-bg: #1a2d47;
        --mp-midnight: #102a43;
        --mp-text-strong: var(--color-heading);
        --mp-accent: #ff8c2e;
        --mp-accent-soft: rgba(255, 140, 46, 0.14);
        --mp-accent-glow: rgba(255, 140, 46, 0.28);
        --mp-success: #6bbf8a;
        --mp-slate: #dce6f0;
        --mp-muted: #8ba3b8;
        --mp-emerald: #ff8c2e;
        --mp-emerald-dark: #e85d04;
        --mp-cyan: #60a5fa;
        --mp-cta-band-bg: #102a43;
        --mp-hero-bg: linear-gradient(160deg, #0a1628 0%, #142033 100%);
        --mp-border: rgba(255, 255, 255, 0.12);
        --mp-shadow: 0 1px 3px rgba(0, 0, 0, 0.35);
        --mp-shadow-md: 0 10px 28px rgba(0, 0, 0, 0.45);

        --color-navbar-bg: #141f1b;
        --color-navbar-text: #eef5f0;
        --color-navbar-muted: #91a398;
        --shadow-sm: 0 1px 2px rgba(0, 0, 0, 0.35);
        --shadow-md: 0 8px 30px rgba(0, 0, 0, 0.4);
        --shadow-lg: 0 20px 60px rgba(0, 0, 0, 0.45);

        --color-link: #ff8c2e;
        --color-link-hover: #ffb366;
        --mp-link: #ff8c2e;

        --mp-auth-hero-bg: #102a43;
        --mp-auth-hero-text: #ffffff;
        --mp-auth-hero-muted: rgba(255, 255, 255, 0.55);
        --mp-auth-sheet-bg: #141f1b;
        --mp-auth-sheet-text: #eef5f0;
        --mp-auth-sheet-muted: #91a398;
        --mp-auth-label: #c8edd6;
        --mp-auth-field-border: rgba(255, 255, 255, 0.22);
        --mp-auth-icon: #ff8c2e;
        --mp-auth-btn-bg: #e85d04;
        --mp-auth-btn-text: #ffffff;
        --mp-auth-btn-hover-bg: #c2410c;
        --mp-auth-accent-link: #ff8c2e;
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

    /* LunaMart: light bluish header bar on dark mode (trust palette) */
    html[data-theme='dark'] body.mp-body .mp-header {
        --mp-header-bg: #f8fafd;
        --mp-header-border: #dce6f0;
        --mp-text-strong: #102a43;
        --mp-midnight: #102a43;
        --mp-slate: #102a43;
        --mp-muted: #486581;
        --mp-bg: #eaf0f8;
        --mp-surface-alt: #eaf0f8;
        --mp-input-bg: #eaf0f8;
        --mp-white: #ffffff;
        --mp-border: #dce6f0;
        background: var(--mp-header-bg);
        border-bottom-color: var(--mp-header-border);
        color: var(--mp-text-strong);
    }
    html[data-theme='dark'] body.mp-body .mp-header .mp-header-nav-link {
        color: var(--mp-text-strong);
    }
    html[data-theme='dark'] body.mp-body .mp-header .mp-header-nav-link:hover {
        background: var(--mp-bg);
        color: var(--mp-midnight);
    }
    html[data-theme='dark'] body.mp-body .mp-header .mp-input {
        background: var(--mp-input-bg);
        color: var(--mp-text-strong);
        border-color: var(--mp-header-border);
    }
    html[data-theme='dark'] body.mp-body .mp-header .mp-input:focus {
        background: var(--mp-white);
    }
    html[data-theme='dark'] body.mp-body .mp-header .theme-toggle-btn {
        background: var(--mp-white);
        border-color: var(--mp-header-border);
        color: var(--mp-text-strong);
    }
    html[data-theme='dark'] body.mp-body .mp-header .theme-toggle-btn:hover {
        border-color: var(--mp-emerald-dark);
        color: var(--mp-emerald-dark);
    }

    /* ── Keep intentional dark brand surfaces unchanged ── */
    html[data-theme='dark'] .mp-footer {
        background: var(--mp-white) !important;
        color: var(--mp-muted);
        border-top-color: var(--mp-border);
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
        color: var(--mp-slate);
    }
    html[data-theme='dark'] .mp-footer h4 {
        color: var(--color-heading);
    }
    html[data-theme='dark'] .mp-footer-copy {
        border-top-color: var(--mp-border);
        color: var(--mp-muted);
    }

    html[data-theme='dark'] body:not(.fod-landing) .hero,
    html[data-theme='dark'] body:not(.fod-landing) .page-hero,
    html[data-theme='dark'] body:not(.fod-landing) .section-dark,
    html[data-theme='dark'] body:not(.fod-landing) .cta-section {
        background: #2d2a24;
        color: #ffffff;
    }
    html[data-theme='dark'] .mp-hero {
        background: var(--mp-hero-bg);
        color: var(--mp-slate);
    }
    html[data-theme='dark'] .mp-hero .mp-tagline {
        color: var(--mp-muted);
    }

    html[data-theme='dark'] .mp-auth-overlay-track,
    html[data-theme='dark'] .mp-auth-card-side,
    html[data-theme='dark'] .mp-auth-overlay-wrap {
        background: #3a352e;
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

    html[data-theme='dark'] .mp-hero-search-form .mp-input {
        background: #ffffff;
        color: #1b4332;
    }
    html[data-theme='dark'] .mp-category-card,
    html[data-theme='dark'] .mp-listing-card,
    html[data-theme='dark'] .mp-inbox-row,
    html[data-theme='dark'] .mp-form-card,
    html[data-theme='dark'] .mp-auth-card,
    html[data-theme='dark'] .mp-seller-nav,
    html[data-theme='dark'] .mp-stat-card,
    html[data-theme='dark'] .mp-dashboard-panel,
    html[data-theme='dark'] .mp-seller-listing-row,
    html[data-theme='dark'] .mp-empty {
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

    /* ── Readable text on dark page canvas (avoid dark-on-dark) ── */
    html[data-theme='dark'] body,
    html[data-theme='dark'] #main-content,
    html[data-theme='dark'] body.mp-body,
    html[data-theme='dark'] .mp-main {
        color: var(--color-text);
    }

    html[data-theme='dark'] body.mp-body a:not(.mp-btn):not(.mp-footer a):not(.mp-footer-grid a) {
        color: var(--mp-link);
    }
    html[data-theme='dark'] body.mp-body a:not(.mp-btn):not(.mp-footer a):hover {
        color: var(--color-link-hover);
    }

    html[data-theme='dark'] body:not(.fod-landing) #main-content a:not(.btn):not(.btn-white):not(.navbar-brand):not(.navbar-links a):not(.mp-btn) {
        color: var(--color-link);
    }
    html[data-theme='dark'] body:not(.fod-landing) #main-content a:not(.btn):not(.btn-white):not(.navbar-brand):not(.navbar-links a):hover {
        color: var(--color-link-hover);
    }

    html[data-theme='dark'] .navbar.scrolled .navbar-brand {
        color: var(--color-navbar-text) !important;
    }
    html[data-theme='dark'] .navbar.scrolled .navbar-links a:hover {
        color: var(--color-navbar-text) !important;
    }
    html[data-theme='dark'] .navbar-cta {
        color: var(--color-emerald-light) !important;
    }
    html[data-theme='dark'] .navbar.scrolled .navbar-cta {
        color: var(--color-heading) !important;
    }

    html[data-theme='dark'] body:not(.fod-landing) #main-content .section:not(.section-dark) :is(h1, h2, h3, h4, h5, h6),
    html[data-theme='dark'] body:not(.fod-landing) #main-content :is(.pillar-card, .sector-card, .sector-cluster-card, .about-card, .track-card, .county-card, .welfare-card, .info-card, .issue-card, .core-card, .roadmap-card, .highlight-box) :is(h1, h2, h3, h4, h5, h6),
    html[data-theme='dark'] body:not(.fod-landing) #main-content :is(.about-card, .highlight-box, .info-card, .issue-card) strong,
    html[data-theme='dark'] body:not(.fod-landing) #main-content .stat-value,
    html[data-theme='dark'] body:not(.fod-landing) #main-content .hero-stat-value {
        color: var(--color-heading);
    }

    html[data-theme='dark'] body:not(.fod-landing) #main-content .section:not(.section-dark) p,
    html[data-theme='dark'] body:not(.fod-landing) #main-content .section:not(.section-dark) li,
    html[data-theme='dark'] body:not(.fod-landing) #main-content :is(.pillar-card, .sector-card, .about-card, .track-card, .welfare-card, .info-card, .issue-card, .disclaimer) p,
    html[data-theme='dark'] body:not(.fod-landing) #main-content :is(.pillar-card, .sector-card, .about-card, .track-card, .welfare-card, .info-card, .issue-card) li {
        color: var(--color-text-muted);
    }

    html[data-theme='dark'] body:not(.fod-landing) .section-label {
        color: var(--color-link);
    }

    html[data-theme='dark'] .mp-section-head h2,
    html[data-theme='dark'] .mp-cta h3,
    html[data-theme='dark'] .mp-listing-card-body h3,
    html[data-theme='dark'] .mp-field label,
    html[data-theme='dark'] .mp-auth-form-title,
    html[data-theme='dark'] .mp-auth-form-hint,
    html[data-theme='dark'] .mp-breadcrumb,
    html[data-theme='dark'] .mp-prose h2,
    html[data-theme='dark'] .mp-prose h3 {
        color: var(--color-text-muted);
    }
    html[data-theme='dark'] .mp-auth-form-title,
    html[data-theme='dark'] .mp-section-head h2,
    html[data-theme='dark'] .mp-cta h3,
    html[data-theme='dark'] .mp-listing-card-body h3,
    html[data-theme='dark'] .mp-field label,
    html[data-theme='dark'] .mp-page-title,
    html[data-theme='dark'] .mp-dashboard-panel-head h2,
    html[data-theme='dark'] .mp-dashboard-tips h2,
    html[data-theme='dark'] .mp-seller-nav-name,
    html[data-theme='dark'] .mp-stat-value,
    html[data-theme='dark'] .mp-price,
    html[data-theme='dark'] .mp-dashboard-list strong,
    html[data-theme='dark'] .mp-seller-listing-row strong,
    html[data-theme='dark'] .mp-form-card strong {
        color: var(--color-heading);
    }
    html[data-theme='dark'] .mp-auth-form-title {
        color: var(--color-link);
    }

    html[data-theme='dark'] .mp-listing-card-price,
    html[data-theme='dark'] .mp-mobile-nav a.is-active,
    html[data-theme='dark'] .mp-auth-link-btn {
        color: var(--color-link);
    }
    html[data-theme='dark'] .mp-auth-link-btn:hover {
        color: var(--color-link-hover);
    }

    html[data-theme='dark'] .mp-input,
    html[data-theme='dark'] .mp-input--auth,
    html[data-theme='dark'] .mp-check,
    html[data-theme='dark'] .mp-auth-switch,
    html[data-theme='dark'] .mp-listing-card-body,
    html[data-theme='dark'] .mp-inbox-row {
        color: var(--mp-slate);
    }

    /* Inbox thread: keep light "sent" bubbles readable (dark text on mint card) */
    html[data-theme='dark'] .mp-thread-bubble.is-theirs {
        color: var(--mp-slate);
    }
    html[data-theme='dark'] .mp-thread-bubble.is-mine:not(.is-listing-context) {
        background: #ecfdf5;
        border-color: #a7f3d0;
        color: #081c15;
    }
    html[data-theme='dark'] .mp-thread-bubble.is-mine:not(.is-listing-context) .mp-thread-meta {
        color: #1b4332;
    }
    html[data-theme='dark'] .mp-thread-bubble.is-listing-context .mp-thread-intro-note,
    html[data-theme='dark'] .mp-thread-bubble.is-listing-context .mp-thread-meta {
        color: var(--mp-muted);
    }
    html[data-theme='dark'] .mp-thread-bubble.is-listing-context .mp-thread-listing-preview {
        background: var(--mp-white);
        border-color: var(--mp-border);
        color: var(--mp-slate);
    }
    html[data-theme='dark'] .mp-thread-bubble.is-listing-context .mp-thread-listing-preview-title {
        color: var(--color-heading);
    }
    html[data-theme='dark'] .mp-thread-bubble.is-listing-context .mp-thread-listing-preview-price {
        color: var(--color-link);
    }
    html[data-theme='dark'] .mp-thread-bubble.is-listing-context .mp-thread-listing-preview-eyebrow,
    html[data-theme='dark'] .mp-thread-bubble.is-listing-context .mp-thread-listing-preview-meta,
    html[data-theme='dark'] .mp-thread-bubble.is-listing-context .mp-thread-listing-preview-link {
        color: var(--mp-muted);
    }

    html[data-theme='dark'] .mp-category-card:hover i {
        color: var(--color-link);
    }

    html[data-theme='dark'] .hero :is(h1, h2, h3, p),
    html[data-theme='dark'] .page-hero :is(h1, h2, h3, p),
    html[data-theme='dark'] .hero-stat-label,
    html[data-theme='dark'] .hero-slide-label {
        color: rgba(255, 255, 255, 0.88);
    }
    html[data-theme='dark'] .hero-stat-value {
        color: #ffffff !important;
    }

    html[data-theme='dark'] .mp-auth-side-title,
    html[data-theme='dark'] .mp-auth-side-text,
    html[data-theme='dark'] .mp-auth-side-brand {
        color: #ffffff;
    }
    html[data-theme='dark'] .mp-auth-side-text {
        color: rgba(255, 255, 255, 0.72);
    }
    html[data-theme='dark'] .mp-auth-side-brand {
        color: rgba(255, 255, 255, 0.55);
    }

    /* Auth (login / register): fixed contrast on hero + sheet in both themes */
    .mp-body--auth .mp-auth-mobile-brand {
        color: var(--mp-auth-hero-muted);
    }
    .mp-body--auth .mp-auth-mobile-headline {
        color: var(--mp-auth-hero-text);
    }
    @media (max-width: 767px) {
        .mp-body--auth .mp-auth-page {
            background: var(--mp-auth-hero-bg);
        }
        .mp-body--auth .mp-auth-card {
            background: var(--mp-auth-sheet-bg);
            color: var(--mp-auth-sheet-text);
        }
        .mp-body--auth .mp-auth-field-label {
            color: var(--mp-auth-label);
        }
        .mp-body--auth .mp-field--auth .mp-input--auth,
        .mp-body--auth .mp-phone-composite--auth .mp-phone-country-trigger,
        .mp-body--auth .mp-phone-composite--auth .mp-phone-national-input {
            color: var(--mp-auth-sheet-text);
        }
        .mp-body--auth .mp-input--auth::placeholder,
        .mp-body--auth .mp-phone-national-input::placeholder {
            color: var(--mp-auth-sheet-muted);
        }
        .mp-body--auth .mp-field--auth .mp-input-icon,
        .mp-body--auth .mp-phone-input-icon {
            color: var(--mp-auth-icon);
        }
        .mp-body--auth .mp-field--auth .mp-input-icon-wrap,
        .mp-body--auth .mp-phone-composite--auth {
            border-bottom-color: var(--mp-auth-field-border);
        }
        .mp-body--auth .mp-field--auth .mp-input-icon-wrap:focus-within,
        .mp-body--auth .mp-phone-composite--auth:focus-within {
            border-bottom-color: var(--mp-auth-icon);
        }
        .mp-body--auth .mp-check--auth {
            color: var(--mp-auth-sheet-text);
        }
        .mp-body--auth .mp-legal-consents a {
            color: var(--mp-auth-accent-link);
        }
        .mp-body--auth .mp-auth-oauth-divider,
        .mp-body--auth .mp-auth-switch--mobile {
            color: var(--mp-auth-sheet-muted);
        }
        .mp-body--auth .mp-auth-switch--mobile .mp-auth-link-btn {
            color: var(--mp-auth-accent-link);
        }
        .mp-body--auth .mp-auth-submit-btn {
            background: var(--mp-auth-btn-bg);
            color: var(--mp-auth-btn-text);
        }
        .mp-body--auth .mp-auth-submit-btn:hover {
            background: var(--mp-auth-btn-hover-bg);
            color: var(--mp-auth-btn-text);
        }
        .mp-body--auth .mp-field-error {
            color: #b91c1c;
        }
        html[data-theme='dark'] .mp-body--auth .mp-field-error {
            color: #fca5a5;
        }
        .mp-body--auth .mp-password-toggle {
            color: var(--mp-auth-icon);
        }
        .mp-body--auth .mp-btn-google {
            background: var(--mp-auth-sheet-bg);
            color: var(--mp-auth-sheet-text);
            border-color: var(--mp-auth-field-border);
        }
        .mp-body--auth .mp-btn-google:hover {
            background: var(--mp-input-bg);
            color: var(--mp-auth-sheet-text);
            border-color: var(--mp-auth-icon);
        }
    }

    @media (min-width: 768px) {
        .mp-body--auth .mp-auth-card {
            color: var(--mp-auth-sheet-text);
        }
        .mp-body--auth .mp-auth-field-label {
            color: var(--mp-auth-label);
        }
        .mp-body--auth .mp-auth-form-hint {
            color: var(--mp-auth-sheet-muted);
        }
        html[data-theme='light'] .mp-body--auth .mp-auth-form-title {
            color: var(--mp-emerald, #1b4332);
        }
        html[data-theme='dark'] .mp-body--auth .mp-auth-form-title {
            color: var(--mp-auth-accent-link);
        }
    }

    html[data-theme='dark'] .mp-listing-card-media {
        background: var(--mp-input-bg);
        color: var(--mp-muted);
    }
    html[data-theme='dark'] .mp-listing-card-price {
        color: var(--color-link);
    }
    html[data-theme='dark'] .mp-listing-card-body h3 {
        color: var(--color-heading);
    }
    html[data-theme='dark'] .mp-offer-badge.is-product {
        background: var(--mp-input-bg);
        color: var(--mp-slate);
    }
    html[data-theme='dark'] .mp-offer-badge.is-service {
        background: rgba(143, 212, 168, 0.12);
        color: var(--color-link);
        border-color: rgba(143, 212, 168, 0.35);
    }
    html[data-theme='dark'] .mp-seller-badge {
        background: rgba(143, 212, 168, 0.12);
        color: var(--color-link);
        border-color: rgba(143, 212, 168, 0.35);
    }
    html[data-theme='dark'] .mp-seller-nav-links a:hover,
    html[data-theme='dark'] .mp-seller-nav-links a.is-active {
        background: rgba(143, 212, 168, 0.12);
        color: var(--color-link);
    }
    html[data-theme='dark'] .mp-listing-filters a.is-active,
    html[data-theme='dark'] .mp-listing-filters a:hover {
        background: rgba(143, 212, 168, 0.12);
        color: var(--color-link);
        border-color: rgba(143, 212, 168, 0.4);
    }
    html[data-theme='dark'] .mp-alert-success {
        color: var(--color-link);
        background: rgba(143, 212, 168, 0.08);
    }
    html[data-theme='dark'] .mp-alert-error {
        background: rgba(185, 28, 28, 0.15);
        border-color: rgba(248, 113, 113, 0.35);
        color: #fecaca;
    }
    html[data-theme='dark'] .mp-field-error {
        color: #fca5a5;
    }
    html[data-theme='dark'] .mp-badge--warn {
        background: rgba(185, 28, 28, 0.2);
        color: #fecaca;
        border-color: rgba(248, 113, 113, 0.35);
    }
    html[data-theme='dark'] .mp-dashboard-tips-list strong {
        color: var(--color-heading);
    }
    html[data-theme='dark'] .mp-breadcrumb {
        color: var(--color-text-muted);
    }
    html[data-theme='dark'] .mp-section-head p,
    html[data-theme='dark'] .mp-seller-header .mp-breadcrumb {
        color: var(--color-text-muted);
    }
    html[data-theme='dark'] .mp-btn-outline {
        color: var(--color-heading);
        border-color: var(--mp-border);
    }
    html[data-theme='dark'] .mp-btn-outline:hover {
        color: var(--color-link-hover);
        border-color: rgba(143, 212, 168, 0.45);
    }
    html[data-theme='dark'] .mp-icon-btn {
        background: var(--mp-white);
        color: var(--color-heading);
        border-color: var(--mp-border);
    }
    html[data-theme='dark'] .mp-icon-btn:hover {
        background: rgba(143, 212, 168, 0.12);
        color: var(--color-link);
        border-color: rgba(143, 212, 168, 0.4);
    }
    html[data-theme='dark'] .mp-listing-image-gallery {
        background: var(--mp-input-bg);
    }
    html[data-theme='dark'] .mp-listing-image-tile img {
        background: var(--mp-white);
    }
    html[data-theme='dark'] .mp-profile-avatar {
        border-color: var(--mp-white);
    }
    html[data-theme='dark'] .mp-profile-avatar--initials,
    html[data-theme='dark'] .mp-shop-row-avatar {
        background: #2d6a4f;
    }
    html[data-theme='dark'] .mp-profile-cover--default {
        background: linear-gradient(135deg, #081c15 0%, #1b4332 55%, #2d6a4f 100%);
    }
    html[data-theme='dark'] .mp-brand {
        color: var(--color-heading);
    }
    html[data-theme='dark'] .mp-brand strong {
        color: var(--color-heading);
    }

    /* Landing: default text token used as body color on light sections */
    html[data-theme='dark'] {
        --color-midnight-text: var(--color-heading);
    }
    html[data-theme='dark'] body:not(.fod-landing) .section:not(.section-dark) :is(.about-card, .pillar-card, .sector-card, .track-card, .welfare-card, .info-card, .issue-card, .highlight-box, .core-card, .roadmap-card, .county-card) :is(h3, h4, strong),
    html[data-theme='dark'] body:not(.fod-landing) .section:not(.section-dark) .stat-label {
        color: var(--color-heading);
    }
    html[data-theme='dark'] .navbar:not(.scrolled) .navbar-brand,
    html[data-theme='dark'] .navbar:not(.scrolled) .navbar-links a {
        color: rgba(255, 255, 255, 0.88);
    }
    html[data-theme='dark'] .navbar:not(.scrolled) .navbar-links a:hover {
        color: #ffffff;
    }

    /* Seller onboarding: building & map (physical premises) */
    html[data-theme='dark'] .mp-premises-fields {
        background: var(--mp-input-bg);
        border-color: var(--mp-border);
        color: var(--mp-slate);
    }
    html[data-theme='dark'] .mp-premises-title {
        color: var(--color-heading);
    }
    html[data-theme='dark'] .mp-premises-fields .mp-field-hint,
    html[data-theme='dark'] .mp-premises-fields #premises_map_hint {
        color: var(--color-text-muted);
    }
    html[data-theme='dark'] .mp-premises-fields .mp-input {
        background: var(--mp-white);
        border-color: var(--mp-border);
        color: var(--mp-slate);
    }
    html[data-theme='dark'] .mp-premises-fields .mp-input:focus {
        background: var(--mp-white);
        border-color: rgba(143, 212, 168, 0.55);
        outline-color: rgba(143, 212, 168, 0.35);
    }
    html[data-theme='dark'] .mp-premises-search-row .mp-btn {
        background: var(--mp-white);
        color: var(--color-heading);
        border-color: var(--mp-border);
    }
    html[data-theme='dark'] .mp-premises-search-row .mp-btn:hover {
        background: rgba(143, 212, 168, 0.12);
        color: var(--color-link);
        border-color: rgba(143, 212, 168, 0.4);
    }
    html[data-theme='dark'] .mp-premises-results {
        background: var(--mp-white);
        border-color: var(--mp-border);
    }
    html[data-theme='dark'] .mp-premises-result {
        color: var(--mp-slate);
        border-bottom-color: var(--mp-border);
    }
    html[data-theme='dark'] .mp-premises-result:hover {
        background: rgba(143, 212, 168, 0.1);
        color: var(--color-heading);
    }
    html[data-theme='dark'] .mp-premises-map {
        border-color: var(--mp-border);
    }
    html[data-theme='dark'] .mp-premises-map .leaflet-bar a {
        background: var(--mp-white);
        color: var(--color-heading);
        border-color: var(--mp-border);
    }
    html[data-theme='dark'] .mp-premises-map .leaflet-bar a:hover {
        background: var(--mp-input-bg);
        color: var(--color-link);
    }
    html[data-theme='dark'] .mp-premises-map .leaflet-control-attribution {
        background: rgba(20, 31, 27, 0.92);
        color: var(--color-text-muted);
    }
    html[data-theme='dark'] .mp-premises-map .leaflet-control-attribution a {
        color: var(--color-link);
    }
    html[data-theme='dark'] .mp-shop-premises {
        background: var(--mp-input-bg);
        border-color: var(--mp-border);
        color: var(--mp-slate);
    }
    html[data-theme='dark'] .mp-shop-premises a {
        color: var(--color-link);
    }
    html[data-theme='dark'] .mp-phone-country-panel {
        background: var(--mp-white);
        border-color: var(--mp-border);
        box-shadow: var(--mp-shadow-md);
    }
    html[data-theme='dark'] .mp-phone-country-search {
        background: var(--mp-input-bg);
        color: var(--mp-slate);
        border-color: var(--mp-border);
    }
    html[data-theme='dark'] .mp-phone-country-option {
        color: var(--mp-slate);
    }
    html[data-theme='dark'] .mp-phone-country-option:hover,
    html[data-theme='dark'] .mp-phone-country-option[aria-selected="true"] {
        background: rgba(143, 212, 168, 0.12);
        color: var(--color-heading);
    }
    html[data-theme='dark'] .mp-phone-country-trigger {
        color: var(--mp-slate);
    }
    html[data-theme='dark'] .mp-phone-composite {
        background: var(--mp-input-bg);
        border-color: var(--mp-border);
    }
    html[data-theme='dark'] .mp-phone-composite:focus-within {
        background: var(--mp-white);
        border-color: rgba(143, 212, 168, 0.45);
    }
    html[data-theme='dark'] .mp-phone-national-input {
        color: var(--mp-slate);
    }
    html[data-theme='dark'] .mp-searchable-select-trigger {
        background: var(--mp-input-bg);
        border-color: var(--mp-border);
        color: var(--mp-slate);
    }
    html[data-theme='dark'] .mp-searchable-select-panel {
        background: var(--mp-white);
        border-color: var(--mp-border);
        box-shadow: var(--mp-shadow-md);
    }
    html[data-theme='dark'] .mp-searchable-select-search {
        background: var(--mp-input-bg);
        color: var(--mp-slate);
        border-color: var(--mp-border);
    }
    html[data-theme='dark'] .mp-searchable-select-option {
        color: var(--mp-slate);
    }
    html[data-theme='dark'] .mp-searchable-select-option:hover,
    html[data-theme='dark'] .mp-searchable-select-option[aria-selected="true"] {
        background: rgba(143, 212, 168, 0.12);
        color: var(--color-heading);
    }
    html[data-theme='dark'] .mp-share-sheet-panel {
        background: var(--mp-bg);
        border-color: var(--mp-border);
    }
    html[data-theme='dark'] .mp-share-option {
        background: var(--mp-input-bg);
        border-color: var(--mp-border);
        color: var(--mp-slate);
    }
    html[data-theme='dark'] .mp-share-option:hover {
        background: var(--mp-white);
    }
    html[data-theme='dark'] .mp-shop-stats-toolbar {
        background: var(--mp-input-bg);
        border-color: var(--mp-border);
    }
    html[data-theme='dark'] .mp-review-modal-panel {
        background: var(--mp-bg);
        border-color: var(--mp-border);
    }
</style>