<style>
    /* FOD landing: jungle green brand (after shared theme-styles + Vite) */
    :root,
    html[data-theme='light'] body.fod-landing {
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

    html[data-theme='dark'] body.fod-landing {
        --color-cloud: #0a1210;
        --color-surface: #141f1b;
        --color-text: #c8d6ce;
        --color-text-muted: #91a398;
        --color-border: rgba(255, 255, 255, 0.12);
        --color-heading: #eef5f0;
        --color-midnight: #081c15;
        --color-midnight-soft: #0b3d2e;
        --color-emerald: #1b4332;
        --color-emerald-light: #2d6a4f;
        --color-link: #8fd4a8;
        --color-link-hover: #c8edd6;
        --color-navbar-bg: #141f1b;
        --color-navbar-text: #eef5f0;
        --color-navbar-muted: #91a398;
    }

    html[data-theme='dark'] body.fod-landing .hero,
    html[data-theme='dark'] body.fod-landing .page-hero,
    html[data-theme='dark'] body.fod-landing .section-dark,
    html[data-theme='dark'] body.fod-landing .cta-section {
        background: var(--color-midnight);
        color: #ffffff;
    }

    html[data-theme='dark'] body.fod-landing .footer {
        background: var(--color-midnight) !important;
        color: rgba(255, 255, 255, 0.65);
        border-top-color: rgba(255, 255, 255, 0.06) !important;
    }

    html[data-theme='dark'] body.fod-landing .footer-brand {
        color: #ffffff;
    }

    html[data-theme='dark'] body.fod-landing #main-content a:not(.btn):not(.btn-white):not(.navbar-brand):not(.navbar-links a) {
        color: var(--color-link);
    }

    html[data-theme='dark'] body.fod-landing #main-content a:not(.btn):not(.btn-white):not(.navbar-brand):not(.navbar-links a):hover {
        color: var(--color-link-hover);
    }

    html[data-theme='dark'] body.fod-landing .section-label {
        color: var(--color-emerald-light);
    }

    html[data-theme='dark'] body.fod-landing .theme-toggle-btn {
        color: var(--color-navbar-text);
        border-color: var(--color-border);
    }
</style>