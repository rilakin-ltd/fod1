<style>
    :root {
        --mp-midnight: #0f172a;
        --mp-slate: #334155;
        --mp-muted: #64748b;
        --mp-border: #e2e8f0;
        --mp-bg: #f8fafc;
        --mp-white: #ffffff;
        --mp-emerald: #00a859;
        --mp-emerald-dark: #007a42;
        --mp-cyan: #0891b2;
        --mp-radius: 8px;
        --mp-radius-lg: 12px;
        --mp-shadow: 0 1px 3px rgba(15, 23, 42, 0.08);
        --mp-shadow-md: 0 8px 24px rgba(15, 23, 42, 0.08);
        --mp-font: 'DM Sans', system-ui, sans-serif;
        --mp-max: 1200px;
        --mp-header-h: 64px;
        --mp-mobile-nav-h: 58px;
    }
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    html { scroll-behavior: smooth; }
    body.mp-body {
        font-family: var(--mp-font);
        color: var(--mp-slate);
        background: var(--mp-bg);
        line-height: 1.5;
        min-height: 100vh;
        padding-bottom: calc(var(--mp-mobile-nav-h) + env(safe-area-inset-bottom, 0px));
    }
    @media (min-width: 901px) {
        body.mp-body { padding-bottom: 0; }
    }
    a { color: var(--mp-emerald-dark); text-decoration: none; }
    a:hover { text-decoration: underline; }
    .mp-container {
        width: 100%;
        max-width: var(--mp-max);
        margin: 0 auto;
        padding: 0 1.25rem;
    }
    .mp-main { padding-top: var(--mp-header-h); }

    /* Header */
    .mp-header {
        position: fixed;
        top: 0; left: 0; right: 0;
        z-index: 100;
        height: var(--mp-header-h);
        background: var(--mp-white);
        border-bottom: 1px solid var(--mp-border);
    }
    .mp-header-inner {
        display: flex;
        align-items: center;
        gap: 1rem;
        height: 100%;
    }
    .mp-brand {
        display: flex;
        flex-direction: column;
        flex-shrink: 0;
        color: var(--mp-midnight);
        text-decoration: none;
        line-height: 1.15;
    }
    .mp-brand:hover { text-decoration: none; }
    .mp-brand strong { font-size: 0.95rem; font-weight: 800; }
    .mp-brand span { font-size: 0.7rem; color: var(--mp-muted); font-weight: 500; }
    .mp-header-search {
        flex: 1;
        display: none;
        align-items: center;
        gap: 0.5rem;
        max-width: 520px;
    }
    @media (min-width: 768px) {
        .mp-header-search { display: flex; }
    }
    .mp-header-search form {
        display: flex;
        flex: 1;
        gap: 0.5rem;
    }
    .mp-input {
        flex: 1;
        border: 1px solid var(--mp-border);
        border-radius: var(--mp-radius);
        padding: 0.55rem 0.85rem;
        font: inherit;
        font-size: 0.9rem;
        background: var(--mp-bg);
    }
    .mp-input:focus {
        outline: 2px solid rgba(0, 168, 89, 0.25);
        border-color: var(--mp-emerald);
        background: var(--mp-white);
    }
    .mp-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.4rem;
        padding: 0.55rem 1rem;
        font: inherit;
        font-size: 0.875rem;
        font-weight: 600;
        border-radius: var(--mp-radius);
        border: 1px solid transparent;
        cursor: pointer;
        text-decoration: none;
        white-space: nowrap;
    }
    .mp-btn:hover { text-decoration: none; }
    .mp-btn-primary {
        background: var(--mp-emerald);
        color: #fff;
        border-color: var(--mp-emerald);
    }
    .mp-btn-primary:hover { background: var(--mp-emerald-dark); }
    .mp-btn-outline {
        background: var(--mp-white);
        color: var(--mp-midnight);
        border-color: var(--mp-border);
    }
    .mp-btn-outline:hover { background: var(--mp-bg); }
    .mp-header-actions {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-left: auto;
    }
    .mp-header-actions .mp-btn-outline { display: none; }
    @media (min-width: 640px) {
        .mp-header-actions .mp-btn-outline { display: inline-flex; }
    }

    /* Hero search (mobile-first home) */
    .mp-hero {
        background: var(--mp-midnight);
        color: #fff;
        padding: 2.5rem 0 2.75rem;
    }
    .mp-hero h1 {
        font-size: clamp(1.65rem, 4vw, 2.35rem);
        font-weight: 800;
        margin-bottom: 0.35rem;
        letter-spacing: -0.02em;
    }
    .mp-hero .mp-tagline {
        color: rgba(255,255,255,0.65);
        font-size: 1rem;
        margin-bottom: 1.75rem;
    }
    .mp-hero-search {
        display: flex;
        flex-direction: column;
        gap: 0.65rem;
        background: rgba(255,255,255,0.06);
        border: 1px solid rgba(255,255,255,0.12);
        border-radius: var(--mp-radius-lg);
        padding: 1rem;
    }
    @media (min-width: 640px) {
        .mp-hero-search { flex-direction: row; align-items: center; }
    }
    .mp-hero-search .mp-input { background: #fff; }
    .mp-location-pill {
        font-size: 0.85rem;
        color: rgba(255,255,255,0.75);
        display: flex;
        align-items: center;
        gap: 0.35rem;
        white-space: nowrap;
    }

    /* Sections */
    .mp-section { padding: 2rem 0; }
    .mp-section-alt { background: var(--mp-white); border-block: 1px solid var(--mp-border); }
    .mp-section-head {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 1rem;
        margin-bottom: 1.25rem;
    }
    .mp-section-head h2 {
        font-size: 1.2rem;
        font-weight: 800;
        color: var(--mp-midnight);
    }
    .mp-section-head a {
        font-size: 0.875rem;
        font-weight: 600;
    }

    /* Categories */
    .mp-categories {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 0.75rem;
    }
    @media (min-width: 640px) {
        .mp-categories { grid-template-columns: repeat(4, 1fr); }
    }
  .mp-category-card {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        gap: 0.5rem;
        padding: 1.1rem 0.75rem;
        background: var(--mp-white);
        border: 1px solid var(--mp-border);
        border-radius: var(--mp-radius-lg);
        color: var(--mp-midnight);
        font-weight: 600;
        font-size: 0.85rem;
        text-decoration: none;
        box-shadow: var(--mp-shadow);
        transition: border-color 0.2s, box-shadow 0.2s;
    }
    .mp-category-card:hover {
        text-decoration: none;
        border-color: rgba(0,168,89,0.35);
        box-shadow: var(--mp-shadow-md);
    }
    .mp-category-card i { color: var(--mp-muted); }

    /* Listings grid */
    .mp-listings {
        display: grid;
        grid-template-columns: 1fr;
        gap: 1rem;
    }
    @media (min-width: 520px) {
        .mp-listings { grid-template-columns: repeat(2, 1fr); }
    }
    @media (min-width: 900px) {
        .mp-listings { grid-template-columns: repeat(4, 1fr); }
    }

    /* CTA band */
    .mp-cta {
        background: linear-gradient(135deg, #ecfdf5, #f0fdf4);
        border: 1px solid #bbf7d0;
        border-radius: var(--mp-radius-lg);
        padding: 1.5rem 1.25rem;
        text-align: center;
    }
    .mp-cta h3 { color: var(--mp-midnight); font-size: 1.1rem; margin-bottom: 0.35rem; }
    .mp-cta p { color: var(--mp-muted); font-size: 0.9rem; margin-bottom: 1rem; }

    /* Page shell */
    .mp-page-title {
        font-size: clamp(1.4rem, 3vw, 1.85rem);
        font-weight: 800;
        color: var(--mp-midnight);
        margin-bottom: 0.35rem;
    }
    .mp-breadcrumb {
        font-size: 0.8rem;
        color: var(--mp-muted);
        margin-bottom: 1.25rem;
    }
    .mp-prose p {
        margin-bottom: 1rem;
        color: var(--mp-slate);
        line-height: 1.75;
    }
    .mp-empty {
        padding: 2rem;
        text-align: center;
        color: var(--mp-muted);
        border: 1px dashed var(--mp-border);
        border-radius: var(--mp-radius-lg);
        background: var(--mp-white);
    }

    /* Product detail */
    .mp-detail {
        display: grid;
        gap: 1.5rem;
    }
    @media (min-width: 768px) {
        .mp-detail { grid-template-columns: 1fr 1fr; }
    }
    .mp-detail-gallery {
        aspect-ratio: 4/3;
        background: var(--mp-white);
        border: 1px solid var(--mp-border);
        border-radius: var(--mp-radius-lg);
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--mp-muted);
        font-size: 0.9rem;
    }
    .mp-price {
        font-size: 1.75rem;
        font-weight: 800;
        color: var(--mp-midnight);
    }
    .mp-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem 1rem;
        font-size: 0.875rem;
        color: var(--mp-muted);
        margin: 0.75rem 0 1rem;
    }
    .mp-badge {
        display: inline-block;
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        padding: 0.25rem 0.5rem;
        border-radius: var(--mp-radius);
        background: #f1f5f9;
        color: var(--mp-muted);
    }
    .mp-safety {
        margin-top: 1.25rem;
        padding: 1rem;
        background: #fffbeb;
        border: 1px solid #fde68a;
        border-radius: var(--mp-radius);
        font-size: 0.85rem;
        color: #92400e;
    }

    /* Footer */
    .mp-footer {
        background: var(--mp-midnight);
        color: rgba(255,255,255,0.65);
        padding: 2.5rem 0 1.5rem;
        margin-top: 1rem;
    }
    .mp-footer a { color: rgba(255,255,255,0.85); }
    .mp-footer-grid {
        display: grid;
        gap: 1.5rem;
        grid-template-columns: 1fr;
        margin-bottom: 2rem;
    }
    @media (min-width: 640px) {
        .mp-footer-grid { grid-template-columns: repeat(3, 1fr); }
    }
    .mp-footer h4 {
        color: #fff;
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        margin-bottom: 0.75rem;
    }
    .mp-footer ul { list-style: none; }
    .mp-footer li { margin-bottom: 0.45rem; font-size: 0.875rem; }
    .mp-footer-copy {
        font-size: 0.8rem;
        border-top: 1px solid rgba(255,255,255,0.08);
        padding-top: 1.25rem;
    }

    /* Mobile nav */
    .mp-mobile-nav {
        position: fixed;
        bottom: 0; left: 0; right: 0;
        z-index: 99;
        height: var(--mp-mobile-nav-h);
        background: var(--mp-white);
        border-top: 1px solid var(--mp-border);
        display: flex;
        justify-content: space-around;
        align-items: center;
        padding-bottom: env(safe-area-inset-bottom, 0);
    }
    @media (min-width: 901px) {
        .mp-mobile-nav { display: none; }
    }
    .mp-mobile-nav a {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.15rem;
        font-size: 0.65rem;
        font-weight: 600;
        color: var(--mp-muted);
        text-decoration: none;
    }
    .mp-mobile-nav a.is-active { color: var(--mp-emerald-dark); }
    .mp-mobile-nav a:hover { text-decoration: none; }

    /* Forms */
    .mp-auth-wrap { max-width: 440px; }
    .mp-form-card {
        background: var(--mp-white);
        border: 1px solid var(--mp-border);
        border-radius: var(--mp-radius-lg);
        padding: 1.5rem;
        box-shadow: var(--mp-shadow);
        margin-top: 1rem;
    }
    .mp-form-card p { margin-bottom: 0.5rem; font-size: 0.95rem; }
    .mp-form-card p:last-child { margin-bottom: 0; }
    .mp-field { margin-bottom: 1rem; }
    .mp-field label {
        display: block;
        font-size: 0.85rem;
        font-weight: 600;
        color: var(--mp-midnight);
        margin-bottom: 0.35rem;
    }
    .mp-field textarea.mp-input { min-height: 96px; resize: vertical; }
    .mp-field-error { color: #b91c1c; font-size: 0.8rem; margin-top: 0.35rem; }
    .mp-check {
        display: flex;
        align-items: flex-start;
        gap: 0.5rem;
        font-size: 0.875rem;
        color: var(--mp-slate);
        margin-bottom: 0.75rem;
    }
    .mp-check input { margin-top: 0.2rem; }
    .mp-btn-block { width: 100%; }
    .mp-auth-switch {
        margin-top: 1rem;
        font-size: 0.9rem;
        color: var(--mp-muted);
        text-align: center;
    }
    .mp-alert {
        padding: 0.85rem 1rem;
        border-radius: var(--mp-radius);
        font-size: 0.9rem;
        margin: 1rem 0;
    }
    .mp-alert-success {
        background: #ecfdf5;
        border: 1px solid #bbf7d0;
        color: #166534;
    }

    .mp-inbox-list { display: grid; gap: 0.5rem; }
    .mp-inbox-row {
        display: flex;
        justify-content: space-between;
        gap: 1rem;
        padding: 1rem 1.1rem;
        background: var(--mp-white);
        border: 1px solid var(--mp-border);
        border-radius: var(--mp-radius-lg);
        text-decoration: none;
        color: inherit;
    }
    .mp-inbox-row:hover { text-decoration: none; border-color: rgba(0,168,89,0.35); }
    .mp-thread { display: grid; gap: 0.65rem; margin: 1rem 0; }
    .mp-thread-bubble {
        max-width: 88%;
        padding: 0.85rem 1rem;
        border-radius: var(--mp-radius-lg);
        border: 1px solid var(--mp-border);
        background: var(--mp-white);
    }
    .mp-thread-bubble.is-mine {
        margin-left: auto;
        background: #ecfdf5;
        border-color: #bbf7d0;
    }
    .mp-thread-meta {
        display: block;
        font-size: 0.72rem;
        color: var(--mp-muted);
        margin-top: 0.45rem;
    }

    .mp-filter-bar {
        display: grid;
        gap: 0.5rem;
        margin-bottom: 1.5rem;
    }
    @media (min-width: 768px) {
        .mp-filter-bar {
            grid-template-columns: 1.5fr 1fr 1fr 1fr auto;
            align-items: center;
        }
    }
</style>