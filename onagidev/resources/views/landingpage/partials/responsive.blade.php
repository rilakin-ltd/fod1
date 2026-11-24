<style>
    /* Base: prevent horizontal scroll; sticky footer */
    html {
        overflow-x: clip;
        height: 100%;
        background: var(--color-cloud, #ffffff);
    }
    body {
        overflow-x: clip;
        min-height: 100%;
        min-height: 100dvh;
        display: flex;
        flex-direction: column;
        background: var(--color-cloud, #ffffff);
    }
    #main-content {
        flex: 1 0 auto;
        background: var(--color-cloud, #ffffff);
    }
    .footer {
        flex-shrink: 0;
        margin-top: auto;
    }
    img {
        max-width: 100%;
        height: auto;
    }
    .hero-slide-bg img {
        width: 100%;
        height: 100%;
        max-width: none;
        object-fit: cover;
    }

    /* Navbar brand: short label on small screens */
    .navbar-brand-text--short { display: none; }
    .navbar-brand {
        min-width: 0;
        flex: 1;
    }
    .navbar-brand-text {
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    /* Tablet landscape / small laptop */
    @media (max-width: 1024px) {
        .section-header h2 {
            font-size: clamp(1.65rem, 4vw, 2.25rem);
        }
        .pillars-grid {
            grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
        }
        .issues-grid {
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        }
        .sectors-clusters-grid {
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        }
        .county-grid {
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
        }
        .hero-stats {
            gap: 2rem;
        }
        .navbar-links {
            gap: 1.25rem;
        }
        .navbar-links a {
            font-size: 0.8125rem;
        }
    }

    /* Tablet portrait */
    @media (max-width: 900px) {
        .navbar-links {
            display: none;
        }
    }

    @media (max-width: 768px) {
        .container {
            padding-left: 1.25rem;
            padding-right: 1.25rem;
        }
        .navbar-inner {
            padding: 0.875rem 1.25rem;
            gap: 0.75rem;
        }
        .navbar-brand {
            font-size: 0.95rem;
        }
        .navbar-brand-text--full { display: none; }
        .navbar-brand-text--short { display: inline; }

        .section {
            padding: 4rem 0;
        }
        .section-header {
            margin-bottom: 2rem;
        }
        .section-header p {
            font-size: 1rem;
        }
        .grid-2-col {
            grid-template-columns: 1fr;
            gap: 1.25rem;
        }
        .pillars-grid,
        .welfare-grid,
        .issues-grid,
        .strategy-grid,
        .sectors-clusters-grid,
        .county-grid,
        .roadmap-grid {
            grid-template-columns: 1fr;
        }

        /* Hero */
        .hero {
            min-height: 100svh;
        }
        .hero-slide {
            padding: 5.5rem 0 13.5rem;
            align-items: flex-start;
            padding-top: 6.5rem;
        }
        .hero-heading {
            font-size: clamp(1.65rem, 6.5vw, 2.35rem);
            margin-bottom: 1rem;
        }
        .hero-sub {
            font-size: 1.05rem;
            line-height: 1.65;
        }
        .hero-eyebrow {
            font-size: 0.65rem;
            letter-spacing: 0.12em;
            margin-bottom: 1.25rem;
            max-width: 100%;
        }
        .hero-indicators {
            bottom: 10.5rem;
            gap: 0.5rem;
            max-width: calc(100% - 2.5rem);
            flex-wrap: wrap;
            justify-content: center;
        }
        .hero-stats-wrap {
            padding-bottom: 1.25rem;
        }
        .hero-stats {
            gap: 0.75rem;
            padding-top: 1.25rem;
        }
        .hero-stat {
            flex: 1 1 calc(50% - 0.5rem);
            min-width: 0;
            padding: 1rem 0.75rem;
        }
        .hero-stat-value {
            font-size: 1.5rem;
        }
        .hero-stat-label {
            font-size: 0.72rem;
        }

        .vision-banner {
            padding: 2rem 1.25rem;
        }
        .info-card,
        .about-card,
        .partner-card,
        .track-card,
        .issue-card,
        .strategy-card,
        .sector-cluster-card,
        .county-card,
        .pillar-card,
        .welfare-card {
            padding: 1.5rem;
        }
        .sector-cluster-card .priority-badge {
            position: static;
            display: inline-block;
            margin-bottom: 0.75rem;
        }

        .detail-list li {
            flex-direction: column;
            gap: 0.5rem;
        }

        .page-hero {
            padding: 7.5rem 0 3rem;
        }
        .page-hero h1 {
            font-size: clamp(1.85rem, 7vw, 2.75rem);
        }
        .page-hero-intro p {
            font-size: 1rem;
        }

        .cta-section {
            padding: 4rem 0;
        }
        .cta-section h2 {
            font-size: clamp(1.5rem, 5vw, 2rem);
        }

        .footer {
            padding: 2.5rem 0 2rem;
        }

        /* Reduce motion hover shifts on touch */
        .pillar-card:hover,
        .sector-cluster-card:hover,
        .welfare-card:hover,
        .about-card:hover {
            transform: none;
        }
    }

    /* Phone */
    @media (max-width: 480px) {
        .container {
            padding-left: 1rem;
            padding-right: 1rem;
        }
        .navbar-inner {
            padding: 0.75rem 1rem;
        }
        .navbar-brand-text--full,
        .navbar-brand-text--short {
            display: none;
        }
        .navbar-brand::after {
            content: "FOD";
            font-family: var(--font-display, 'Merriweather', Georgia, serif);
            font-weight: 700;
        }

        .hero-slide {
            padding: 5.75rem 0 15rem;
        }
        .hero-heading {
            font-size: clamp(1.45rem, 7vw, 1.85rem);
        }
        .hero-sub {
            font-size: 0.975rem;
        }
        .hero-stats {
            flex-direction: column;
        }
        .hero-stat {
            flex: 1 1 auto;
            width: 100%;
        }
        .hero-indicators {
            bottom: 12rem;
        }
        .hero-indicator {
            min-width: 28px;
            min-height: 12px;
        }

        .section {
            padding: 3.25rem 0;
        }
        .section-subtitle {
            font-size: 1.15rem;
        }

        .vision-quote {
            font-size: 1.25rem;
        }

        .disclaimer {
            flex-direction: column;
        }

        .partner-card h3,
        .about-card h3 {
            font-size: 1.05rem;
        }

        .mobile-menu-panel {
            width: min(100vw, 320px);
        }
    }

    /* Large phones in landscape */
    @media (max-width: 768px) and (orientation: landscape) {
        .hero {
            min-height: auto;
        }
        .hero-slide {
            padding: 4.5rem 0 11rem;
        }
        .hero-indicators {
            bottom: 8rem;
        }
    }

    /* Respect reduced motion */
    @media (prefers-reduced-motion: reduce) {
        .hero-slide,
        .reveal,
        .hero-content .hero-eyebrow,
        .hero-content .hero-heading,
        .hero-content .hero-sub {
            transition-duration: 0.01ms !important;
            animation: none !important;
        }
    }
</style>