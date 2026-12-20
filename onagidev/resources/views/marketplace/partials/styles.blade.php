<style>
    :root {
        /* Trust anchor (styletest design 5) */
        --mp-midnight: #102a43;
        --mp-slate: #102a43;
        --mp-muted: #486581;
        --mp-border: #dce6f0;
        --mp-bg: #f8fafd;
        --mp-white: #ffffff;
        --mp-surface-alt: #eaf0f8;
        --mp-input-bg: #eaf0f8;
        --mp-emerald: #e85d04;
        --mp-emerald-dark: #c2410c;
        --mp-text-strong: var(--mp-midnight);
        --mp-accent: #e85d04;
        --mp-accent-soft: #fff0e5;
        --mp-accent-glow: rgba(232, 93, 4, 0.32);
        --mp-success: #2d6a4f;
        --mp-cyan: #1d4ed8;
        --mp-cta-band-bg: #102a43;
        --mp-cta-band-text: #f8fafd;
        --mp-hero-bg: linear-gradient(160deg, #f8fafd 0%, #eff5fc 100%);
        --mp-radius: 10px;
        --mp-radius-lg: 20px;
        --mp-radius-pill: 50px;
        --mp-shadow: 0 1px 3px rgba(16, 42, 67, 0.06);
        --mp-shadow-md: 0 10px 28px rgba(16, 42, 67, 0.1);
        --mp-font: 'Inter', system-ui, -apple-system, 'Segoe UI', sans-serif;
        --mp-max: 1200px;
        --mp-header-h: 64px;
        --mp-mobile-nav-h: 58px;
    }
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    html {
        scroll-behavior: smooth;
        height: 100%;
        background: var(--mp-bg);
        scrollbar-width: none;
        -ms-overflow-style: none;
    }
    html::-webkit-scrollbar {
        display: none;
        width: 0;
        height: 0;
    }
    body.mp-body {
        font-family: var(--mp-font);
        color: var(--mp-slate);
        background: var(--mp-bg);
        line-height: 1.5;
        min-height: 100%;
        min-height: 100dvh;
        display: flex;
        flex-direction: column;
        padding-bottom: calc(var(--mp-mobile-nav-h) + env(safe-area-inset-bottom, 0px));
        scrollbar-width: none;
        -ms-overflow-style: none;
    }
    body.mp-body::-webkit-scrollbar {
        display: none;
        width: 0;
        height: 0;
    }
    @media (min-width: 901px) {
        body.mp-body { padding-bottom: 0; }
    }
    a { color: var(--mp-accent, var(--mp-emerald-dark)); text-decoration: none; }
    a:hover { text-decoration: underline; }
    .mp-container {
        width: 100%;
        max-width: var(--mp-max);
        margin: 0 auto;
        padding: 0 1.25rem;
    }
    .mp-main {
        padding-top: var(--mp-header-h);
        flex: 1 0 auto;
        background: var(--mp-bg);
    }

    /* Header */
    .mp-header {
        position: fixed;
        top: 0; left: 0; right: 0;
        z-index: 100;
        height: var(--mp-header-h);
        background: var(--mp-header-bg, var(--mp-white));
        border-bottom: 1px solid var(--mp-header-border, var(--mp-border));
    }
    .mp-header-inner {
        display: flex;
        align-items: center;
        gap: 1rem;
        height: 100%;
    }
    .mp-brand {
        display: flex;
        align-items: center;
        flex-shrink: 0;
        color: var(--mp-text-strong, var(--mp-midnight));
        text-decoration: none;
        line-height: 1;
    }
    .mp-brand:hover { text-decoration: none; opacity: 0.92; }
    .mp-brand-logo {
        display: block;
        width: auto;
        height: 2rem;
        max-width: min(220px, 42vw);
        object-fit: contain;
        object-position: left center;
    }
    @media (min-width: 768px) {
        .mp-brand-logo {
            height: 2.625rem;
            max-width: 240px;
        }
    }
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
        outline: 2px solid rgba(232, 93, 4, 0.28);
        border-color: var(--mp-accent);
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
        border-radius: var(--mp-radius-pill);
        box-shadow: 0 8px 20px -6px var(--mp-accent-glow);
    }
    .mp-btn-primary:hover {
        background: var(--mp-emerald-dark);
        border-color: var(--mp-emerald-dark);
        transform: translateY(-1px);
    }
    .mp-btn-outline {
        background: var(--mp-white);
        color: var(--mp-text-strong, var(--mp-midnight));
        border-color: var(--mp-border);
        border-radius: var(--mp-radius-pill);
    }
    .mp-btn-outline:hover { background: var(--mp-surface-alt); }
    .mp-btn-whatsapp {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.45rem;
        background: #25d366;
        color: #fff;
        border: 1px solid #1ebe57;
        font-weight: 700;
    }
    .mp-btn-whatsapp:hover {
        background: #1ebe57;
        color: #fff;
    }
    .mp-btn-whatsapp-icon {
        display: inline-flex;
        line-height: 0;
    }
    .mp-product-contact-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
        margin-bottom: 1.25rem;
        margin-top: 0.65rem;
    }
    .mp-product-contact-actions--stacked {
        flex-direction: column;
        align-items: stretch;
        max-width: 20rem;
    }
    .mp-product-contact-actions--stacked .mp-btn {
        justify-content: center;
    }
    .mp-btn-contact-picker {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        font-weight: 700;
    }
    /* Overlay / modal motion (share, contact, review, crop, etc.) */
    .mp-overlay-root .mp-overlay-backdrop {
        opacity: 0;
        transition: opacity 0.26s ease;
    }
    .mp-overlay-root.is-open .mp-overlay-backdrop {
        opacity: 1;
    }
    .mp-overlay-root .mp-overlay-panel {
        opacity: 0;
        transform: translateY(14px) scale(0.98);
        transition:
            opacity 0.26s ease,
            transform 0.32s cubic-bezier(0.22, 1, 0.36, 1);
        will-change: transform, opacity;
    }
    .mp-overlay-root.is-open .mp-overlay-panel {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
    .mp-overlay-root--sheet .mp-overlay-panel {
        transform: translateY(100%);
    }
    .mp-overlay-root--sheet.is-open .mp-overlay-panel {
        transform: translateY(0);
        opacity: 1;
    }
    @media (min-width: 540px) {
        .mp-overlay-root--sheet .mp-overlay-panel {
            transform: translateY(12px) scale(0.98);
        }
        .mp-overlay-root--sheet.is-open .mp-overlay-panel {
            transform: translateY(0) scale(1);
        }
    }
    @media (prefers-reduced-motion: reduce) {
        .mp-overlay-root .mp-overlay-backdrop,
        .mp-overlay-root .mp-overlay-panel {
            transition: none !important;
        }
    }

    body.mp-contact-modal-open {
        overflow: hidden;
    }
    .mp-contact-modal {
        position: fixed;
        inset: 0;
        z-index: 1400;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 1rem;
    }
    .mp-contact-modal[hidden] {
        display: none !important;
    }
    .mp-contact-modal-backdrop {
        position: absolute;
        inset: 0;
        background: rgba(8, 28, 21, 0.55);
    }
    .mp-contact-modal-panel {
        position: relative;
        width: min(420px, 100%);
        background: var(--mp-bg);
        border-radius: var(--mp-radius-lg);
        border: 1px solid var(--mp-border);
        box-shadow: var(--mp-shadow-lg, 0 18px 48px rgba(0, 0, 0, 0.18));
        padding-bottom: 0.75rem;
    }
    .mp-contact-modal-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0.85rem 1rem;
        border-bottom: 1px solid var(--mp-border);
    }
    .mp-contact-modal-title {
        margin: 0;
        font-size: 1.05rem;
        font-weight: 800;
    }
    .mp-contact-modal-close {
        border: none;
        background: transparent;
        font-size: 1.5rem;
        line-height: 1;
        cursor: pointer;
        color: var(--mp-muted);
    }
    .mp-contact-modal-intro {
        margin: 0;
        padding: 0.85rem 1rem 0.5rem;
        font-size: 0.88rem;
        color: var(--mp-muted);
        line-height: 1.45;
    }
    .mp-contact-modal-options {
        list-style: none;
        margin: 0;
        padding: 0.35rem 0.75rem 0;
    }
    .mp-contact-modal-options li {
        margin-bottom: 0.5rem;
    }
    .mp-contact-option {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        width: 100%;
        padding: 0.75rem 0.85rem;
        border-radius: var(--mp-radius);
        border: 1px solid var(--mp-border);
        background: var(--mp-white);
        text-decoration: none;
        color: var(--mp-slate);
        transition: background 0.15s ease, border-color 0.15s ease;
    }
    .mp-contact-option:hover {
        border-color: var(--mp-accent, #1b4332);
        background: rgba(27, 67, 50, 0.06);
        color: var(--mp-text-strong, var(--mp-midnight));
    }
    .mp-contact-option-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 2.5rem;
        height: 2.5rem;
        border-radius: 999px;
        background: var(--mp-bg);
        color: var(--mp-accent, #1b4332);
        flex-shrink: 0;
    }
    .mp-contact-option-icon--wa {
        background: rgba(37, 211, 102, 0.15);
        color: #128c7e;
    }
    .mp-contact-option-text {
        display: flex;
        flex-direction: column;
        gap: 0.15rem;
        text-align: left;
        font-size: 0.82rem;
        color: var(--mp-muted);
    }
    .mp-contact-option-text strong {
        font-size: 0.95rem;
        color: var(--mp-text-strong, var(--mp-midnight));
    }
    .mp-header-actions {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-left: auto;
    }
    .mp-header-actions .mp-header-nav-link { display: none; }
    @media (min-width: 640px) {
        .mp-header-actions .mp-header-nav-link { display: inline-flex; }
    }
    .mp-header-nav-link {
        align-items: center;
        gap: 0.4rem;
        padding: 0.35rem 0.5rem;
        border: none;
        background: transparent;
        color: var(--mp-text-strong, var(--mp-midnight));
        font-size: 0.875rem;
        font-weight: 600;
        text-decoration: none;
        border-radius: var(--mp-radius);
        white-space: nowrap;
    }
    .mp-header-nav-link:hover {
        text-decoration: none;
        background: var(--mp-bg);
        color: var(--mp-text-strong, var(--mp-midnight));
    }
    .mp-header-nav-link.mp-nav-cta:hover {
        background: var(--mp-emerald-dark);
        color: #fff;
    }
    .mp-btn-with-icon {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
    }
    .mp-btn-icon {
        width: 1rem;
        height: 1rem;
        flex-shrink: 0;
    }
    .mp-header-inbox-link {
        position: relative;
    }
    .mp-inbox-unread-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 1.15rem;
        height: 1.15rem;
        padding: 0 0.32rem;
        border-radius: 999px;
        background: #e02424;
        color: #fff;
        font-size: 0.62rem;
        font-weight: 800;
        line-height: 1;
        letter-spacing: -0.02em;
        box-sizing: border-box;
        flex-shrink: 0;
    }
    html[data-theme='dark'] .mp-inbox-unread-badge {
        background: #e02424;
        color: #fff;
    }
    .mp-mobile-nav-icon-wrap {
        position: relative;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    .mp-inbox-unread-badge--mobile {
        position: absolute;
        top: -0.35rem;
        right: -0.55rem;
        min-width: 1rem;
        height: 1rem;
        padding: 0 0.28rem;
        font-size: 0.58rem;
        pointer-events: none;
    }

    /* Home hero - editorial template */
    .mp-hero {
        background: var(--mp-hero-bg);
        color: var(--mp-slate);
        padding: 2.5rem 0 2.75rem;
    }
    .mp-hero-grid {
        display: grid;
        gap: 2rem;
        align-items: center;
    }
    @media (min-width: 900px) {
        .mp-hero-grid {
            grid-template-columns: minmax(0, 1fr) minmax(0, 0.95fr);
            gap: 2.5rem;
        }
    }
    .mp-hero-content { max-width: 34rem; }
    .mp-hero-eyebrow {
        display: inline-block;
        font-size: 0.7rem;
        font-weight: 600;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: var(--mp-accent);
        background: var(--mp-accent-soft);
        padding: 0.3rem 0.9rem;
        border-radius: var(--mp-radius-pill);
        margin-bottom: 1.25rem;
    }
    .mp-hero h1 {
        font-size: clamp(1.85rem, 4vw, 2.65rem);
        font-weight: 800;
        margin-bottom: 0.75rem;
        letter-spacing: -0.03em;
        line-height: 1.12;
        color: var(--mp-text-strong);
    }
    .mp-hero h1 em {
        font-style: normal;
        color: var(--mp-accent);
    }
    .mp-hero .mp-tagline {
        color: var(--mp-muted);
        font-size: 0.98rem;
        line-height: 1.65;
        margin-bottom: 1.5rem;
        max-width: 26rem;
    }
    .mp-hero-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 0.75rem;
        align-items: center;
    }
    .mp-btn-hero {
        padding: 0.85rem 1.65rem;
        font-size: 0.88rem;
    }
    .mp-nav-cta {
        padding: 0.5rem 1.25rem !important;
        font-size: 0.82rem !important;
        border-radius: var(--mp-radius-pill) !important;
    }
    .mp-hero-trust {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.75rem 1.25rem;
        margin-top: 2rem;
        font-size: 0.78rem;
        color: var(--mp-muted);
    }
    .mp-hero-trust-stars {
        display: inline-flex;
        align-items: center;
        gap: 0.1rem;
    }
    .mp-hero-trust-star {
        width: 0.85rem;
        height: 0.85rem;
        color: var(--mp-accent);
        stroke: var(--mp-accent);
        fill: var(--mp-accent-soft);
    }
    .mp-hero-pill-icon {
        width: 0.9rem;
        height: 0.9rem;
        flex-shrink: 0;
        color: var(--mp-accent);
        stroke: var(--mp-accent);
    }
    .mp-hero-visual {
        position: relative;
        min-width: 0;
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 280px;
    }
    .mp-hero-card {
        display: block;
        position: relative;
        z-index: 1;
        width: 100%;
        max-width: 340px;
        padding: 1rem;
        background: var(--mp-white);
        border: 1px solid var(--mp-border);
        border-radius: 24px;
        box-shadow: 0 20px 40px -12px rgba(16, 42, 67, 0.1), 0 8px 16px -8px rgba(16, 42, 67, 0.06);
        color: inherit;
        text-decoration: none;
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .mp-hero-card:hover {
        text-decoration: none;
        transform: translateY(-3px);
        box-shadow: 0 22px 48px -12px rgba(16, 42, 67, 0.14);
    }
    .mp-hero-card-img {
        position: relative;
        aspect-ratio: 4 / 3;
        border-radius: 16px;
        margin-bottom: 0.9rem;
        background: var(--mp-surface-alt);
        overflow: hidden;
    }
    .mp-hero-card-img::after {
        content: '';
        position: absolute;
        inset: 0;
        z-index: 1;
        pointer-events: none;
        background: linear-gradient(135deg, var(--mp-accent-soft) 0%, transparent 55%);
        opacity: 0.45;
    }
    .mp-hero-card-img img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }
    .mp-hero-floating-pill {
        position: absolute;
        z-index: 2;
        background: var(--mp-white);
        border: 1px solid var(--mp-border);
        border-radius: var(--mp-radius-pill);
        padding: 0.45rem 0.9rem;
        font-size: 0.68rem;
        font-weight: 600;
        color: var(--mp-slate);
        box-shadow: 0 10px 24px -8px rgba(16, 42, 67, 0.12);
        display: flex;
        align-items: center;
        gap: 0.4rem;
        white-space: nowrap;
    }
    .mp-hero-floating-pill--1 { top: 8%; right: 2%; }
    .mp-hero-floating-pill--2 { bottom: 12%; left: 0; }
    .mp-hero-pill-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: var(--mp-accent);
        flex-shrink: 0;
    }
    .mp-hero-card-row {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 1rem;
    }
    .mp-hero-card-title {
        font-size: 0.95rem;
        font-weight: 700;
        color: var(--mp-text-strong);
        line-height: 1.35;
    }
    .mp-hero-card-meta {
        font-size: 0.78rem;
        color: var(--mp-muted);
        margin-top: 0.25rem;
    }
    .mp-hero-card-price {
        font-size: 0.95rem;
        font-weight: 700;
        color: var(--mp-accent);
        white-space: nowrap;
    }

    /* Sections */
    .mp-section { padding: 2rem 0; }
    .mp-section-alt {
        background: var(--mp-surface-alt);
        border-block: 1px solid var(--mp-border);
    }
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
        color: var(--mp-text-strong, var(--mp-midnight));
    }
    .mp-section-head a {
        font-size: 0.875rem;
        font-weight: 600;
    }
    .mp-section-lead {
        font-size: 0.9rem;
        color: var(--mp-muted);
        margin: -0.5rem 0 1.25rem;
        max-width: 640px;
        line-height: 1.5;
    }

    /* Popular sellers (home) */
    .mp-popular-sellers {
        display: grid;
        gap: 0.75rem;
    }
    @media (min-width: 640px) {
        .mp-popular-sellers { grid-template-columns: repeat(2, 1fr); }
    }
    @media (min-width: 1024px) {
        .mp-popular-sellers { grid-template-columns: repeat(4, 1fr); }
    }
    .mp-popular-seller-card {
        display: flex;
        align-items: flex-start;
        gap: 0.85rem;
        padding: 1rem;
        background: var(--mp-white);
        border: 1px solid var(--mp-border);
        border-radius: var(--mp-radius-lg);
        text-decoration: none;
        color: inherit;
        transition: border-color 0.15s, box-shadow 0.15s;
    }
    .mp-popular-seller-card:hover {
        border-color: var(--mp-accent, #0d9488);
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.06);
    }
    .mp-popular-seller-avatar {
        flex-shrink: 0;
        width: 48px;
        height: 48px;
        border-radius: 50%;
        overflow: hidden;
        background: var(--mp-surface, #f1f5f9);
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .mp-popular-seller-avatar img { width: 100%; height: 100%; object-fit: cover; }
    .mp-popular-seller-initials {
        font-size: 0.85rem;
        font-weight: 700;
        color: var(--mp-midnight);
    }
    .mp-popular-seller-body { display: flex; flex-direction: column; gap: 0.25rem; min-width: 0; }
    .mp-popular-seller-name { font-size: 0.95rem; font-weight: 700; color: var(--mp-text-strong, var(--mp-midnight)); }
    .mp-popular-seller-type { font-size: 0.75rem; color: var(--mp-muted); }
    .mp-popular-seller-rating {
        display: flex;
        align-items: center;
        gap: 0.35rem;
        flex-wrap: wrap;
    }
    .mp-popular-seller-rating-meta { font-size: 0.75rem; color: var(--mp-muted); }
    .mp-popular-seller-stats {
        font-size: 0.72rem;
        color: var(--mp-muted);
        display: flex;
        flex-wrap: wrap;
        gap: 0.25rem;
    }

    /* Star ratings */
    .mp-star-rating { display: inline-flex; gap: 0.12rem; line-height: 1; vertical-align: middle; align-items: center; }
    .mp-star-rating--sm .mp-star { width: 0.85rem; height: 0.85rem; }
    .mp-star-rating--md .mp-star { width: 1rem; height: 1rem; }
    .mp-star {
        display: block;
        flex-shrink: 0;
        color: #cbd5e1;
        stroke: #cbd5e1;
        fill: transparent;
    }
    .mp-star.is-filled {
        color: #f59e0b;
        stroke: #f59e0b;
        fill: rgba(245, 158, 11, 0.2);
    }
    .mp-star.is-half {
        color: #f59e0b;
        stroke: #f59e0b;
        fill: rgba(245, 158, 11, 0.2);
        opacity: 0.55;
    }

    /* Shop profile stats & reviews */
    .mp-shop-stats-toolbar {
        display: flex;
        flex-wrap: wrap;
        align-items: stretch;
        margin: 1.25rem 0 1.5rem;
        max-width: 100%;
        background: var(--mp-surface, #f8fafc);
        border: 1px solid var(--mp-border);
        border-radius: var(--mp-radius-lg);
        overflow: hidden;
    }
    .mp-shop-stats-bar {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 0.75rem 1rem;
        flex: 1;
        min-width: min(100%, 280px);
        margin: 0;
        padding: 1rem;
        background: transparent;
        border: none;
        border-radius: 0;
    }
    @media (min-width: 640px) {
        .mp-shop-stats-bar { grid-template-columns: repeat(4, 1fr); }
    }
    .mp-shop-stats-rating-cell {
        grid-column: 1 / -1;
    }
    @media (min-width: 640px) {
        .mp-shop-stats-rating-cell {
            grid-column: auto;
        }
    }
    .mp-shop-rating-inline {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.35rem 0.65rem;
    }
    .mp-shop-review-cta {
        border: none;
        background: transparent;
        padding: 0;
        font: inherit;
        font-size: 0.78rem;
        font-weight: 600;
        color: var(--mp-accent, #1b4332);
        text-decoration: underline;
        text-underline-offset: 2px;
        cursor: pointer;
    }
    .mp-shop-review-cta:hover {
        color: var(--mp-emerald-dark, #14532d);
    }
    .mp-shop-stats-share {
        display: flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 auto;
        margin-left: auto;
        padding: 0.65rem 1rem;
        border-left: 1px solid var(--mp-border);
        background: transparent;
    }
    @media (max-width: 639px) {
        .mp-shop-stats-share {
            width: 100%;
            margin-left: 0;
            border-left: none;
            border-top: 1px solid var(--mp-border);
            justify-content: flex-end;
        }
    }
    .mp-shop-stats-share-btn {
        white-space: nowrap;
    }
    body.mp-review-modal-open {
        overflow: hidden;
    }
    .mp-review-modal {
        position: fixed;
        inset: 0;
        z-index: 1400;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 1rem;
    }
    .mp-review-modal[hidden] {
        display: none !important;
    }
    .mp-review-modal-backdrop {
        position: absolute;
        inset: 0;
        background: rgba(8, 28, 21, 0.55);
    }
    .mp-review-modal-panel {
        position: relative;
        width: min(440px, 100%);
        max-height: min(90vh, 560px);
        overflow: auto;
        background: var(--mp-bg);
        border: 1px solid var(--mp-border);
        border-radius: var(--mp-radius-lg);
        box-shadow: var(--mp-shadow-lg, 0 18px 48px rgba(0, 0, 0, 0.18));
    }
    .mp-review-modal-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0.85rem 1rem;
        border-bottom: 1px solid var(--mp-border);
    }
    .mp-review-modal-title {
        margin: 0;
        font-size: 1.05rem;
        font-weight: 800;
    }
    .mp-review-modal-close {
        border: none;
        background: transparent;
        font-size: 1.5rem;
        line-height: 1;
        cursor: pointer;
        color: var(--mp-muted);
    }
    .mp-seller-review-form--modal {
        padding: 1rem;
        margin: 0;
        border: none;
        background: transparent;
        box-shadow: none;
    }
    .mp-seller-review-form-hint {
        margin-top: 0;
    }
    .mp-review-modal-guest {
        padding: 1rem 1.1rem 1.25rem;
    }
    .mp-review-modal-guest-text {
        margin: 0 0 1rem;
        font-size: 0.9rem;
        line-height: 1.55;
        color: var(--mp-muted);
    }
    .mp-shop-stats-bar dt {
        font-size: 0.7rem;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: var(--mp-muted);
        margin-bottom: 0.2rem;
    }
    .mp-shop-stats-bar dd {
        font-size: 1.05rem;
        font-weight: 700;
        color: var(--mp-text-strong, var(--mp-midnight));
        margin: 0;
        display: flex;
        align-items: center;
        gap: 0.35rem;
        flex-wrap: wrap;
    }
    .mp-profile-header-rating {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.9rem;
        color: var(--mp-muted);
        margin-top: 0.35rem;
    }
    .mp-section-inline-title {
        font-size: 1.1rem;
        font-weight: 800;
        margin-bottom: 1rem;
        color: var(--mp-text-strong, var(--mp-midnight));
    }
    .mp-shop-reviews-section { margin: 2rem 0; max-width: 720px; }
    .mp-seller-review-form-title { font-size: 1rem; font-weight: 700; margin-bottom: 0.35rem; }
    .mp-star-picker {
        display: flex;
        flex-direction: row-reverse;
        justify-content: flex-end;
        gap: 0.35rem;
        border: none;
        padding: 0;
        margin: 0.75rem 0 1rem;
    }
    .mp-star-picker-option { cursor: pointer; }
    .mp-star-picker-option input { position: absolute; opacity: 0; pointer-events: none; }
    .mp-star-picker-label {
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
    }
    .mp-star-picker-star {
        width: 0.9rem;
        height: 0.9rem;
        stroke: currentColor;
        fill: transparent;
    }
    .mp-star-picker-option input:checked + .mp-star-picker-label .mp-star-picker-star,
    .mp-star-picker-option:hover .mp-star-picker-label .mp-star-picker-star {
        fill: rgba(245, 158, 11, 0.25);
    }
    .mp-star-picker-option span,
    .mp-star-picker-option .mp-star-picker-label {
        display: inline-flex;
        align-items: center;
        padding: 0.35rem 0.55rem;
        border: 1px solid var(--mp-border);
        border-radius: var(--mp-radius-md, 8px);
        font-size: 0.85rem;
        font-weight: 600;
    }
    .mp-star-picker-option input:checked + .mp-star-picker-label,
    .mp-star-picker-option:hover .mp-star-picker-label {
        border-color: #f59e0b;
        background: rgba(245, 158, 11, 0.1);
        color: #b45309;
    }
    .mp-muted-copy { font-size: 0.9rem; color: var(--mp-muted); margin-bottom: 1rem; }
    .mp-seller-reviews-list { display: flex; flex-direction: column; gap: 0.85rem; }
    .mp-seller-review-item {
        padding: 0.85rem 1rem;
        border: 1px solid var(--mp-border);
        border-radius: var(--mp-radius-lg);
        background: var(--mp-white);
    }
    .mp-seller-review-item-header {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.5rem;
        margin-bottom: 0.35rem;
    }
    .mp-seller-review-item-author { font-weight: 600; font-size: 0.9rem; }
    .mp-seller-review-item-date { font-size: 0.75rem; color: var(--mp-muted); }
    .mp-seller-review-item-comment { font-size: 0.9rem; line-height: 1.55; color: var(--mp-slate); margin: 0; }

    /* Physical premises (onboarding map) */
    .mp-premises-fields {
        margin: 1.25rem 0 1.5rem;
        padding: 1.1rem 1rem 1.25rem;
        border: 1px solid var(--mp-border);
        border-radius: var(--mp-radius-lg);
        background: var(--mp-input-bg, #eef2f0);
    }
    .mp-premises-title {
        font-size: 1rem;
        font-weight: 800;
        margin: 0 0 0.35rem;
        color: var(--mp-text-strong, var(--mp-midnight));
    }
    .mp-premises-search-row {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
    }
    .mp-premises-search-row .mp-input { flex: 1; min-width: 12rem; }
    .mp-premises-search-row .mp-btn {
        background: var(--mp-white);
        color: var(--mp-text-strong, var(--mp-midnight));
        border: 1px solid var(--mp-border);
    }
    .mp-premises-search-row .mp-btn:hover {
        background: var(--mp-bg);
    }
    .mp-premises-map {
        height: 260px;
        width: 100%;
        border-radius: var(--mp-radius-md, 8px);
        border: 1px solid var(--mp-border);
        margin: 0.75rem 0 0.35rem;
        z-index: 0;
    }
    .mp-premises-grid {
        display: grid;
        gap: 0.75rem;
        grid-template-columns: 1fr;
    }
    @media (min-width: 540px) {
        .mp-premises-grid { grid-template-columns: 1fr 1fr; }
    }
    .mp-premises-results {
        list-style: none;
        margin: 0.5rem 0 0;
        padding: 0;
        border: 1px solid var(--mp-border);
        border-radius: var(--mp-radius-md, 8px);
        background: var(--mp-white);
        max-height: 12rem;
        overflow: auto;
    }
    .mp-premises-result {
        display: block;
        width: 100%;
        text-align: left;
        border: none;
        background: transparent;
        padding: 0.6rem 0.75rem;
        font-size: 0.85rem;
        cursor: pointer;
        border-bottom: 1px solid var(--mp-border);
        color: var(--mp-slate);
    }
    .mp-premises-result:hover {
        background: rgba(27, 67, 50, 0.06);
    }
    .mp-premises-results li:last-child .mp-premises-result { border-bottom: none; }
    .mp-shop-premises {
        margin: 0 0 1.25rem;
        padding: 0.85rem 1rem;
        border: 1px solid var(--mp-border);
        border-radius: var(--mp-radius-lg);
        max-width: 720px;
        font-size: 0.9rem;
        line-height: 1.55;
    }
    .mp-shop-premises a { font-weight: 600; }

    /* Categories */
    .mp-categories {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 0.75rem;
    }
    @media (min-width: 640px) {
        .mp-categories { grid-template-columns: repeat(4, 1fr); }
    }
    @media (max-width: 639px) {
        .mp-categories--home-featured .mp-category-card:nth-child(n + 5) {
            display: none;
        }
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
        color: var(--mp-text-strong, var(--mp-midnight));
        font-weight: 600;
        font-size: 0.85rem;
        text-decoration: none;
        box-shadow: var(--mp-shadow);
        transition: border-color 0.2s, box-shadow 0.2s;
    }
    .mp-category-card:hover {
        text-decoration: none;
        border-color: rgba(27, 67, 50, 0.35);
        box-shadow: var(--mp-shadow-md);
    }
    .mp-category-card i { color: var(--mp-muted); }

    /* Listings grid - 2 columns on mobile */
    .mp-listings {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0.65rem;
    }
    @media (min-width: 640px) {
        .mp-listings {
            gap: 1rem;
        }
    }
    @media (min-width: 900px) {
        .mp-listings { grid-template-columns: repeat(4, 1fr); }
    }
    .mp-listing-card {
        background: var(--mp-white);
        border: 1px solid var(--mp-border);
        border-radius: var(--mp-radius-lg);
        overflow: hidden;
        box-shadow: var(--mp-shadow);
        transition: box-shadow 0.2s, transform 0.2s;
        min-width: 0;
    }
    .mp-listing-card:hover {
        box-shadow: var(--mp-shadow-md);
        transform: translateY(-2px);
    }
    .mp-listing-card-link,
    .mp-listing-card-media-link {
        display: block;
        color: inherit;
        text-decoration: none;
    }
    .mp-listing-card-link:hover,
    .mp-listing-card-media-link:hover { text-decoration: none; }
    .mp-listing-card-media-wrap {
        display: flex;
        flex-direction: column;
        background: var(--mp-input-bg, #f1f5f9);
    }
    .mp-listing-card-media {
        aspect-ratio: 4/3;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--mp-muted);
        font-size: 0.75rem;
        overflow: hidden;
    }
    .mp-listing-card-media .mp-listing-gallery-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .mp-listing-card-body {
        padding: 0.65rem 0.75rem 0.85rem;
    }
    @media (min-width: 640px) {
        .mp-listing-card-body {
            padding: 0.9rem 1rem 1.1rem;
        }
    }
    .mp-listing-card-body h3 {
        font-size: 0.82rem;
        font-weight: 700;
        color: var(--mp-text-strong, var(--mp-midnight));
        margin-bottom: 0.35rem;
        line-height: 1.35;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    @media (min-width: 640px) {
        .mp-listing-card-body h3 {
            font-size: 0.95rem;
        }
    }
    .mp-listing-card-meta,
    .mp-listing-card-seller {
        font-size: 0.72rem;
        color: var(--mp-muted);
        margin-top: 0.25rem;
    }
    @media (min-width: 640px) {
        .mp-listing-card-meta,
        .mp-listing-card-seller {
            font-size: 0.8rem;
        }
    }
    .mp-listing-gallery-controls {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        padding: 0.4rem 0.5rem;
        border-top: 1px solid var(--mp-border);
        background: var(--mp-white);
    }
    .mp-listing-gallery-controls--detail {
        margin-top: 0.5rem;
        border: 1px solid var(--mp-border);
        border-radius: var(--mp-radius-lg);
        padding: 0.55rem 0.75rem;
    }
    .mp-gallery-arrow {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 2.1rem;
        height: 2.1rem;
        border: 1px solid var(--mp-border);
        border-radius: var(--mp-radius);
        background: var(--mp-white);
        color: var(--mp-text-strong, var(--mp-midnight));
        cursor: pointer;
        flex-shrink: 0;
    }
    .mp-gallery-arrow:hover:not(:disabled) {
        border-color: var(--mp-accent, var(--mp-emerald-dark));
        color: var(--mp-accent, var(--mp-emerald-dark));
    }
    .mp-gallery-arrow:disabled {
        opacity: 0.45;
        cursor: not-allowed;
    }
    .mp-gallery-arrow i,
    .mp-gallery-arrow svg {
        width: 1.1rem;
        height: 1.1rem;
    }
    .mp-gallery-counter {
        font-size: 0.78rem;
        font-weight: 700;
        color: var(--mp-muted);
        min-width: 3.5rem;
        text-align: center;
    }
    .mp-detail-gallery-wrap .mp-detail-gallery {
        padding: 0;
        overflow: hidden;
    }
    .mp-detail-gallery-wrap .mp-listing-gallery-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }
    .mp-pagination-wrap {
        margin-top: 1.5rem;
    }
    .mp-pagination {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: center;
        gap: 0.5rem 0.75rem;
    }
    .mp-pagination-pages {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: center;
        gap: 0.35rem;
    }
    .mp-pagination-btn,
    .mp-pagination-page {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 2.25rem;
        height: 2.25rem;
        padding: 0 0.65rem;
        border-radius: var(--mp-radius);
        border: 1px solid var(--mp-border);
        background: var(--mp-white);
        color: var(--mp-slate);
        font-size: 0.85rem;
        font-weight: 600;
        text-decoration: none;
    }
    .mp-pagination-btn:hover,
    .mp-pagination-page:hover {
        text-decoration: none;
        border-color: var(--mp-accent, var(--mp-emerald-dark));
        color: var(--mp-accent, var(--mp-emerald-dark));
    }
    .mp-pagination-page.is-active {
        background: var(--mp-accent, var(--mp-emerald-dark));
        border-color: var(--mp-accent, var(--mp-emerald-dark));
        color: #fff;
    }
    .mp-pagination-btn.is-disabled {
        opacity: 0.45;
        cursor: not-allowed;
    }
    .mp-pagination-ellipsis {
        padding: 0 0.25rem;
        color: var(--mp-muted);
        font-size: 0.85rem;
    }

    /* CTA band */
    .mp-cta {
        background: var(--mp-bg);
        border: 1px solid var(--mp-border);
        border-radius: var(--mp-radius-lg);
        padding: 1.5rem 1.25rem;
        text-align: center;
    }
    .mp-cta--band {
        background: var(--mp-cta-band-bg);
        border: none;
        border-radius: var(--mp-radius-lg);
        padding: 2.25rem 1.5rem;
        color: var(--mp-cta-band-text);
    }
    .mp-cta--band h2,
    .mp-cta--band h3 {
        color: #fff;
        font-size: clamp(1.25rem, 3vw, 1.5rem);
        margin-bottom: 0.5rem;
    }
    .mp-cta--band p {
        color: rgba(252, 249, 245, 0.75);
        font-size: 0.95rem;
        margin-bottom: 1.25rem;
        max-width: 36rem;
        margin-inline: auto;
    }
    .mp-cta--band .mp-btn-primary {
        background: var(--mp-accent);
        border-color: var(--mp-accent);
    }
    .mp-cta h3 { color: var(--mp-text-strong, var(--mp-midnight)); font-size: 1.1rem; margin-bottom: 0.35rem; }
    .mp-cta p { color: var(--mp-muted); font-size: 0.9rem; margin-bottom: 1rem; }

    /* Page shell */
    .mp-page-title {
        font-size: clamp(1.4rem, 3vw, 1.85rem);
        font-weight: 800;
        color: var(--mp-text-strong, var(--mp-midnight));
        margin-bottom: 0.35rem;
    }
    .mp-breadcrumb {
        font-size: 0.8rem;
        color: var(--mp-muted);
        margin-bottom: 1.25rem;
    }
    .mp-breadcrumb-list {
        list-style: none;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.35rem;
        padding: 0;
        margin: 0 0 1.25rem;
    }
    .mp-breadcrumb-list li {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
    }
    .mp-breadcrumb-list li:not(:first-child)::before {
        content: '/';
        color: var(--mp-muted);
        margin-right: 0.35rem;
        pointer-events: none;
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
        color: var(--mp-text-strong, var(--mp-midnight));
    }
    .mp-checkbox-label {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        font-weight: 700;
        cursor: pointer;
    }
    .mp-checkbox {
        width: 1.05rem;
        height: 1.05rem;
        accent-color: var(--mp-accent, var(--mp-emerald-dark));
    }
    .mp-discount-percent {
        margin: -0.35rem 0 0.75rem;
        font-size: 0.88rem;
        font-weight: 700;
        color: var(--mp-accent, var(--mp-emerald-dark));
    }
    .mp-discount-percent.is-muted {
        font-weight: 500;
        color: var(--mp-muted);
    }
    .mp-listing-price--card .mp-listing-price-now {
        font-weight: 800;
        color: var(--mp-accent, var(--mp-emerald-dark));
        font-size: 0.95rem;
        margin: 0;
    }
    .mp-listing-price--detail .mp-listing-price-now {
        font-size: 1.75rem;
        font-weight: 800;
        color: var(--mp-text-strong, var(--mp-midnight));
        margin: 0;
    }
    .mp-listing-price-row {
        display: flex;
        align-items: center;
        gap: 0.45rem;
        flex-wrap: wrap;
        margin-bottom: 0.2rem;
    }
    .mp-listing-price-was {
        font-size: 0.82rem;
        color: var(--mp-muted);
        text-decoration: line-through;
    }
    .mp-listing-price--detail .mp-listing-price-was {
        font-size: 1rem;
    }
    .mp-listing-price-badge {
        display: inline-block;
        font-size: 0.68rem;
        font-weight: 800;
        padding: 0.15rem 0.4rem;
        border-radius: 4px;
        background: #fef2f2;
        color: #b91c1c;
        text-transform: uppercase;
        letter-spacing: 0.03em;
    }
    .mp-listing-price--detail .mp-listing-price-badge {
        font-size: 0.75rem;
    }
    .mp-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem 1rem;
        font-size: 0.875rem;
        color: var(--mp-muted);
        margin: 0.75rem 0 1rem;
    }
    .mp-meta dd {
        margin: 0;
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
    .mp-badge--warn {
        background: #fef2f2;
        color: #b91c1c;
        border: 1px solid #fecaca;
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
        background: var(--mp-white);
        color: var(--mp-muted);
        border-top: 1px solid var(--mp-border);
        padding: 2.5rem 0 1.5rem;
        margin-top: auto;
        flex-shrink: 0;
    }
    .mp-footer a { color: var(--mp-slate); font-weight: 500; }
    .mp-footer a:hover { color: var(--mp-accent); }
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
        color: var(--mp-text-strong);
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        margin-bottom: 0.75rem;
    }
    .mp-footer ul { list-style: none; }
    .mp-footer li { margin-bottom: 0.45rem; font-size: 0.875rem; }
    .mp-footer-copy {
        font-size: 0.8rem;
        border-top: 1px solid var(--mp-border);
        padding-top: 1.25rem;
        color: var(--mp-muted);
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
    .mp-mobile-nav a.is-active { color: var(--mp-accent, var(--mp-emerald-dark)); }
    .mp-mobile-nav a:hover { text-decoration: none; }

    /* Forms - split auth card */
    .mp-sr-only {
        position: absolute;
        width: 1px;
        height: 1px;
        padding: 0;
        margin: -1px;
        overflow: hidden;
        clip: rect(0, 0, 0, 0);
        white-space: nowrap;
        border: 0;
    }
    .mp-auth-mobile-layout {
        width: 100%;
        display: contents;
    }
    .mp-auth-mobile-hero {
        display: none;
    }
    .mp-auth-field-label {
        position: absolute;
        width: 1px;
        height: 1px;
        padding: 0;
        margin: -1px;
        overflow: hidden;
        clip: rect(0, 0, 0, 0);
        white-space: nowrap;
        border: 0;
    }
    .mp-auth-oauth-divider-mobile {
        display: none;
    }
    .mp-auth-submit-btn {
        margin-top: 0.25rem;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        font-weight: 800;
        font-size: 0.82rem;
    }
    .mp-auth-page {
        position: relative;
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 2rem 0 3rem;
        background: var(--mp-bg);
        overflow: hidden;
    }
    .mp-auth-page-inner {
        position: relative;
        z-index: 1;
        display: flex;
        justify-content: center;
    }
    .mp-auth-deco {
        position: absolute;
        pointer-events: none;
        z-index: 0;
    }
    .mp-auth-deco--circle {
        width: 140px;
        height: 140px;
        border-radius: 50%;
        background: var(--mp-emerald-light);
        opacity: 0.35;
        bottom: 12%;
        left: 8%;
    }
    .mp-auth-deco--tri {
        width: 0;
        height: 0;
        border-left: 70px solid transparent;
        border-right: 70px solid transparent;
        border-bottom: 120px solid var(--mp-emerald);
        opacity: 0.2;
        top: 8%;
        right: 10%;
        transform: rotate(12deg);
    }
    .mp-auth-card {
        position: relative;
        width: 100%;
        max-width: 920px;
        min-height: 560px;
        background: var(--mp-white);
        border-radius: 22px;
        box-shadow: 0 20px 50px rgba(8, 28, 21, 0.14);
        overflow: hidden;
    }
    .mp-auth-slide-ease {
        transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
        transition-duration: 0.65s;
    }
    @media (min-width: 768px) {
        .mp-auth-card {
            max-height: min(640px, calc(100dvh - 7rem));
        }
        .mp-auth-form-container {
            position: absolute;
            top: 0;
            height: 100%;
            width: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 2rem 2.5rem;
            overflow-x: hidden;
            overflow-y: auto;
            scrollbar-width: none;
            -ms-overflow-style: none;
            transition: transform 0.65s cubic-bezier(0.4, 0, 0.2, 1), opacity 0.65s cubic-bezier(0.4, 0, 0.2, 1);
            will-change: transform, opacity;
        }
        .mp-auth-form-container::-webkit-scrollbar {
            display: none;
            width: 0;
            height: 0;
        }
        .mp-auth-form-container--sign-up {
            align-items: flex-start;
            justify-content: flex-start;
        }
        .mp-auth-form-container--sign-up .mp-auth-card-form-inner {
            padding-bottom: 0.5rem;
        }
        .mp-auth-form-container--sign-in {
            left: 0;
            z-index: 2;
            opacity: 1;
        }
        .mp-auth-form-container--sign-up {
            left: 0;
            opacity: 0;
            z-index: 1;
            pointer-events: none;
        }
        .mp-auth-card--sign-up .mp-auth-form-container--sign-in {
            transform: translate3d(100%, 0, 0);
            opacity: 0;
            pointer-events: none;
        }
        .mp-auth-card--sign-up .mp-auth-form-container--sign-up {
            transform: translate3d(100%, 0, 0);
            opacity: 1;
            z-index: 5;
            pointer-events: auto;
        }
        .mp-auth-overlay-wrap {
            position: absolute;
            top: 0;
            left: 50%;
            width: 50%;
            height: 100%;
            overflow: hidden;
            z-index: 10;
            transition: transform 0.65s cubic-bezier(0.4, 0, 0.2, 1);
            will-change: transform;
        }
        .mp-auth-card--sign-up .mp-auth-overlay-wrap {
            transform: translate3d(-100%, 0, 0);
        }
        .mp-auth-overlay-track {
            position: relative;
            left: -100%;
            display: flex;
            width: 200%;
            height: 100%;
            background: var(--mp-emerald);
            transition: transform 0.65s cubic-bezier(0.4, 0, 0.2, 1);
            will-change: transform;
        }
        .mp-auth-card--sign-up .mp-auth-overlay-track {
            transform: translate3d(50%, 0, 0);
        }
        .mp-auth-overlay-pane {
            flex: 0 0 50%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 2.5rem 2rem;
            color: var(--mp-white);
        }
    }
    @media (max-width: 767px) {
        .mp-body--auth .mp-header,
        .mp-body--auth .mp-mobile-nav,
        .mp-body--auth .mp-footer {
            display: none;
        }
        .mp-body--auth .mp-main {
            padding-top: 0;
        }
        .mp-body--auth .mp-page-shell {
            min-height: 100dvh;
        }
        .mp-auth-page {
            padding: 0;
            align-items: stretch;
            background: var(--mp-auth-hero-bg, var(--mp-midnight));
        }
        .mp-auth-deco {
            display: none;
        }
        .mp-auth-mobile-layout {
            display: flex;
            flex-direction: column;
            min-height: 100dvh;
            width: 100%;
        }
        .mp-auth-mobile-hero {
            display: block;
            flex: 0 0 auto;
            padding: calc(env(safe-area-inset-top, 0px) + 2.25rem) 1.5rem 3.75rem;
            color: var(--mp-white);
            position: relative;
        }
        .mp-auth-mobile-hero-pane {
            display: none;
        }
        .mp-auth-mobile-hero:not(.is-register) .mp-auth-mobile-hero-pane--login,
        .mp-auth-mobile-hero.is-register .mp-auth-mobile-hero-pane--register {
            display: block;
        }
        .mp-auth-mobile-brand {
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: var(--mp-auth-hero-muted, rgba(255, 255, 255, 0.55));
            margin: 0 0 1.25rem;
        }
        .mp-auth-mobile-headline {
            font-size: clamp(2.1rem, 9vw, 2.65rem);
            font-weight: 800;
            line-height: 1.15;
            margin: 0;
            text-align: left;
            color: var(--mp-auth-hero-text, #ffffff);
        }
        .mp-auth-page-inner {
            flex: 1 1 auto;
            width: 100%;
            max-width: none;
            padding: 0;
            margin-top: -2.25rem;
        }
        .mp-auth-card {
            min-height: 0;
            display: flex;
            flex-direction: column;
            width: 100%;
            max-width: none;
            background: var(--mp-auth-sheet-bg, var(--mp-white));
            color: var(--mp-auth-sheet-text, var(--mp-slate));
            border-radius: 28px 28px 0 0;
            box-shadow: 0 -12px 44px rgba(8, 28, 21, 0.18);
        }
        .mp-auth-form-container {
            padding: 2rem 1.5rem calc(1.75rem + env(safe-area-inset-bottom, 0px));
            transition: opacity 0.35s ease, transform 0.35s ease;
        }
        .mp-auth-form-container--sign-in {
            display: block;
        }
        .mp-auth-form-container--sign-up {
            display: none;
        }
        .mp-auth-card--sign-up .mp-auth-form-container--sign-in {
            display: none;
        }
        .mp-auth-card--sign-up .mp-auth-form-container--sign-up {
            display: block;
        }
        .mp-auth-overlay-wrap {
            display: none;
        }
        .mp-auth-form-title--desktop,
        .mp-auth-form-hint--desktop {
            display: none;
        }
        .mp-auth-card-form-inner {
            max-width: none;
        }
        .mp-auth-field-label {
            position: static;
            width: auto;
            height: auto;
            margin: 0 0 0.35rem;
            padding: 0;
            overflow: visible;
            clip: auto;
            white-space: normal;
            border: 0;
            display: block;
            font-size: 0.78rem;
            font-weight: 700;
            color: var(--mp-auth-label, var(--mp-emerald-dark, var(--mp-midnight)));
        }
        .mp-field--auth {
            margin-bottom: 1.1rem;
        }
        .mp-field--auth .mp-input-icon-wrap {
            background: transparent;
            border: none;
            border-radius: 0;
            border-bottom: 1.5px solid var(--mp-auth-field-border, var(--mp-border));
            margin-bottom: 0;
            box-shadow: none;
        }
        .mp-field--auth .mp-input-icon-wrap:focus-within {
            border-bottom-color: var(--mp-auth-icon, var(--mp-emerald));
            box-shadow: none;
            background: transparent;
        }
        .mp-field--auth .mp-input-icon {
            order: 2;
            padding-left: 0.35rem;
            padding-right: 0.15rem;
            color: var(--mp-auth-icon, var(--mp-emerald));
        }
        .mp-field--auth .mp-input--auth {
            padding: 0.65rem 0 0.75rem;
            font-size: 0.95rem;
            color: var(--mp-auth-sheet-text, var(--mp-slate));
        }
        .mp-field--auth .mp-password-wrap .mp-password-toggle {
            margin-right: 0;
        }
        .mp-phone-composite--auth {
            background: transparent;
            border: none;
            border-bottom: 1.5px solid var(--mp-auth-field-border, var(--mp-border));
            border-radius: 0;
            margin-bottom: 0;
        }
        .mp-phone-composite--auth:focus-within {
            border-bottom-color: var(--mp-auth-icon, var(--mp-emerald));
            box-shadow: none;
        }
        .mp-check--auth {
            margin: 0.25rem 0 1.25rem;
            font-size: 0.85rem;
        }
        .mp-auth-submit-btn {
            margin-top: 0.5rem;
            padding-top: 0.95rem;
            padding-bottom: 0.95rem;
            border: none;
            background: var(--mp-auth-btn-bg, var(--mp-slate));
            color: var(--mp-auth-btn-text, #ffffff);
            box-shadow: 0 8px 20px rgba(8, 28, 21, 0.18);
        }
        .mp-auth-submit-btn:hover {
            background: var(--mp-auth-btn-hover-bg, var(--mp-emerald-dark, var(--mp-midnight)));
            color: var(--mp-auth-btn-text, #ffffff);
        }
        .mp-auth-oauth-divider-desktop {
            display: none;
        }
        .mp-auth-oauth-divider-mobile {
            display: inline;
        }
        .mp-auth-oauth-divider {
            margin: 1.35rem 0 0.85rem;
            font-size: 0.8rem;
            color: var(--mp-auth-sheet-muted, var(--mp-muted));
            text-align: center;
        }
        .mp-auth-switch--mobile {
            margin-top: 1.25rem;
            text-align: right;
            font-size: 0.88rem;
            color: var(--mp-auth-sheet-muted, var(--mp-muted));
        }
        .mp-auth-switch--mobile .mp-auth-link-btn {
            text-decoration: none;
            font-weight: 800;
            color: var(--mp-auth-accent-link, var(--mp-emerald-dark, var(--mp-midnight)));
        }
    }
    @media (prefers-reduced-motion: reduce) {
        .mp-auth-form-container,
        .mp-auth-overlay-wrap,
        .mp-auth-overlay-track {
            transition-duration: 0.01ms !important;
        }
    }
    .mp-auth-side-brand {
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        color: rgba(255, 255, 255, 0.55);
        margin-bottom: 1.25rem;
    }
    .mp-auth-side-title {
        font-size: clamp(1.65rem, 4vw, 2.1rem);
        font-weight: 700;
        line-height: 1.2;
        margin-bottom: 1rem;
        color: var(--mp-white);
    }
    .mp-auth-side-text {
        font-size: 0.9rem;
        line-height: 1.65;
        color: rgba(255, 255, 255, 0.72);
        margin: 0;
    }
    .mp-auth-ghost-btn {
        display: inline-block;
        margin-top: 1.75rem;
        padding: 0.7rem 2.5rem;
        border: 2px solid rgba(255, 255, 255, 0.9);
        border-radius: 999px;
        color: var(--mp-white);
        font-weight: 700;
        font-size: 0.72rem;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        text-decoration: none;
        background: transparent;
        cursor: pointer;
        font-family: inherit;
        transition: background 0.2s;
    }
    .mp-auth-ghost-btn:hover {
        background: rgba(255, 255, 255, 0.12);
        text-decoration: none;
        color: var(--mp-white);
    }
    .mp-auth-link-btn {
        border: none;
        padding: 0;
        background: none;
        color: var(--mp-accent, var(--mp-emerald-dark));
        font: inherit;
        font-weight: 700;
        cursor: pointer;
        text-decoration: underline;
    }
    .mp-auth-link-btn:hover {
        color: var(--mp-success, var(--mp-emerald));
    }
    .mp-auth-card-form-inner {
        width: 100%;
        max-width: 360px;
    }
    .mp-auth-form-title {
        font-size: clamp(1.5rem, 3.5vw, 1.85rem);
        font-weight: 700;
        color: var(--mp-success, var(--mp-emerald));
        text-align: center;
        margin-bottom: 0.35rem;
    }
    .mp-auth-form-hint {
        font-size: 0.8rem;
        color: var(--mp-muted);
        text-align: center;
        margin: 0 0 1.25rem;
        line-height: 1.5;
    }
    .mp-auth-form .mp-alert-error {
        margin-bottom: 1rem;
        font-size: 0.85rem;
    }
    .mp-input-icon-wrap {
        position: relative;
        display: flex;
        align-items: center;
        background: var(--mp-input-bg, #eef2f0);
        border-radius: 10px;
        margin-bottom: 0.75rem;
        border: 1px solid transparent;
        transition: border-color 0.15s, box-shadow 0.15s;
    }
    .mp-input-icon-wrap:focus-within {
        border-color: rgba(27, 67, 50, 0.25);
        box-shadow: 0 0 0 2px rgba(27, 67, 50, 0.12);
        background: var(--mp-white);
    }
    .mp-input-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        padding-left: 0.85rem;
        color: var(--mp-muted);
        flex-shrink: 0;
    }
    .mp-input-icon svg {
        width: 1.05rem;
        height: 1.05rem;
    }
    .mp-input--auth {
        flex: 1;
        min-width: 0;
        border: none;
        background: transparent;
        padding: 0.8rem 0.75rem 0.8rem 0.35rem;
        font-size: 0.9rem;
        color: var(--mp-slate);
    }
    .mp-input--auth:focus {
        outline: none;
        border: none;
        box-shadow: none;
        background: transparent;
    }
    .mp-input--auth::placeholder {
        color: #8a9d94;
    }
    .mp-field--auth {
        margin-bottom: 0;
    }
    .mp-field--auth .mp-field-error {
        margin: -0.35rem 0 0.65rem;
        font-size: 0.78rem;
    }
    .mp-phone-composite {
        display: flex;
        align-items: stretch;
        width: 100%;
        background: var(--mp-input-bg, #eef2f0);
        border: 1px solid var(--mp-border);
        border-radius: var(--mp-radius);
        transition: border-color 0.15s, box-shadow 0.15s, background 0.15s;
        position: relative;
    }
    .mp-phone-composite:focus-within {
        border-color: rgba(27, 67, 50, 0.35);
        box-shadow: 0 0 0 2px rgba(27, 67, 50, 0.12);
        background: var(--mp-white);
    }
    .mp-phone-composite--auth {
        border-radius: 10px;
        margin-bottom: 0.35rem;
        border-color: transparent;
        background: var(--mp-input-bg, #eef2f0);
    }
    .mp-phone-composite--auth:focus-within {
        border-color: rgba(27, 67, 50, 0.25);
    }
    .mp-phone-input-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        padding-left: 0.85rem;
        color: var(--mp-muted);
        flex-shrink: 0;
    }
    .mp-phone-country-picker {
        position: relative;
        flex: 0 0 auto;
        min-width: 0;
    }
    .mp-phone-country-trigger {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.35rem;
        height: 100%;
        min-width: 6.5rem;
        max-width: 9.5rem;
        font: inherit;
        font-size: 0.82rem;
        padding: 0.55rem 0.5rem 0.55rem 0.65rem;
        cursor: pointer;
        text-align: left;
        border: none;
        border-right: 1px solid var(--mp-border);
        border-radius: var(--mp-radius) 0 0 var(--mp-radius);
        background: transparent;
        color: var(--mp-slate);
    }
    .mp-phone-composite--auth .mp-phone-country-trigger {
        border-radius: 0;
        min-width: 6.25rem;
    }
    .mp-phone-country-trigger-label {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        overflow: hidden;
        min-width: 0;
    }
    .mp-country-flag-img {
        width: 20px;
        height: 15px;
        object-fit: cover;
        border-radius: 2px;
        flex-shrink: 0;
        display: block;
        box-shadow: 0 0 0 1px rgba(0, 0, 0, 0.12);
        background: var(--mp-input-bg, #eef2f0);
    }
    .mp-phone-country-dial {
        font-weight: 600;
        white-space: nowrap;
    }
    .mp-phone-country-option-label {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        text-align: left;
        width: 100%;
    }
    .mp-phone-country-option-text {
        flex: 1;
        min-width: 0;
    }
    .mp-phone-country-trigger-caret {
        font-size: 0.65rem;
        color: var(--mp-muted);
        flex-shrink: 0;
    }
    .mp-phone-national-input {
        flex: 1;
        min-width: 0;
        border: none;
        background: transparent;
        font: inherit;
        font-size: 0.9rem;
        padding: 0.55rem 0.85rem;
        color: var(--mp-slate);
    }
    .mp-phone-national-input:focus {
        outline: none;
    }
    .mp-phone-national-input::placeholder {
        color: var(--mp-muted);
        opacity: 0.85;
    }
    .mp-phone-country-panel {
        position: absolute;
        z-index: 120;
        top: calc(100% + 4px);
        left: 0;
        min-width: min(20rem, 92vw);
        background: var(--mp-white);
        border: 1px solid var(--mp-border);
        border-radius: var(--mp-radius);
        box-shadow: var(--mp-shadow-md);
        padding: 0.35rem;
    }
    .mp-phone-country-search {
        width: 100%;
        margin-bottom: 0.35rem;
        font-size: 0.82rem;
        padding: 0.45rem 0.55rem;
    }
    .mp-phone-country-list {
        list-style: none;
        margin: 0;
        padding: 0;
        max-height: 220px;
        overflow: auto;
    }
    .mp-phone-country-option {
        display: block;
        width: 100%;
        border: none;
        background: transparent;
        text-align: left;
        padding: 0.45rem 0.5rem;
        font-size: 0.8rem;
        cursor: pointer;
        border-radius: 4px;
        color: var(--mp-slate);
    }
    .mp-phone-country-option:hover,
    .mp-phone-country-option[aria-selected="true"] {
        background: rgba(27, 67, 50, 0.08);
        color: var(--mp-text-strong, var(--mp-midnight));
    }
    .mp-phone-country-empty {
        padding: 0.5rem;
        font-size: 0.8rem;
        color: var(--mp-muted);
    }
    .mp-phone-field-hint {
        font-size: 0.75rem;
        color: var(--mp-muted);
        margin: 0.25rem 0 0.65rem;
        line-height: 1.4;
    }
    .mp-field--auth .mp-phone-field-hint {
        margin: 0 0 0.5rem;
    }
    .mp-searchable-select {
        position: relative;
        width: 100%;
    }
    .mp-searchable-select-trigger {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
        width: 100%;
        font: inherit;
        font-size: 0.9rem;
        text-align: left;
        padding: 0.55rem 0.85rem;
        cursor: pointer;
        border: 1px solid var(--mp-border);
        border-radius: var(--mp-radius);
        background: var(--mp-white);
        color: var(--mp-slate);
    }
    .mp-searchable-select-trigger:focus-visible {
        outline: 2px solid var(--mp-primary, #1b4332);
        outline-offset: 1px;
    }
    .mp-searchable-select-trigger-label {
        flex: 1;
        min-width: 0;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .mp-searchable-select-trigger-label.is-placeholder {
        color: var(--mp-muted);
    }
    .mp-searchable-select-trigger-caret {
        font-size: 0.65rem;
        color: var(--mp-muted);
        flex-shrink: 0;
    }
    .mp-searchable-select-panel {
        position: absolute;
        z-index: 120;
        top: calc(100% + 4px);
        left: 0;
        right: 0;
        background: var(--mp-white);
        border: 1px solid var(--mp-border);
        border-radius: var(--mp-radius);
        box-shadow: var(--mp-shadow-md);
        padding: 0.35rem;
    }
    .mp-searchable-select-search {
        width: 100%;
        margin-bottom: 0.35rem;
        font-size: 0.82rem;
        padding: 0.45rem 0.55rem;
    }
    .mp-searchable-select-list {
        list-style: none;
        margin: 0;
        padding: 0;
        max-height: 240px;
        overflow: auto;
    }
    .mp-searchable-select-option {
        display: block;
        width: 100%;
        border: none;
        background: transparent;
        text-align: left;
        padding: 0.45rem 0.55rem;
        font-size: 0.85rem;
        cursor: pointer;
        border-radius: 4px;
        color: var(--mp-slate);
    }
    .mp-searchable-select-option:hover,
    .mp-searchable-select-option[aria-selected="true"] {
        background: rgba(27, 67, 50, 0.08);
        color: var(--mp-text-strong, var(--mp-midnight));
    }
    .mp-searchable-select-empty {
        padding: 0.5rem;
        font-size: 0.8rem;
        color: var(--mp-muted);
    }
    .mp-password-wrap {
        position: relative;
        display: flex;
        align-items: center;
    }
    .mp-password-wrap .mp-password-input {
        padding-right: 2.75rem;
        width: 100%;
    }
    .mp-password-toggle {
        position: absolute;
        top: 50%;
        right: 0.35rem;
        transform: translateY(-50%);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 2.25rem;
        height: 2.25rem;
        padding: 0;
        border: none;
        border-radius: var(--mp-radius);
        background: transparent;
        color: var(--mp-muted);
        cursor: pointer;
        transition: color 0.15s, background 0.15s;
        z-index: 1;
    }
    .mp-password-toggle:hover {
        color: var(--mp-emerald);
        background: rgba(27, 67, 50, 0.06);
    }
    .mp-password-toggle:focus-visible {
        outline: 2px solid rgba(27, 67, 50, 0.35);
        outline-offset: 2px;
    }
    .mp-password-toggle svg {
        width: 1.15rem;
        height: 1.15rem;
    }
    .mp-check--auth {
        justify-content: center;
        margin: 0.25rem 0 1rem;
        font-size: 0.82rem;
    }
    .mp-btn-pill {
        border-radius: 999px;
        padding: 0.85rem 1.5rem;
        font-weight: 700;
        font-size: 0.78rem;
        letter-spacing: 0.08em;
        text-transform: uppercase;
    }
    .mp-auth-oauth {
        margin-top: 1.1rem;
    }
    .mp-auth-oauth-divider {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        margin: 0 0 1rem;
        font-size: 0.75rem;
        color: var(--mp-muted);
        text-transform: lowercase;
    }
    .mp-auth-oauth-divider::before,
    .mp-auth-oauth-divider::after {
        content: '';
        flex: 1;
        height: 1px;
        background: var(--mp-border);
    }
    .mp-auth-oauth-divider span {
        flex-shrink: 0;
    }
    .mp-btn-google {
        background: var(--mp-white);
        color: var(--mp-slate);
        border: 1px solid var(--mp-border);
        border-radius: 999px;
        padding: 0.75rem 1.25rem;
        font-weight: 700;
        font-size: 0.82rem;
        letter-spacing: 0.02em;
        text-transform: none;
        box-shadow: var(--mp-shadow);
        transition: border-color 0.15s, box-shadow 0.15s, background 0.15s;
    }
    .mp-btn-google:hover {
        text-decoration: none;
        border-color: rgba(27, 67, 50, 0.35);
        box-shadow: var(--mp-shadow-md);
        background: var(--mp-bg);
        color: var(--mp-text-strong, var(--mp-midnight));
    }
    .mp-btn-google-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .mp-auth-switch--mobile {
        display: block;
        margin-top: 1.25rem;
        font-size: 0.88rem;
        color: var(--mp-muted);
        text-align: center;
    }
    @media (min-width: 768px) {
        .mp-auth-switch--mobile {
            display: none;
        }
    }
    .mp-auth-wrap { max-width: 440px; }
    .mp-form-card {
        background: var(--mp-white);
        border: 1px solid var(--mp-border);
        border-radius: var(--mp-radius-lg);
        padding: 1.5rem;
        box-shadow: var(--mp-shadow);
        margin-top: 0;
    }
    .mp-form-card p { margin-bottom: 0.5rem; font-size: 0.95rem; }
    .mp-form-card p:last-child { margin-bottom: 0; }
    .mp-field { margin-bottom: 1rem; }
    .mp-required-mark {
        color: #b91c1c;
        font-weight: 700;
        margin-left: 0.12em;
    }
    .mp-check .mp-required-mark {
        margin-left: 0;
        margin-right: 0.2em;
    }
    .mp-field label {
        display: block;
        font-size: 0.85rem;
        font-weight: 600;
        color: var(--mp-text-strong, var(--mp-midnight));
        margin-bottom: 0.35rem;
    }
    .mp-field textarea.mp-input { min-height: 96px; resize: vertical; }
    .mp-field-error { color: #b91c1c; font-size: 0.8rem; margin-top: 0.35rem; }
    .mp-field-hint {
        font-size: 0.78rem;
        color: var(--mp-muted);
        margin-top: 0.35rem;
        line-height: 1.45;
    }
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
        background: var(--mp-bg);
        border: 1px solid var(--mp-border);
        color: var(--mp-success, var(--mp-emerald));
    }
    .mp-alert-error {
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #991b1b;
        margin-bottom: 1rem;
    }

    .mp-section.mp-inbox-shell {
        padding: 0.5rem 0;
        overflow: hidden;
    }
    body:has(.mp-inbox-shell) .mp-page-shell {
        overflow: hidden;
    }
    .mp-inbox-shell {
        --mp-inbox-viewport-h: calc(
            100dvh - var(--mp-header-h, 64px) - 0.75rem - env(safe-area-inset-top, 0px)
        );
        padding-bottom: 0;
    }
    @media (max-width: 899px) {
        .mp-inbox-shell {
            --mp-inbox-viewport-h: calc(
                100dvh - var(--mp-header-h, 64px) - var(--mp-mobile-nav-h, 58px) - 0.5rem
                - env(safe-area-inset-bottom, 0px)
            );
        }
    }
    .mp-inbox-shell-inner {
        display: grid;
        grid-template-columns: 1fr;
        gap: 0.75rem;
        max-width: 1180px;
        align-items: stretch;
        height: var(--mp-inbox-viewport-h);
        max-height: var(--mp-inbox-viewport-h);
        min-height: 0;
        overflow: hidden;
    }
    @media (min-width: 900px) {
        .mp-inbox-shell-inner {
            grid-template-columns: minmax(250px, 300px) minmax(0, 1fr);
            gap: 1rem;
        }
    }
    .mp-inbox-sidebar {
        background: var(--mp-white);
        border: 1px solid var(--mp-border);
        border-radius: var(--mp-radius-lg);
        display: flex;
        flex-direction: column;
        min-height: 0;
        height: 100%;
        max-height: 100%;
        overflow: hidden;
    }
    @media (max-width: 899px) {
        .mp-inbox-shell--show .mp-inbox-sidebar {
            display: none;
        }
        .mp-inbox-shell--show .mp-inbox-shell-inner {
            grid-template-rows: 1fr;
        }
        .mp-inbox-shell--show .mp-inbox-main {
            grid-row: 1;
        }
    }
    .mp-inbox-sidebar-head {
        padding: 0.85rem 0.9rem;
        border-bottom: 1px solid var(--mp-border);
        flex-shrink: 0;
    }
    .mp-inbox-sidebar-title {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        font-size: 1rem;
        font-weight: 800;
        color: var(--mp-text-strong, var(--mp-midnight));
        margin: 0;
    }
    .mp-inbox-sidebar-unread-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 1.15rem;
        height: 1.15rem;
        padding: 0 0.32rem;
        border-radius: 999px;
        background: #16a34a;
        color: #fff;
        font-size: 0.62rem;
        font-weight: 800;
        line-height: 1;
        letter-spacing: -0.02em;
        box-sizing: border-box;
        flex-shrink: 0;
    }
    html[data-theme='dark'] .mp-inbox-sidebar-unread-badge {
        background: #22c55e;
        color: #fff;
    }
    .mp-inbox-sidebar-item-foot {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.35rem;
        min-height: 1.15rem;
    }
    .mp-inbox-sidebar-row-unread-slot {
        display: inline-flex;
        align-items: center;
        margin-left: auto;
        flex-shrink: 0;
    }
    .mp-inbox-sidebar-list {
        display: flex;
        flex-direction: column;
        gap: 0.15rem;
        padding: 0.45rem;
        overflow-y: auto;
        flex: 1;
        min-height: 0;
    }
    .mp-inbox-sidebar-item {
        display: grid;
        gap: 0.15rem;
        padding: 0.6rem 0.65rem;
        border-radius: var(--mp-radius);
        text-decoration: none;
        color: inherit;
        border: 1px solid transparent;
    }
    .mp-inbox-sidebar-item:hover {
        text-decoration: none;
        background: var(--mp-input-bg, #eef2f0);
    }
    .mp-inbox-sidebar-item.is-active {
        background: rgba(27, 67, 50, 0.1);
        border-color: rgba(27, 67, 50, 0.2);
    }
    .mp-inbox-sidebar-item-title {
        font-size: 0.8rem;
        font-weight: 700;
        color: var(--mp-text-strong, var(--mp-midnight));
        line-height: 1.3;
    }
    .mp-inbox-sidebar-item-party,
    .mp-inbox-sidebar-item-preview {
        font-size: 0.72rem;
        color: var(--mp-muted);
        line-height: 1.35;
    }
    .mp-inbox-sidebar-item-preview {
        color: var(--mp-slate);
    }
    .mp-inbox-sidebar-item-time {
        font-size: 0.65rem;
        color: var(--mp-muted);
    }
    .mp-inbox-sidebar-empty {
        padding: 1rem 0.9rem;
        font-size: 0.85rem;
        color: var(--mp-muted);
        margin: 0;
    }
    .mp-inbox-sidebar-pagination {
        padding: 0.35rem 0.5rem 0.55rem;
        flex-shrink: 0;
    }
    .mp-inbox-main {
        display: flex;
        flex-direction: column;
        min-width: 0;
        min-height: 0;
        height: 100%;
        max-height: 100%;
        background: var(--mp-white);
        border: 1px solid var(--mp-border);
        border-radius: var(--mp-radius-lg);
        overflow: hidden;
    }
    .mp-inbox-main--empty {
        align-items: center;
        justify-content: center;
        padding: 2rem;
        display: none;
    }
    @media (min-width: 900px) {
        .mp-inbox-main--empty {
            display: flex;
        }
    }
    .mp-inbox-empty-state {
        text-align: center;
        max-width: 22rem;
    }
    .mp-inbox-empty-title {
        font-size: 1.05rem;
        font-weight: 800;
        margin: 0 0 0.35rem;
        color: var(--mp-text-strong, var(--mp-midnight));
    }
    .mp-inbox-empty-text {
        margin: 0;
        font-size: 0.88rem;
        color: var(--mp-muted);
    }
    .mp-inbox-back-link {
        display: inline-flex;
        font-size: 0.82rem;
        color: var(--mp-muted);
        padding: 0.65rem 0.85rem 0;
        text-decoration: none;
    }
    @media (min-width: 900px) {
        .mp-inbox-back-link {
            display: none;
        }
    }
    .mp-inbox-conversation-top {
        flex-shrink: 0;
        min-height: 0;
        overflow: hidden;
        border-bottom: 1px solid var(--mp-border);
        background: var(--mp-input-bg, #f8faf9);
    }
    .mp-inbox-conversation-top .mp-inbox-contact-panel {
        border-bottom: none;
    }
    .mp-inbox-conversation-top .mp-inbox-status {
        margin: 0 0.85rem 0.65rem;
        flex-shrink: 0;
    }
    .mp-inbox-contact-panel {
        padding: 0.85rem 0.95rem;
        border-bottom: 1px solid var(--mp-border);
        background: var(--mp-input-bg, #f8faf9);
        flex-shrink: 0;
    }
    .mp-inbox-contact-main {
        display: flex;
        gap: 0.75rem;
        align-items: flex-start;
    }
    .mp-inbox-contact-avatar-wrap {
        flex-shrink: 0;
    }
    .mp-inbox-contact-avatar {
        width: 3rem;
        height: 3rem;
        border-radius: 999px;
        object-fit: cover;
        display: block;
        border: 1px solid var(--mp-border);
    }
    .mp-inbox-contact-avatar--initials {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: var(--mp-emerald-dark, var(--mp-accent));
        color: #fff;
        font-size: 0.85rem;
        font-weight: 700;
    }
    .mp-inbox-contact-eyebrow {
        margin: 0;
        font-size: 0.65rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: var(--mp-muted);
    }
    .mp-inbox-contact-name {
        margin: 0.15rem 0 0;
        font-size: 1rem;
        font-weight: 800;
        color: var(--mp-text-strong, var(--mp-midnight));
        line-height: 1.25;
    }
    .mp-inbox-contact-listing {
        margin: 0.25rem 0 0;
        font-size: 0.75rem;
        color: var(--mp-muted);
    }
    .mp-inbox-contact-details {
        display: grid;
        gap: 0.35rem;
        margin: 0.75rem 0 0;
        padding: 0;
    }
    .mp-inbox-contact-details div {
        display: grid;
        grid-template-columns: 4.5rem 1fr;
        gap: 0.5rem;
        align-items: baseline;
    }
    .mp-inbox-contact-details dt {
        margin: 0;
        font-size: 0.72rem;
        font-weight: 600;
        color: var(--mp-muted);
    }
    .mp-inbox-contact-details dd {
        margin: 0;
        font-size: 0.82rem;
        word-break: break-word;
    }
    .mp-inbox-contact-note {
        margin: 0.65rem 0 0;
        font-size: 0.68rem;
        color: var(--mp-muted);
        line-height: 1.4;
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
        display: flex;
        align-items: center;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 0.35rem;
        font-size: 0.72rem;
        color: var(--mp-muted);
        margin-top: 0.45rem;
    }
    .mp-thread-bubble.is-theirs .mp-thread-meta {
        justify-content: flex-start;
    }
    .mp-thread-meta-text {
        display: inline;
    }
    .mp-thread-bubble.is-mine .mp-thread-meta {
        margin-top: 0.2rem;
        gap: 0.2rem;
        opacity: 0.85;
    }
    .mp-thread-bubble.is-mine .mp-thread-meta-text {
        font-size: 0.68rem;
        letter-spacing: 0.01em;
    }
    .mp-msg-receipt {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        color: #8696a0;
        line-height: 0;
        margin-top: 1px;
    }
    .mp-msg-receipt--read {
        color: #53bdeb;
    }
    .mp-msg-receipt--delivered,
    .mp-msg-receipt--sent {
        color: #8696a0;
    }
    .mp-msg-receipt-icon {
        display: block;
        vertical-align: middle;
    }
    .mp-inbox-sidebar-item-preview .mp-msg-receipt {
        margin-top: 0;
    }
    .mp-msg-receipt--sent .mp-msg-receipt-icon--double {
        display: none;
    }
    .mp-msg-receipt--delivered .mp-msg-receipt-icon--single,
    .mp-msg-receipt--read .mp-msg-receipt-icon--single {
        display: none;
    }
    .mp-inbox-sidebar-item-preview {
        display: flex;
        align-items: center;
        gap: 0.35rem;
        min-width: 0;
    }
    .mp-inbox-sidebar-item-preview-text {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        flex: 1;
        min-width: 0;
    }
    .mp-inbox-sidebar-item.is-typing .mp-inbox-sidebar-item-preview-text {
        font-style: italic;
        color: var(--mp-emerald-dark, var(--mp-accent));
    }
    .mp-inbox-contact-presence {
        margin: 0.2rem 0 0;
        font-size: 0.75rem;
        color: var(--mp-muted);
        display: flex;
        align-items: center;
        gap: 0.35rem;
    }
    .mp-inbox-contact-presence.is-online {
        color: #16a34a;
        font-weight: 600;
    }
    .mp-inbox-presence-dot {
        width: 0.45rem;
        height: 0.45rem;
        border-radius: 999px;
        background: currentColor;
        flex-shrink: 0;
    }
    .mp-inbox-typing-line {
        flex-shrink: 0;
        margin: 0;
        padding: 0.25rem 0.9rem 0.35rem;
        font-size: 0.76rem;
        font-style: italic;
        color: var(--mp-muted);
        background: var(--mp-bg);
        border-top: 1px solid var(--mp-border);
    }
    .mp-thread-bubble.is-listing-context {
        max-width: min(100%, 20rem);
        border: none;
        background: transparent;
        padding: 0;
        box-shadow: none;
    }
    .mp-thread-bubble.is-listing-context.is-mine {
        background: transparent;
        border: none;
    }
    .mp-thread-bubble.is-listing-context .mp-thread-meta {
        padding: 0 0.15rem;
    }
    .mp-thread-bubble.is-listing-context .mp-thread-intro-note {
        padding: 0 0.15rem;
    }
    .mp-thread-intro-note {
        margin: 0.5rem 0 0;
        font-size: 0.8rem;
        color: var(--mp-slate);
        line-height: 1.4;
    }
    .mp-thread-listing-preview {
        display: grid;
        grid-template-columns: 4.25rem 1fr;
        gap: 0.65rem;
        align-items: stretch;
        text-decoration: none;
        color: inherit;
        border: 1px solid var(--mp-border);
        border-radius: var(--mp-radius);
        overflow: hidden;
        background: var(--mp-white);
        transition: border-color 0.15s, box-shadow 0.15s;
    }
    .mp-thread-listing-preview:hover {
        text-decoration: none;
        border-color: rgba(27, 67, 50, 0.35);
        box-shadow: var(--mp-shadow);
    }
    .mp-thread-listing-preview-media {
        display: block;
        min-height: 4.25rem;
        background: var(--mp-input-bg, #f1f5f9);
    }
    .mp-thread-listing-preview-media img {
        width: 100%;
        height: 100%;
        min-height: 4.25rem;
        object-fit: cover;
        display: block;
    }
    .mp-thread-listing-preview-body {
        display: flex;
        flex-direction: column;
        gap: 0.15rem;
        padding: 0.45rem 0.55rem 0.5rem 0;
        min-width: 0;
    }
    .mp-thread-listing-preview-eyebrow {
        font-size: 0.62rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: var(--mp-muted);
    }
    .mp-thread-listing-preview-title {
        font-size: 0.78rem;
        font-weight: 700;
        color: var(--mp-text-strong, var(--mp-midnight));
        line-height: 1.35;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .mp-thread-listing-preview-price {
        font-size: 0.75rem;
        font-weight: 700;
        color: var(--mp-emerald-dark, var(--mp-accent));
    }
    .mp-thread-listing-preview-meta {
        font-size: 0.68rem;
        color: var(--mp-muted);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .mp-thread-listing-preview-link {
        font-size: 0.65rem;
        color: var(--mp-muted);
        margin-top: 0.1rem;
    }
    .mp-thread-text {
        margin: 0;
        white-space: pre-line;
        line-height: 1.45;
    }
    .mp-thread-attachments {
        display: grid;
        gap: 0.35rem;
        margin-bottom: 0.35rem;
    }
    .mp-thread-attachment-image img {
        display: block;
        max-width: min(100%, 16rem);
        border-radius: var(--mp-radius);
    }
    .mp-thread-attachment-doc {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        padding: 0.45rem 0.6rem;
        border: 1px solid var(--mp-border);
        border-radius: var(--mp-radius);
        background: var(--mp-input-bg, #f1f5f9);
        color: inherit;
        font-size: 0.78rem;
        text-decoration: none;
        max-width: 100%;
    }
    .mp-thread-attachment-doc:hover {
        text-decoration: none;
        border-color: rgba(27, 67, 50, 0.35);
    }
    .mp-thread-attachment-doc span {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .mp-inbox-main.mp-inbox-conversation {
        position: relative;
        display: flex;
        flex-direction: column;
        height: 100%;
        max-height: 100%;
        min-height: 0;
        padding-bottom: 0;
    }
    .mp-inbox-thread-scroll {
        flex: 1 1 auto;
        min-height: 0;
        overflow-x: hidden;
        overflow-y: auto;
        overscroll-behavior: contain;
        -webkit-overflow-scrolling: touch;
        padding: 0.35rem 0.85rem 0.5rem;
        scrollbar-width: none;
        -ms-overflow-style: none;
    }
    .mp-inbox-thread-scroll::-webkit-scrollbar {
        display: none;
        width: 0;
        height: 0;
    }
    .mp-inbox-compose-dock--pinned {
        flex: 0 0 auto;
        flex-shrink: 0;
        z-index: 8;
        background: var(--mp-bg);
        border-top: 1px solid var(--mp-border);
        padding: 0.55rem 0.75rem 0.65rem;
        padding-bottom: calc(0.65rem + env(safe-area-inset-bottom, 0px));
        box-shadow: 0 -4px 16px rgba(8, 28, 21, 0.05);
    }
    .mp-inbox-main .mp-thread {
        margin-top: 0;
    }
    .mp-inbox-compose {
        margin-top: 0;
    }
    .mp-listing-enquiry {
        margin-top: 1rem;
        margin-bottom: 1rem;
        max-width: 28rem;
    }
    .mp-listing-enquiry-title {
        margin: 0 0 0.55rem;
        font-size: 0.95rem;
        font-weight: 800;
        color: var(--mp-text-strong, var(--mp-midnight));
    }
    .mp-listing-enquiry .mp-field-error {
        margin-top: 0.45rem;
    }
    body.mp-share-sheet-open {
        overflow: hidden;
    }
    .mp-share-sheet {
        position: fixed;
        inset: 0;
        z-index: 1450;
        display: flex;
        align-items: flex-end;
        justify-content: center;
        padding: 0;
    }
    @media (min-width: 540px) {
        .mp-share-sheet {
            align-items: center;
            padding: 1rem;
        }
    }
    .mp-share-sheet[hidden] {
        display: none !important;
    }
    .mp-share-sheet-backdrop {
        position: absolute;
        inset: 0;
        background: rgba(8, 28, 21, 0.55);
    }
    .mp-share-sheet-panel {
        position: relative;
        width: 100%;
        max-width: 440px;
        max-height: min(88vh, 640px);
        overflow: auto;
        background: var(--mp-bg);
        border: 1px solid var(--mp-border);
        border-radius: var(--mp-radius-lg) var(--mp-radius-lg) 0 0;
        box-shadow: var(--mp-shadow-lg, 0 18px 48px rgba(0, 0, 0, 0.18));
        padding-bottom: calc(0.75rem + env(safe-area-inset-bottom, 0px));
    }
    @media (min-width: 540px) {
        .mp-share-sheet-panel {
            border-radius: var(--mp-radius-lg);
        }
    }
    .mp-share-sheet-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0.85rem 1rem;
        border-bottom: 1px solid var(--mp-border);
        position: sticky;
        top: 0;
        background: var(--mp-bg);
        z-index: 1;
    }
    .mp-share-sheet-title {
        margin: 0;
        font-size: 1.05rem;
        font-weight: 800;
    }
    .mp-share-sheet-close {
        border: none;
        background: transparent;
        font-size: 1.5rem;
        line-height: 1;
        cursor: pointer;
        color: var(--mp-muted);
    }
    .mp-share-sheet-preview {
        margin: 0;
        padding: 0.65rem 1rem 0;
        font-size: 0.82rem;
        color: var(--mp-muted);
        line-height: 1.4;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .mp-share-sheet-section {
        padding: 0.65rem 1rem 0.25rem;
    }
    .mp-share-sheet-section-label {
        margin: 0 0 0.45rem;
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        color: var(--mp-muted);
    }
    .mp-share-sheet-grid {
        display: grid;
        gap: 0.45rem;
    }
    .mp-share-sheet-grid--3 {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }
    .mp-share-sheet-grid--social {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }
    .mp-share-option {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: flex-start;
        gap: 0.35rem;
        padding: 0.65rem 0.35rem;
        border: 1px solid var(--mp-border);
        border-radius: var(--mp-radius);
        background: var(--mp-white);
        color: var(--mp-slate);
        text-decoration: none;
        font: inherit;
        cursor: pointer;
        transition: border-color 0.15s, background 0.15s;
        text-align: center;
        min-height: 4.75rem;
    }
    .mp-share-option:hover {
        border-color: rgba(27, 67, 50, 0.35);
        background: rgba(27, 67, 50, 0.04);
        color: var(--mp-text-strong, var(--mp-midnight));
        text-decoration: none;
    }
    .mp-share-option-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 2.35rem;
        height: 2.35rem;
        border-radius: 999px;
        background: var(--mp-input-bg, #eef2f0);
        color: var(--mp-accent, #1b4332);
        font-weight: 800;
        font-size: 0.95rem;
    }
    .mp-share-option-icon--wa {
        background: rgba(37, 211, 102, 0.16);
        color: #128c7e;
    }
    .mp-share-option-icon--wab {
        background: rgba(37, 211, 102, 0.22);
        color: #075e54;
    }
    .mp-share-option-icon--x {
        background: #0f1419;
        color: #fff;
        font-family: system-ui, sans-serif;
        font-size: 1rem;
    }
    .mp-share-option-icon--fb {
        background: #1877f2;
        color: #fff;
        font-family: Georgia, serif;
        font-size: 1.15rem;
    }
    .mp-share-option-icon--li {
        background: #0a66c2;
        color: #fff;
        font-size: 0.75rem;
        font-weight: 900;
    }
    .mp-share-option-icon--tg {
        background: rgba(34, 158, 217, 0.15);
        color: #229ed9;
    }
    .mp-share-option-label {
        font-size: 0.72rem;
        font-weight: 600;
        line-height: 1.25;
        color: var(--mp-slate);
    }
    .mp-share-sheet-status {
        margin: 0.5rem 1rem 0.25rem;
        font-size: 0.82rem;
        color: var(--mp-accent, #1b4332);
        font-weight: 600;
        text-align: center;
    }
    .mp-inbox-compose-preview {
        display: flex;
        flex-wrap: wrap;
        gap: 0.35rem;
        margin-bottom: 0.45rem;
    }
    .mp-inbox-compose-chip {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.25rem 0.45rem;
        border-radius: 999px;
        background: var(--mp-input-bg, #eef2f0);
        border: 1px solid var(--mp-border);
        font-size: 0.72rem;
        color: var(--mp-slate);
        max-width: 100%;
    }
    .mp-inbox-compose-chip-remove {
        border: none;
        background: transparent;
        color: var(--mp-muted);
        cursor: pointer;
        font-size: 1rem;
        line-height: 1;
        padding: 0 0.1rem;
    }
    .mp-inbox-compose-bar {
        display: flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.35rem 0.45rem;
        border-radius: 999px;
        border: 1px solid var(--mp-border);
        background: var(--mp-white);
        box-shadow: var(--mp-shadow);
    }
    .mp-inbox-compose-input {
        flex: 1;
        min-width: 0;
        border: none;
        background: transparent;
        padding: 0.55rem 0.35rem;
        font-size: 0.9rem;
        color: var(--mp-slate);
        font-family: inherit;
    }
    .mp-inbox-compose-input:focus {
        outline: none;
    }
    .mp-inbox-compose-input::placeholder {
        color: var(--mp-muted);
    }
    .mp-inbox-compose-icon-btn,
    .mp-inbox-compose-send {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 2.25rem;
        height: 2.25rem;
        padding: 0;
        border: none;
        border-radius: 999px;
        background: transparent;
        color: var(--mp-muted);
        cursor: pointer;
        flex-shrink: 0;
        transition: color 0.15s, background 0.15s, opacity 0.15s;
    }
    .mp-inbox-compose-icon-btn:hover {
        color: var(--mp-text-strong, var(--mp-midnight));
        background: var(--mp-input-bg, #eef2f0);
    }
    .mp-inbox-compose-send {
        background: var(--mp-emerald-dark, var(--mp-accent));
        color: #fff;
    }
    .mp-inbox-compose-send:disabled {
        opacity: 0.35;
        cursor: default;
        background: var(--mp-muted);
        color: var(--mp-white);
    }
    .mp-inbox-compose-send:not(:disabled):hover {
        filter: brightness(1.05);
    }
    .mp-inbox-compose-icon-btn svg,
    .mp-inbox-compose-send svg {
        width: 1.15rem;
        height: 1.15rem;
    }
    .mp-inbox-compose-attach-wrap {
        position: relative;
        flex-shrink: 0;
    }
    .mp-inbox-attach-menu {
        position: absolute;
        left: 0;
        bottom: calc(100% + 0.45rem);
        z-index: 30;
        min-width: 11rem;
        padding: 0.35rem;
        border-radius: var(--mp-radius-lg);
        border: 1px solid var(--mp-border);
        background: var(--mp-white);
        box-shadow: var(--mp-shadow-md);
    }
    .mp-inbox-attach-menu-item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        width: 100%;
        border: none;
        background: transparent;
        padding: 0.5rem 0.55rem;
        border-radius: var(--mp-radius);
        font-size: 0.82rem;
        color: var(--mp-slate);
        cursor: pointer;
        text-align: left;
    }
    .mp-inbox-attach-menu-item:hover {
        background: var(--mp-input-bg, #eef2f0);
    }
    .mp-inbox-attach-menu-item svg {
        width: 1rem;
        height: 1rem;
        flex-shrink: 0;
    }

    .mp-products-page.mp-section {
        padding: 1rem 0 1.5rem;
    }
    @media (min-width: 900px) {
        .mp-products-page.mp-section {
            padding: 2rem 0;
        }
    }
    .mp-products-container {
        padding-left: 1rem;
        padding-right: 1rem;
    }
    @media (min-width: 900px) {
        .mp-products-container {
            padding-left: 1.25rem;
            padding-right: 1.25rem;
        }
    }
    .mp-products-page-head {
        margin-bottom: 0.75rem;
    }
    @media (min-width: 900px) {
        .mp-products-page-head {
            margin-bottom: 1rem;
        }
    }
    .mp-products-page .mp-page-title {
        font-size: 1.35rem;
        margin-bottom: 0.2rem;
    }
    @media (min-width: 900px) {
        .mp-products-page .mp-page-title {
            font-size: clamp(1.4rem, 3vw, 1.85rem);
            margin-bottom: 0.35rem;
        }
    }
    .mp-products-breadcrumb {
        margin-bottom: 0;
        font-size: 0.75rem;
        line-height: 1.35;
    }
    .mp-products-breadcrumb-current {
        color: var(--mp-text-strong, var(--mp-midnight));
        font-weight: 600;
    }

    .mp-products-layout {
        display: grid;
        grid-template-columns: 1fr;
        gap: 0.85rem;
        align-items: start;
    }
    @media (min-width: 900px) {
        .mp-products-layout {
            grid-template-columns: 220px 1fr;
            gap: 1.75rem;
        }
        .mp-products-main {
            grid-column: 2;
            grid-row: 1;
        }
        .mp-products-sidebar {
            grid-column: 1;
            grid-row: 1;
        }
    }
    .mp-products-main {
        position: relative;
        z-index: 1;
        min-width: 0;
    }
    .mp-products-sidebar {
        background: var(--mp-white);
        border: 1px solid var(--mp-border);
        border-radius: var(--mp-radius-lg);
        padding: 1rem 0.85rem;
        position: sticky;
        top: calc(var(--mp-header-h, 64px) + 1rem);
        z-index: 20;
        align-self: start;
    }
    @media (min-width: 900px) {
        .mp-products-sidebar {
            overflow: visible;
            max-height: none;
        }
    }
    .mp-products-sidebar-title {
        font-size: 0.78rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: var(--mp-muted);
        margin: 0 0.5rem 0.65rem;
    }
    .mp-products-category-list {
        display: flex;
        flex-direction: column;
        gap: 0.15rem;
    }
    @media (max-width: 899px) {
        .mp-products-sidebar--desktop {
            display: none !important;
        }
    }
    .mp-products-category-link {
        display: flex;
        align-items: center;
        gap: 0.45rem;
        padding: 0.45rem 0.55rem;
        border-radius: var(--mp-radius);
        color: var(--mp-slate);
        font-size: 0.68rem;
        font-weight: 400;
        text-decoration: none;
        line-height: 1.35;
    }
    .mp-products-category-link:hover {
        text-decoration: none;
        background: var(--mp-bg);
        color: var(--mp-text-strong, var(--mp-midnight));
    }
    .mp-products-category-link.is-active {
        background: rgba(27, 67, 50, 0.1);
        color: var(--mp-emerald-dark, var(--mp-accent));
        font-weight: 400;
    }
    .mp-products-category-icon {
        width: 1rem;
        height: 1rem;
        flex-shrink: 0;
        color: var(--mp-muted);
    }
    .mp-products-category-link.is-active .mp-products-category-icon {
        color: var(--mp-emerald-dark, var(--mp-accent));
    }
    .mp-products-category-label {
        flex: 1;
        min-width: 0;
    }
    .mp-products-category-meta {
        margin-left: auto;
        display: inline-flex;
        align-items: center;
        gap: 0.2rem;
        flex-shrink: 0;
    }
    .mp-products-category-count {
        font-size: 0.62rem;
        font-weight: 400;
        color: var(--mp-muted);
    }
    .mp-products-category-chevron {
        font-size: 0.85rem;
        line-height: 1;
        color: var(--mp-muted);
        opacity: 0.85;
    }
    .mp-products-category-item {
        position: relative;
    }
    .mp-products-category-item.has-children:hover,
    .mp-products-category-item.has-children:focus-within,
    .mp-products-category-flyout-item.has-children:hover,
    .mp-products-category-flyout-item.has-children:focus-within {
        z-index: 30;
    }
    .mp-products-category-flyout {
        display: none;
        position: absolute;
        left: calc(100% - 1px);
        top: 0;
        min-width: 11.5rem;
        max-width: 16rem;
        margin-left: 0;
        padding: 0.35rem 0.35rem 0.35rem 0.5rem;
        background: var(--mp-white);
        border: 1px solid var(--mp-border);
        border-radius: var(--mp-radius-lg);
        box-shadow: 0 12px 32px rgba(15, 23, 42, 0.16);
        z-index: 50;
        overflow: visible;
    }
    @media (min-width: 900px) {
        .mp-products-category-flyout {
            max-height: none;
        }
    }
    .mp-products-category-item.has-children > .mp-products-category-flyout::before,
    .mp-products-category-flyout-item.has-children > .mp-products-category-flyout::before {
        content: '';
        position: absolute;
        top: 0;
        right: 100%;
        width: 0.65rem;
        height: 100%;
    }
    .mp-products-category-item.has-children:hover > .mp-products-category-flyout,
    .mp-products-category-item.has-children:focus-within > .mp-products-category-flyout,
    .mp-products-category-flyout-item.has-children:hover > .mp-products-category-flyout,
    .mp-products-category-flyout-item.has-children:focus-within > .mp-products-category-flyout {
        display: block;
    }
    .mp-products-category-flyout-item {
        position: relative;
    }
    .mp-products-category-flyout-item.has-children:hover,
    .mp-products-category-flyout-item.has-children:focus-within {
        z-index: 40;
    }
    .mp-products-category-flyout-item.has-children:hover > .mp-products-category-flyout,
    .mp-products-category-flyout-item.has-children:focus-within > .mp-products-category-flyout {
        z-index: 60;
    }
    .mp-products-category-flyout-link {
        display: flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.4rem 0.5rem;
        border-radius: var(--mp-radius);
        color: var(--mp-slate);
        font-size: 0.66rem;
        font-weight: 400;
        text-decoration: none;
        line-height: 1.35;
    }
    .mp-products-category-flyout-link span:first-child {
        flex: 1;
        min-width: 0;
    }
    .mp-products-category-flyout-link:hover {
        text-decoration: none;
        background: var(--mp-bg);
        color: var(--mp-text-strong, var(--mp-midnight));
    }
    .mp-products-category-flyout-link.is-active {
        background: rgba(27, 67, 50, 0.1);
        color: var(--mp-emerald-dark, var(--mp-accent));
    }
    .mp-products-category-flyout .mp-products-category-chevron {
        margin-left: 0.15rem;
    }
    @media (max-width: 899px) {
        .mp-products-category-link {
            border: 1px solid var(--mp-border);
            background: var(--mp-white);
            font-size: 0.62rem;
            padding: 0.4rem 0.55rem;
        }
        .mp-products-category-link.is-active {
            border-color: var(--mp-emerald-dark, var(--mp-accent));
        }
        .mp-products-category-count {
            display: none;
        }
        .mp-products-category-item {
            flex: 0 0 auto;
        }
        .mp-products-category-chevron {
            margin-left: 0.25rem;
        }
        .mp-products-category-flyout {
            position: absolute;
            left: 0;
            top: 100%;
            margin-left: 0;
            margin-top: 0.15rem;
            min-width: 10rem;
            z-index: 50;
        }
    }

    .mp-filter-bar {
        display: grid;
        gap: 0.5rem;
        margin-bottom: 1.5rem;
    }
    .mp-products-mobile-toolbar {
        margin-bottom: 0.75rem;
    }
    @media (max-width: 899px) {
        body.mp-products-browse .mp-header,
        body.mp-products-browse .mp-mobile-nav {
            transition: transform 0.32s cubic-bezier(0.25, 0.8, 0.25, 1);
        }
        body.mp-products-browse .mp-main {
            transition: padding-top 0.32s cubic-bezier(0.25, 0.8, 0.25, 1);
        }
        body.mp-products-browse {
            transition: padding-bottom 0.32s cubic-bezier(0.25, 0.8, 0.25, 1);
        }
        body.mp-products-browse .mp-products-mobile-toolbar {
            transition: top 0.32s cubic-bezier(0.25, 0.8, 0.25, 1);
        }
        body.mp-products-browse.mp-chrome-retracted .mp-header {
            transform: translateY(-100%);
        }
        body.mp-products-browse.mp-chrome-retracted .mp-mobile-nav {
            transform: translateY(calc(100% + env(safe-area-inset-bottom, 0px)));
        }
        body.mp-products-browse.mp-chrome-retracted .mp-main {
            padding-top: 0;
        }
        body.mp-products-browse.mp-chrome-retracted {
            padding-bottom: env(safe-area-inset-bottom, 0px);
        }
        body.mp-products-browse.mp-chrome-retracted .mp-products-mobile-toolbar {
            top: env(safe-area-inset-top, 0px);
        }
        .mp-products-mobile-toolbar {
            position: sticky;
            top: calc(var(--mp-header-h, 64px) - 1px);
            z-index: 25;
            margin-left: -0.15rem;
            margin-right: -0.15rem;
            padding: 0.45rem 0.15rem 0.5rem;
            background: color-mix(in srgb, var(--mp-bg) 94%, transparent);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            border-bottom: 1px solid var(--mp-border);
        }
        .mp-products-page .mp-filter-bar--live {
            display: block;
            margin-bottom: 0;
            gap: 0;
        }
        .mp-products-toolbar-search-row {
            display: flex;
            align-items: stretch;
            gap: 0.45rem;
        }
        .mp-products-toolbar-search-row .mp-products-search {
            flex: 1 1 auto;
            min-width: 0;
            min-height: 2.55rem;
            font-size: 0.88rem;
        }
        .mp-products-filter-btn {
            flex: 0 0 auto;
            gap: 0.35rem;
            min-height: 2.55rem;
            padding-left: 0.85rem;
            padding-right: 0.85rem;
            white-space: nowrap;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .mp-products-filter-btn-icon {
            flex-shrink: 0;
        }
        .mp-products-filter-btn.is-active {
            border-color: var(--mp-emerald-dark, var(--mp-accent));
            color: var(--mp-emerald-dark, var(--mp-accent));
            font-weight: 700;
        }
        .mp-products-filter-fields-desktop {
            display: none !important;
        }
        .mp-products-page .mp-listings {
            gap: 0.5rem;
        }
        .mp-products-page .mp-empty {
            padding: 1.25rem 0.75rem;
            font-size: 0.9rem;
        }
        .mp-products-page .mp-pagination-wrap {
            margin-top: 0.75rem;
        }
    }
    @media (min-width: 900px) {
        .mp-products-mobile-toolbar {
            margin-bottom: 1.25rem;
        }
        .mp-products-filter-btn {
            display: none;
        }
        .mp-products-toolbar-search-row {
            display: flex;
            align-items: stretch;
        }
        .mp-products-toolbar-search-row .mp-products-search {
            flex: 1 1 auto;
            width: 100%;
        }
        .mp-products-filter-fields-desktop {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 0.5rem;
        }
        .mp-products-page .mp-filter-bar--live {
            display: grid;
            gap: 0.5rem;
        }
    }
    @media (min-width: 768px) and (max-width: 899px) {
        .mp-products-filter-fields-desktop {
            display: none !important;
        }
    }
    @media (min-width: 900px) {
        .mp-filter-bar {
            grid-template-columns: 1.5fr 1fr 1fr 1fr auto;
            align-items: center;
        }
    }

    .mp-products-filters-page {
        padding-top: 0.85rem;
        padding-bottom: 1.5rem;
    }
    @media (min-width: 900px) {
        [data-mp-mobile-filter-screen] {
            max-width: 480px;
            margin: 0 auto;
        }
    }
    .mp-products-filters-head {
        margin-bottom: 1rem;
    }
    .mp-products-filters-back {
        display: inline-block;
        font-size: 0.85rem;
        font-weight: 700;
        margin-bottom: 0.35rem;
        text-decoration: none;
    }
    .mp-products-filters-form .mp-field {
        margin-bottom: 0.85rem;
    }
    .mp-products-filters-actions {
        display: grid;
        gap: 0.5rem;
        margin-top: 1.25rem;
    }
    .mp-products-results--loading {
        opacity: 0.55;
        pointer-events: none;
        transition: opacity 0.15s ease;
    }

    .mp-seller-section { padding-top: 1.5rem; padding-bottom: 2.5rem; }
    .mp-seller-layout {
        display: grid;
        gap: 1.5rem;
        max-width: 1180px;
    }
    @media (min-width: 960px) {
        .mp-seller-layout {
            grid-template-columns: 240px 1fr;
            align-items: start;
        }
    }
    .mp-seller-nav {
        background: var(--mp-white);
        border: 1px solid var(--mp-border);
        border-radius: var(--mp-radius-lg);
        padding: 1.25rem;
        box-shadow: var(--mp-shadow);
    }
    .mp-seller-nav-eyebrow {
        font-size: 0.72rem;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: var(--mp-muted);
        margin-bottom: 0.35rem;
    }
    .mp-seller-nav-name {
        font-weight: 800;
        color: var(--mp-text-strong, var(--mp-midnight));
        font-size: 1.05rem;
        line-height: 1.3;
    }
    .mp-seller-nav-meta {
        font-size: 0.82rem;
        color: var(--mp-muted);
        margin-top: 0.25rem;
    }
    .mp-seller-badge {
        display: inline-block;
        margin-top: 0.65rem;
        font-size: 0.72rem;
        font-weight: 700;
        padding: 0.2rem 0.55rem;
        border-radius: 999px;
        background: #ecfdf5;
        color: var(--mp-accent, var(--mp-emerald-dark));
        border: 1px solid #bbf7d0;
    }
    .mp-seller-nav-links {
        display: grid;
        gap: 0.15rem;
        margin-top: 1.1rem;
        padding-top: 1rem;
        border-top: 1px solid var(--mp-border);
    }
    .mp-seller-nav-links a {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
        padding: 0.55rem 0.65rem;
        border-radius: var(--mp-radius);
        color: var(--mp-slate);
        text-decoration: none;
        font-size: 0.9rem;
        font-weight: 600;
    }
    .mp-seller-nav-links a:hover {
        background: var(--mp-bg);
        color: var(--mp-accent, var(--mp-emerald-dark));
        text-decoration: none;
    }
    .mp-seller-nav-links a.is-active {
        background: #ecfdf5;
        color: var(--mp-accent, var(--mp-emerald-dark));
    }
    .mp-seller-nav-badge {
        font-size: 0.72rem;
        font-weight: 800;
        background: var(--mp-emerald);
        color: #fff;
        padding: 0.1rem 0.45rem;
        border-radius: 999px;
    }
    .mp-seller-main { min-width: 0; }
    .mp-seller-header {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: flex-start;
        gap: 1rem;
        margin-bottom: 1.25rem;
    }
    .mp-seller-header-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
    }
    .mp-dashboard-stats {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 0.65rem;
        margin-bottom: 1.25rem;
    }
    @media (min-width: 640px) {
        .mp-dashboard-stats {
            grid-template-columns: repeat(3, 1fr);
        }
    }
    @media (min-width: 1024px) {
        .mp-dashboard-stats {
            grid-template-columns: repeat(3, 1fr);
        }
    }
    .mp-stat-card {
        background: var(--mp-white);
        border: 1px solid var(--mp-border);
        border-radius: var(--mp-radius-lg);
        padding: 0.85rem 1rem;
        box-shadow: var(--mp-shadow);
    }
    .mp-stat-label {
        display: block;
        font-size: 0.78rem;
        color: var(--mp-muted);
        margin-bottom: 0.25rem;
    }
    .mp-stat-value {
        font-size: 1.35rem;
        font-weight: 800;
        color: var(--mp-text-strong, var(--mp-midnight));
        line-height: 1.2;
    }
    .mp-stat-value small {
        font-size: 0.85rem;
        font-weight: 600;
        color: var(--mp-muted);
    }
    .mp-dashboard-grid {
        display: grid;
        gap: 1rem;
        margin-bottom: 1rem;
    }
    @media (min-width: 900px) {
        .mp-dashboard-grid {
            grid-template-columns: 1fr 1fr;
        }
    }
    .mp-dashboard-panel {
        background: var(--mp-white);
        border: 1px solid var(--mp-border);
        border-radius: var(--mp-radius-lg);
        padding: 1.15rem 1.25rem;
        box-shadow: var(--mp-shadow);
    }
    .mp-dashboard-panel-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 0.75rem;
        margin-bottom: 0.85rem;
    }
    .mp-dashboard-panel-head h2 {
        font-size: 1rem;
        font-weight: 800;
        color: var(--mp-text-strong, var(--mp-midnight));
        margin: 0;
    }
    .mp-dashboard-panel-head a {
        font-size: 0.85rem;
        font-weight: 600;
    }
    .mp-dashboard-list {
        list-style: none;
        padding: 0;
        margin: 0;
        display: grid;
        gap: 0.65rem;
    }
    .mp-dashboard-list li {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 0.75rem;
        padding-bottom: 0.65rem;
        border-bottom: 1px solid var(--mp-border);
    }
    .mp-dashboard-list li:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }
    .mp-dashboard-list-meta {
        display: block;
        font-size: 0.8rem;
        color: var(--mp-muted);
        margin-top: 0.2rem;
        font-weight: 400;
    }
    .mp-muted-copy {
        font-size: 0.9rem;
        color: var(--mp-muted);
        margin: 0;
    }
    .mp-dashboard-tips h2 {
        font-size: 1rem;
        font-weight: 800;
        margin-bottom: 0.65rem;
    }
    .mp-dashboard-tips-list {
        margin: 0;
        padding-left: 1.1rem;
        color: var(--mp-slate);
        font-size: 0.9rem;
        display: grid;
        gap: 0.35rem;
    }
    .mp-btn-sm {
        padding: 0.35rem 0.65rem;
        font-size: 0.8rem;
    }
    .mp-admin-dl {
        display: grid;
        grid-template-columns: minmax(8rem, 11rem) 1fr;
        gap: 0.45rem 1rem;
        margin: 0.75rem 0 0;
        font-size: 0.9rem;
    }
    .mp-admin-dl dt {
        font-weight: 700;
        color: var(--mp-muted);
    }
    .mp-admin-dl dd {
        margin: 0;
        color: var(--mp-slate);
    }
    .mp-admin-mono {
        font-size: 0.78rem;
        word-break: break-all;
    }
    .mp-admin-search-form {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
        align-items: center;
        margin-top: 0.5rem;
    }
    .mp-admin-search-form .mp-input {
        flex: 1 1 220px;
        min-width: 200px;
    }
    .mp-admin-table-wrap {
        overflow-x: auto;
    }
    .mp-admin-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.88rem;
    }
    .mp-admin-table th,
    .mp-admin-table td {
        text-align: left;
        padding: 0.55rem 0.65rem;
        border-bottom: 1px solid var(--mp-border, #e2e8f0);
        vertical-align: middle;
    }
    .mp-admin-table th {
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: var(--mp-muted);
    }
    .mp-admin-table tr.is-muted {
        opacity: 0.65;
    }
    .mp-admin-pill {
        display: inline-block;
        font-size: 0.68rem;
        font-weight: 700;
        text-transform: uppercase;
        padding: 0.12rem 0.4rem;
        border-radius: 4px;
        background: #ecfdf5;
        color: var(--mp-emerald-dark, #047857);
        margin-right: 0.25rem;
    }
    .mp-admin-pill-muted {
        background: #f1f5f9;
        color: var(--mp-muted);
    }
    .mp-admin-tag {
        display: inline-block;
        font-size: 0.75rem;
        padding: 0.2rem 0.45rem;
        margin: 0.15rem 0.35rem 0.15rem 0;
        border-radius: 6px;
        background: var(--mp-surface, #f8fafc);
        border: 1px solid var(--mp-border, #e2e8f0);
    }
    .mp-admin-field-list {
        list-style: none;
        margin: 0.75rem 0 0;
        padding: 0;
        display: grid;
        gap: 0.35rem;
        font-size: 0.85rem;
    }
    .mp-admin-field-list li {
        display: flex;
        flex-wrap: wrap;
        gap: 0.35rem 0.65rem;
        align-items: center;
    }
    .mp-admin-nav .mp-seller-badge {
        background: #1e293b;
        color: #f8fafc;
    }
    .mp-offer-badge {
        display: inline-block;
        font-size: 0.68rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        padding: 0.2rem 0.5rem;
        border-radius: 6px;
        vertical-align: middle;
    }
    .mp-offer-badge.is-product {
        background: #f1f5f9;
        color: var(--mp-slate);
    }
    .mp-offer-badge.is-service {
        background: #ecfdf5;
        color: var(--mp-accent, var(--mp-emerald-dark));
        border: 1px solid #bbf7d0;
    }
    .mp-listing-filters {
        display: flex;
        flex-wrap: wrap;
        gap: 0.35rem;
        margin-bottom: 1rem;
    }
    .mp-listing-filters a {
        padding: 0.4rem 0.85rem;
        border-radius: 999px;
        border: 1px solid var(--mp-border);
        font-size: 0.85rem;
        font-weight: 600;
        color: var(--mp-slate);
        text-decoration: none;
    }
    .mp-listing-filters a.is-active,
    .mp-listing-filters a:hover {
        border-color: var(--mp-emerald);
        color: var(--mp-accent, var(--mp-emerald-dark));
        background: #ecfdf5;
        text-decoration: none;
    }
    .mp-seller-listing-rows { display: grid; gap: 0.75rem; }
    .mp-seller-listing-row {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        gap: 1rem;
        align-items: center;
        padding: 1rem 1.15rem;
        background: var(--mp-white);
        border: 1px solid var(--mp-border);
        border-radius: var(--mp-radius-lg);
        box-shadow: var(--mp-shadow);
    }
    .mp-seller-listing-row-title {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.5rem;
    }
    .mp-seller-listing-row-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
    }
    .mp-icon-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 2.35rem;
        height: 2.35rem;
        padding: 0;
        border-radius: var(--mp-radius);
        border: 1px solid var(--mp-border);
        background: var(--mp-white);
        color: var(--mp-text-strong, var(--mp-midnight));
        text-decoration: none;
        transition: border-color 0.15s, color 0.15s, background 0.15s;
    }
    .mp-icon-btn:hover {
        text-decoration: none;
        border-color: var(--mp-emerald);
        color: var(--mp-accent, var(--mp-emerald-dark));
        background: #ecfdf5;
    }
    .mp-listing-image-gallery {
        display: flex;
        flex-wrap: wrap;
        gap: 0.65rem;
        margin-bottom: 0.85rem;
        padding: 0.75rem;
        border: 1px solid var(--mp-border);
        border-radius: var(--mp-radius-lg);
        background: var(--mp-input-bg, #f7f9f8);
    }
    .mp-listing-image-preview-root {
        display: contents;
    }
    .mp-listing-image-tile {
        position: relative;
        width: 100px;
        margin: 0;
        flex-shrink: 0;
    }
    .mp-listing-image-tile img {
        width: 100px;
        height: 100px;
        object-fit: cover;
        border-radius: var(--mp-radius);
        border: 1px solid var(--mp-border);
        display: block;
        background: var(--mp-white);
    }
    .mp-listing-image-tag {
        display: block;
        margin-top: 0.35rem;
        font-size: 0.68rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: var(--mp-muted);
        text-align: center;
    }
    .mp-listing-image-tile--pending .mp-listing-image-tag {
        color: var(--mp-accent, var(--mp-emerald-dark));
    }
    .mp-listing-image-remove {
        position: absolute;
        top: 4px;
        right: 4px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 1.65rem;
        height: 1.65rem;
        padding: 0;
        border: none;
        border-radius: 6px;
        background: rgba(8, 28, 21, 0.72);
        color: #fff;
        cursor: pointer;
        transition: background 0.15s;
    }
    .mp-listing-image-remove:hover {
        background: #b91c1c;
    }
    .mp-listing-image-empty {
        font-size: 0.85rem;
        color: var(--mp-muted);
        margin: 0 0 0.65rem;
        padding: 0.65rem 0.75rem;
        border: 1px dashed var(--mp-border);
        border-radius: var(--mp-radius);
        text-align: center;
    }
    .mp-file-input {
        cursor: pointer;
    }
    .mp-hidden-form {
        display: none;
    }
    .mp-autosave-status {
        margin: 0.75rem 0 0;
        text-align: right;
    }
    .mp-form-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
        margin-top: 0.5rem;
    }

    .mp-profile-header {
        margin-bottom: 1.25rem;
        position: relative;
    }
    .mp-profile-cover {
        width: 100%;
        height: auto;
        max-height: 240px;
        aspect-ratio: 16 / 9;
        border-radius: var(--mp-radius-lg);
        overflow: hidden;
        border: 1px solid var(--mp-border);
        background: var(--mp-input-bg, #e8edea);
        position: relative;
        z-index: 0;
    }
    .mp-profile-cover--banner-wide {
        aspect-ratio: 3 / 1;
        max-height: 200px;
    }
    .mp-profile-cover--banner-standard {
        aspect-ratio: 16 / 9;
        max-height: 220px;
    }
    .mp-profile-cover--banner-compact {
        aspect-ratio: 2 / 1;
        max-height: 210px;
    }
    .mp-profile-cover img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }
    .mp-profile-cover--default {
        background: linear-gradient(135deg, #1b4332 0%, #2d6a4f 50%, #081c15 100%);
    }
    .mp-profile-cover-edit-btn {
        position: absolute;
        top: 0.65rem;
        right: 0.65rem;
        z-index: 3;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 2.35rem;
        height: 2.35rem;
        border-radius: 999px;
        border: 1px solid rgba(255, 255, 255, 0.55);
        background: rgba(8, 28, 21, 0.45);
        color: #fff;
        text-decoration: none;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
        backdrop-filter: blur(6px);
        transition: background 0.15s, transform 0.15s;
    }
    .mp-profile-cover-edit-btn:hover {
        background: rgba(8, 28, 21, 0.65);
        color: #fff;
        text-decoration: none;
        transform: scale(1.03);
    }
    .mp-profile-header-body {
        display: flex;
        align-items: flex-start;
        gap: 1rem;
        margin-top: -2.5rem;
        padding: 0 0.35rem 0.5rem;
        position: relative;
        z-index: 2;
    }
    .mp-profile-avatar {
        width: 96px;
        height: 96px;
        margin-top: 0;
        border-radius: 50%;
        border: 3px solid var(--mp-bg);
        box-shadow: var(--mp-shadow-md);
        overflow: hidden;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--mp-bg);
        position: relative;
        z-index: 3;
    }
    .mp-profile-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .mp-profile-avatar--initials {
        background: #1b4332;
        color: #fff;
        font-weight: 800;
        font-size: 1.65rem;
        letter-spacing: 0.04em;
    }
    .mp-profile-header-text {
        flex: 1;
        min-width: 0;
        padding: 2.85rem 0 0.35rem 0;
        position: relative;
        z-index: 2;
    }
    .mp-profile-header-name {
        display: inline-block;
        width: auto;
        max-width: 100%;
        margin: 0;
        padding: 0.12rem 0.5rem 0.18rem;
        line-height: 1.2;
        background: var(--mp-bg);
        border-radius: 0.4rem;
        box-shadow: 0 0 0 4px var(--mp-bg);
        position: relative;
        z-index: 2;
    }
    @media (max-width: 480px) {
        .mp-profile-header-text {
            padding-top: 2.5rem;
        }
        .mp-profile-avatar {
            width: 80px;
            height: 80px;
        }
        .mp-profile-header-name {
            padding: 0.1rem 0.4rem 0.15rem;
            box-shadow: 0 0 0 3px var(--mp-bg);
        }
    }
    .mp-profile-header-subtitle {
        margin: 0.25rem 0 0;
        font-size: 0.88rem;
        color: var(--mp-muted);
    }
    .mp-account-section-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
    }
    .mp-account-section-edit {
        font-size: 0.85rem;
        font-weight: 600;
        color: var(--mp-accent, #1b4332);
        text-decoration: underline;
        text-underline-offset: 2px;
    }
    .mp-account-section-edit:hover {
        color: var(--mp-emerald-dark, #14532d);
    }
    .mp-account-section-title {
        font-size: 1.05rem;
        font-weight: 800;
        color: var(--mp-text-strong, var(--mp-midnight));
        margin-bottom: 0.65rem;
    }
    .mp-account-photos-form {
        margin-top: 1rem;
    }
    .mp-account-photo-fields {
        display: grid;
        gap: 1rem;
        margin: 1rem 0;
    }
    @media (min-width: 640px) {
        .mp-account-photo-fields {
            grid-template-columns: 1fr 1fr;
        }
    }
    .mp-account-photo-preview {
        margin-top: 0.65rem;
        width: 88px;
        height: 88px;
        border-radius: 50%;
        overflow: hidden;
        border: 1px solid var(--mp-border);
    }
    .mp-account-photo-preview img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .mp-account-photo-preview--cover {
        width: 100%;
        max-width: 280px;
        height: 72px;
        border-radius: var(--mp-radius);
    }
    .mp-shops-directory {
        list-style: none;
        display: grid;
        gap: 0.75rem;
        padding: 0;
        margin: 0;
    }
    .mp-locations-directory {
        list-style: none;
        display: grid;
        gap: 0.5rem;
        max-width: 520px;
        padding: 0;
        margin: 0;
    }
    .mp-locations-directory li {
        display: flex;
        justify-content: space-between;
        padding: 0.75rem 1rem;
        background: var(--mp-white);
        border: 1px solid var(--mp-border);
        border-radius: var(--mp-radius);
    }
    .mp-locations-directory li span:last-child {
        color: var(--mp-muted);
        font-size: 0.875rem;
    }
    .mp-shop-row {
        display: flex;
        align-items: center;
        gap: 0.85rem;
        padding: 1rem 1.25rem;
        background: var(--mp-white);
        border: 1px solid var(--mp-border);
        border-radius: var(--mp-radius-lg);
        text-decoration: none;
        color: inherit;
    }
    .mp-shop-row:hover {
        text-decoration: none;
        border-color: rgba(27, 67, 50, 0.35);
    }
    .mp-shop-row-avatar {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        flex-shrink: 0;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #1b4332;
        color: #fff;
        font-weight: 700;
        font-size: 0.9rem;
    }
    .mp-shop-row-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .mp-save-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
        margin-bottom: 0.25rem;
    }
    .mp-save-actions-form {
        margin: 0;
    }
    .mp-save-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.45rem 0.85rem;
        font-size: 0.88rem;
        font-weight: 600;
        border: 1px solid var(--mp-border);
        border-radius: 999px;
        background: var(--mp-white);
        color: var(--mp-text-strong, var(--mp-midnight));
        cursor: pointer;
        text-decoration: none;
        transition: border-color 0.15s, background 0.15s, color 0.15s;
    }
    .mp-save-btn:hover {
        border-color: rgba(27, 67, 50, 0.4);
        text-decoration: none;
    }
    .mp-save-btn.is-active {
        border-color: var(--mp-accent, #1b4332);
        background: rgba(27, 67, 50, 0.08);
        color: var(--mp-accent, #1b4332);
    }
    .mp-library-tabs {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
        margin: 1rem 0 1.25rem;
    }
    .mp-library-tabs a {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.45rem 0.9rem;
        font-size: 0.88rem;
        font-weight: 600;
        border-radius: 999px;
        border: 1px solid var(--mp-border);
        text-decoration: none;
        color: var(--mp-muted);
        background: var(--mp-white);
    }
    .mp-library-tabs a.is-active {
        border-color: var(--mp-accent, #1b4332);
        color: var(--mp-accent, #1b4332);
        background: rgba(27, 67, 50, 0.06);
    }
    .mp-library-listings .mp-library-item {
        display: flex;
        flex-direction: column;
        gap: 0.35rem;
        min-width: 0;
    }
    .mp-library-item-badge {
        font-size: 0.68rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: var(--mp-muted);
    }
    .mp-account-library-stats {
        display: flex;
        flex-wrap: wrap;
        gap: 0.75rem;
    }
    .mp-account-library-stat {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        padding: 0.65rem 1rem;
        border: 1px solid var(--mp-border);
        border-radius: var(--mp-radius);
        text-decoration: none;
        color: inherit;
        flex: 1;
        min-width: 140px;
    }
    .mp-account-library-stat:hover {
        border-color: rgba(27, 67, 50, 0.35);
        text-decoration: none;
    }
    .mp-category-cascade-levels {
        display: flex;
        flex-direction: column;
        gap: 0.85rem;
    }
    .mp-category-cascade-level label {
        display: block;
        font-size: 0.82rem;
        font-weight: 700;
        margin-bottom: 0.35rem;
        color: var(--mp-text-strong, var(--mp-midnight));
    }
    .mp-category-cascade-summary {
        margin: 0.65rem 0 0;
        font-size: 0.88rem;
        color: var(--mp-accent, #1b4332);
        font-weight: 600;
    }
    .mp-category-cascade-summary.is-error {
        color: #b42318;
    }
    .mp-category-other-detail {
        margin-top: 0.85rem;
        padding-top: 0.85rem;
        border-top: 1px dashed var(--mp-border);
    }
    .mp-dropzone {
        position: relative;
        border: 2px dashed var(--mp-border);
        border-radius: var(--mp-radius-lg);
        padding: 1.25rem 1rem;
        text-align: center;
        background: var(--mp-white);
        cursor: pointer;
        transition: border-color 0.15s, background 0.15s;
    }
    .mp-dropzone:hover,
    .mp-dropzone:focus-visible {
        border-color: rgba(27, 67, 50, 0.45);
        outline: none;
    }
    .mp-dropzone.is-dragover {
        border-color: var(--mp-accent, #1b4332);
        background: rgba(27, 67, 50, 0.06);
    }
    .mp-dropzone.is-filled {
        border-style: solid;
    }
    .mp-dropzone-input {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        opacity: 0;
        cursor: pointer;
    }
    .mp-dropzone-title {
        margin: 0;
        font-weight: 700;
        font-size: 0.92rem;
        color: var(--mp-text-strong, var(--mp-midnight));
    }
    .mp-dropzone-hint {
        margin: 0.35rem 0 0;
        font-size: 0.82rem;
        color: var(--mp-muted);
    }
    .mp-dropzone-filename {
        margin: 0.5rem 0 0;
        font-size: 0.78rem;
        color: var(--mp-accent, #1b4332);
        font-weight: 600;
    }
    .mp-dropzone--cover {
        min-height: 88px;
    }
    .mp-team-list {
        list-style: none;
        padding: 0;
        margin: 0;
        display: grid;
        gap: 0.65rem;
    }
    .mp-team-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        padding: 0.75rem 0;
        border-bottom: 1px solid var(--mp-border);
    }
    .mp-team-row:last-child {
        border-bottom: none;
    }
    .mp-team-meta {
        display: block;
        font-size: 0.82rem;
        color: var(--mp-muted);
        margin-top: 0.2rem;
    }
    .mp-team-badge {
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        padding: 0.2rem 0.5rem;
        border-radius: 999px;
        background: rgba(27, 67, 50, 0.08);
        color: var(--mp-accent, #1b4332);
    }
    .mp-team-row-actions {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        flex-wrap: wrap;
    }
    .mp-seller-workspace-switch {
        margin: 0.75rem 0 1rem;
        padding-bottom: 1rem;
        border-bottom: 1px solid var(--mp-border);
    }
    .mp-seller-workspace-switch select {
        margin-top: 0.35rem;
    }
    body.mp-crop-modal-open {
        overflow: hidden;
    }
    .mp-crop-modal {
        position: fixed;
        inset: 0;
        z-index: 1400;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 1rem;
    }
    .mp-crop-modal[hidden] {
        display: none !important;
    }
    .mp-crop-modal-backdrop {
        position: absolute;
        inset: 0;
        background: rgba(8, 28, 21, 0.55);
    }
    .mp-crop-modal-panel {
        position: relative;
        width: min(640px, 100%);
        max-height: min(92vh, 780px);
        background: var(--mp-bg);
        border-radius: var(--mp-radius-lg);
        border: 1px solid var(--mp-border);
        box-shadow: var(--mp-shadow-lg, 0 18px 48px rgba(0,0,0,0.18));
        display: flex;
        flex-direction: column;
        overflow: hidden;
    }
    .mp-crop-modal-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0.85rem 1rem;
        border-bottom: 1px solid var(--mp-border);
    }
    .mp-crop-modal-title {
        margin: 0;
        font-size: 1.05rem;
        font-weight: 800;
    }
    .mp-crop-modal-close {
        border: none;
        background: transparent;
        font-size: 1.5rem;
        line-height: 1;
        cursor: pointer;
        color: var(--mp-muted);
    }
    .mp-crop-modal-toolbar {
        padding: 0.75rem 1rem 0;
    }
    .mp-crop-aspect-options {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
    }
    .mp-crop-aspect-btn {
        border: 1px solid var(--mp-border);
        background: var(--mp-bg);
        border-radius: 999px;
        padding: 0.35rem 0.75rem;
        font-size: 0.82rem;
        font-weight: 600;
        cursor: pointer;
        color: var(--mp-text-strong, var(--mp-midnight));
    }
    .mp-crop-aspect-btn.is-active {
        border-color: var(--mp-accent, #1b4332);
        color: var(--mp-accent, #1b4332);
        background: rgba(27, 67, 50, 0.08);
    }
    .mp-crop-stage {
        padding: 1rem;
        flex: 1;
        min-height: 280px;
        max-height: 52vh;
        background: #0b1f17;
    }
    .mp-crop-stage img {
        display: block;
        max-width: 100%;
    }
    .mp-crop-modal-actions {
        display: flex;
        justify-content: flex-end;
        gap: 0.5rem;
        padding: 0.85rem 1rem;
        border-top: 1px solid var(--mp-border);
    }
</style>