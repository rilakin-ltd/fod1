@php
    $marketplaceBase = config('domains.routing_enabled')
        ? rtrim(config('domains.marketplace_url'), '/')
        : url(trim(config('domains.marketplace_path_prefix', 'marketplace'), '/'));
    $marketplaceHref = $marketplaceBase;
    $marketplaceSignInHref = $marketplaceBase . '/login';
@endphp
<nav class="navbar{{ !empty($navbarScrolled) ? ' scrolled' : '' }}" id="navbar" aria-label="Main navigation" role="navigation">
    <div class="navbar-inner">
        <a href="{{ url('/') }}" class="navbar-brand">
            <span class="navbar-brand-icon" aria-hidden="true">
                <i data-lucide="shield" style="width:18px;height:18px;"></i>
            </span>
            <span class="navbar-brand-text navbar-brand-text--full">Forum for Onagi Development</span>
            <span class="navbar-brand-text navbar-brand-text--short">FOD</span>
        </a>

        <div class="navbar-links" id="navbarLinks">
            <a href="{{ url('/') }}">Home</a>
            <a href="{{ url('/about') }}">About</a>
            <a href="{{ url('/#vision') }}">Vision</a>
            <a href="{{ url('/#strategy') }}">Strategy</a>
            <a href="{{ url('/#partnership') }}">Partnership</a>
            <a href="{{ url('/#sectors') }}">Sectors</a>
            <a href="{{ url('/#counties') }}">Counties</a>
            <a href="{{ url('/#welfare') }}">Welfare</a>
            <a href="{{ $marketplaceHref }}" class="navbar-marketplace-link">Marketplace</a>
            <a href="{{ $marketplaceSignInHref }}" class="navbar-sign-in-link">Sign in</a>
            <span class="navbar-theme-in-links">@include('partials.theme-toggle')</span>
        </div>

        <div class="navbar-end">
            <span class="navbar-theme-mobile">@include('partials.theme-toggle')</span>
            <button
                type="button"
                class="navbar-toggle"
                id="navbarToggle"
                aria-label="Open menu"
                aria-expanded="false"
                aria-controls="mobileMenu"
            >
                <span class="navbar-toggle-bar"></span>
                <span class="navbar-toggle-bar"></span>
                <span class="navbar-toggle-bar"></span>
            </button>
        </div>
    </div>
</nav>

<div class="mobile-menu" id="mobileMenu" aria-hidden="true">
    <div class="mobile-menu-backdrop" id="mobileMenuBackdrop"></div>
    <div class="mobile-menu-panel" role="dialog" aria-modal="true" aria-label="Mobile navigation">
        <div class="mobile-menu-header">
            <span class="mobile-menu-title">Menu</span>
            <button type="button" class="mobile-menu-close" id="mobileMenuClose" aria-label="Close menu">
                <i data-lucide="x" style="width:22px;height:22px;"></i>
            </button>
        </div>
        <nav class="mobile-menu-links" aria-label="Mobile navigation links">
            <a href="{{ url('/') }}">Home</a>
            <a href="{{ url('/about') }}">About</a>
            <a href="{{ url('/#vision') }}">Vision</a>
            <a href="{{ url('/#strategy') }}">Strategy</a>
            <a href="{{ url('/#partnership') }}">Partnership</a>
            <a href="{{ url('/#sectors') }}">Sectors</a>
            <a href="{{ url('/#counties') }}">Counties</a>
            <a href="{{ url('/#welfare') }}">Welfare</a>
            <a href="{{ $marketplaceHref }}">Marketplace</a>
            <a href="{{ $marketplaceSignInHref }}">Sign in</a>
        </nav>
        <div class="mobile-menu-theme">
            @include('partials.theme-toggle')
        </div>
    </div>
</div>

<style>
    .navbar-end {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-left: auto;
        flex-shrink: 0;
    }
    .navbar-theme-mobile { display: inline-flex; }
    .navbar-theme-in-links { display: none; align-items: center; }
    @media (min-width: 901px) {
        .navbar-theme-mobile { display: none; }
        .navbar-theme-in-links { display: inline-flex; }
    }
    .navbar-sign-in-link {
        font-weight: 600;
    }
    .mobile-menu-theme {
        display: flex;
        justify-content: center;
        padding-top: 0.75rem;
        margin-top: 0.75rem;
        border-top: 1px solid rgba(15, 23, 42, 0.08);
    }
    html[data-theme='dark'] .mobile-menu-theme {
        border-top-color: var(--color-border);
    }
    .navbar-toggle {
        display: none;
        flex-direction: column;
        justify-content: center;
        gap: 5px;
        width: 42px;
        height: 42px;
        padding: 0;
        border: none;
        border-radius: 8px;
        background: rgba(255, 255, 255, 0.1);
        cursor: pointer;
        transition: background 0.2s;
    }
    .navbar.scrolled .navbar-toggle { background: #f1f5f9; }
    .navbar-toggle:hover { background: rgba(255, 255, 255, 0.18); }
    .navbar.scrolled .navbar-toggle:hover { background: #e2e8f0; }
    .navbar-toggle-bar {
        display: block;
        width: 20px;
        height: 2px;
        margin: 0 auto;
        background: #ffffff;
        border-radius: 2px;
        transition: transform 0.25s ease, opacity 0.25s ease;
    }
    .navbar.scrolled .navbar-toggle-bar { background: var(--color-midnight, #081C15); }
    .navbar-toggle.is-active .navbar-toggle-bar:nth-child(1) { transform: translateY(7px) rotate(45deg); }
    .navbar-toggle.is-active .navbar-toggle-bar:nth-child(2) { opacity: 0; }
    .navbar-toggle.is-active .navbar-toggle-bar:nth-child(3) { transform: translateY(-7px) rotate(-45deg); }

    .mobile-menu {
        position: fixed;
        inset: 0;
        z-index: 1100;
        pointer-events: none;
        visibility: hidden;
    }
    .mobile-menu.is-open {
        pointer-events: auto;
        visibility: visible;
    }
    .mobile-menu-backdrop {
        position: absolute;
        inset: 0;
        background: rgba(15, 23, 42, 0.55);
        opacity: 0;
        transition: opacity 0.3s ease;
    }
    .mobile-menu.is-open .mobile-menu-backdrop { opacity: 1; }
    .mobile-menu-panel {
        position: absolute;
        top: 0; right: 0;
        width: min(320px, 88vw);
        height: 100%;
        background: #ffffff;
        box-shadow: -8px 0 30px rgba(15, 23, 42, 0.15);
        transform: translateX(100%);
        transition: transform 0.3s ease;
        display: flex;
        flex-direction: column;
        padding: 1.25rem 1.5rem 2rem;
    }
    .mobile-menu.is-open .mobile-menu-panel { transform: translateX(0); }
    .mobile-menu-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 1.5rem;
        padding-bottom: 1rem;
        border-bottom: 1px solid rgba(15, 23, 42, 0.08);
    }
    .mobile-menu-title {
        font-family: var(--font-display, 'Merriweather', Georgia, serif);
        font-weight: 700;
        font-size: 1.1rem;
        color: var(--color-midnight, #081C15);
    }
    .mobile-menu-close {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 40px; height: 40px;
        border: none;
        border-radius: 8px;
        background: #f1f5f9;
        color: var(--color-midnight, #081C15);
        cursor: pointer;
    }
    .mobile-menu-links {
        display: flex;
        flex-direction: column;
        gap: 0.25rem;
        font-family: var(--font-body, 'Merriweather', Georgia, serif);
    }
    .mobile-menu-links a {
        display: block;
        padding: 0.875rem 0.75rem;
        border-radius: 8px;
        color: var(--color-text, #1B4332);
        text-decoration: none;
        font-size: 1rem;
        font-weight: 500;
        transition: background 0.2s, color 0.2s;
    }
    .mobile-menu-links a:hover,
    .mobile-menu-links a:focus {
        background: #f7f9f8;
        color: var(--color-midnight, #081C15);
    }

    @media (max-width: 900px) {
        .navbar-toggle { display: flex; }
        .navbar-links { display: none; }
    }

    body.mobile-menu-open { overflow: hidden; }
</style>

<script{!! $cspScriptAttr ?? '' !!}>
    (function () {
        const toggle = document.getElementById('navbarToggle');
        const menu = document.getElementById('mobileMenu');
        const backdrop = document.getElementById('mobileMenuBackdrop');
        const closeBtn = document.getElementById('mobileMenuClose');
        const links = menu?.querySelectorAll('.mobile-menu-links a');

        if (!toggle || !menu) return;

        const openMenu = () => {
            menu.classList.add('is-open');
            toggle.classList.add('is-active');
            toggle.setAttribute('aria-expanded', 'true');
            toggle.setAttribute('aria-label', 'Close menu');
            menu.setAttribute('aria-hidden', 'false');
            document.body.classList.add('mobile-menu-open');
        };

        const closeMenu = () => {
            menu.classList.remove('is-open');
            toggle.classList.remove('is-active');
            toggle.setAttribute('aria-expanded', 'false');
            toggle.setAttribute('aria-label', 'Open menu');
            menu.setAttribute('aria-hidden', 'true');
            document.body.classList.remove('mobile-menu-open');
        };

        toggle.addEventListener('click', () => {
            menu.classList.contains('is-open') ? closeMenu() : openMenu();
        });

        backdrop?.addEventListener('click', closeMenu);
        closeBtn?.addEventListener('click', closeMenu);
        links?.forEach((link) => link.addEventListener('click', closeMenu));

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && menu.classList.contains('is-open')) closeMenu();
        });

        window.addEventListener('resize', () => {
            if (window.innerWidth > 900 && menu.classList.contains('is-open')) closeMenu();
        });
    })();
</script>
