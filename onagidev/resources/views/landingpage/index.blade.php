<!DOCTYPE html>
<html lang="en-KE">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @include('landingpage.partials.seo-head', ['seoPage' => $seoPage ?? 'home'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <style>
        /* ── Design Tokens ── */
        :root {
            --color-midnight: #0f172a;
            --color-midnight-soft: #1e293b;
            --color-emerald: #00a859;
            --color-emerald-light: #34d399;
            --color-royal: #2d5aa0;
            --color-cyan: #00bfff;
            --color-cyan-glow: rgba(0, 191, 255, 0.15);
            --color-amber: #f59e0b;
            --color-cloud: #f8fafc;
            --color-white: #ffffff;
            --color-text: #334155;
            --color-text-muted: #64748b;
            --color-border: rgba(15, 23, 42, 0.08);
            --color-border-light: rgba(255, 255, 255, 0.1);
            --font-display: 'Plus Jakarta Sans', system-ui, sans-serif;
            --font-body: 'Inter', system-ui, sans-serif;
            --radius-sm: 8px;
            --radius-md: 14px;
            --radius-lg: 20px;
            --radius-xl: 28px;
            --shadow-sm: 0 1px 2px rgba(15, 23, 42, 0.04);
            --shadow-md: 0 8px 30px rgba(15, 23, 42, 0.08);
            --shadow-lg: 0 20px 60px rgba(15, 23, 42, 0.12);
            --shadow-glow-cyan: 0 0 40px rgba(0, 191, 255, 0.25);
            --shadow-glow-emerald: 0 0 40px rgba(0, 168, 89, 0.2);
        }

        /* ── Base ── */
        html { scroll-behavior: smooth; }
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: var(--font-body);
            background: var(--color-cloud);
            color: var(--color-text);
            line-height: 1.65;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        h1, h2, h3, h4 {
            font-family: var(--font-display);
            letter-spacing: -0.02em;
        }

        /* ── Navbar ── */
        .navbar {
            position: fixed;
            top: 0; left: 0; right: 0;
            z-index: 1000;
            transition: background 0.4s ease, box-shadow 0.4s ease, border-color 0.4s ease;
        }
        .navbar.scrolled {
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(20px) saturate(180%);
            -webkit-backdrop-filter: blur(20px) saturate(180%);
            border-bottom: 1px solid var(--color-border);
            box-shadow: var(--shadow-sm);
        }
        .navbar-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1.125rem 2rem;
            max-width: 1280px;
            margin: 0 auto;
        }
        .navbar-brand {
            font-family: var(--font-display);
            font-weight: 700;
            font-size: 1.05rem;
            color: var(--color-white);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.625rem;
            transition: color 0.3s;
        }
        .navbar.scrolled .navbar-brand { color: var(--color-midnight); }
        .navbar-brand-icon {
            width: 36px; height: 36px;
            border-radius: var(--radius-sm);
            background: var(--color-cyan);
            display: flex; align-items: center; justify-content: center;
            color: var(--color-midnight);
        }
        .navbar-links {
            display: flex;
            align-items: center;
            gap: 2.25rem;
        }
        .navbar-links a {
            color: rgba(255, 255, 255, 0.75);
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 500;
            transition: color 0.2s;
            letter-spacing: 0.01em;
        }
        .navbar.scrolled .navbar-links a { color: var(--color-text-muted); }
        .navbar-links a:hover { color: var(--color-white); }
        .navbar.scrolled .navbar-links a:hover { color: var(--color-midnight); }
        .navbar-cta {
            padding: 0.625rem 1.25rem !important;
            background: var(--color-cyan);
            color: var(--color-midnight) !important;
            border-radius: var(--radius-sm);
            font-weight: 600 !important;
            transition: background 0.2s !important;
        }
        .navbar-cta:hover {
            background: #0099cc;
            color: var(--color-midnight) !important;
        }

        /* ── Hero ── */
        .hero {
            background: var(--color-midnight);
            min-height: 100vh;
            position: relative;
            overflow: hidden;
        }
        .hero-slide {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            padding: 8rem 0 10rem;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.9s ease, visibility 0.9s ease;
            z-index: 0;
        }
        .hero-slide.active {
            opacity: 1;
            visibility: visible;
            z-index: 1;
        }
        .hero-slide-bg {
            position: absolute;
            inset: 0;
            z-index: 0;
        }
        .hero-slide-bg img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        .hero-slide-overlay {
            position: absolute;
            inset: 0;
            background: rgba(15, 23, 42, 0.72);
        }
        .hero-slide .hero-grid {
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(255,255,255,0.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.04) 1px, transparent 1px);
            background-size: 64px 64px;
            opacity: 0.35;
        }
        .hero-slide .container {
            position: relative;
            z-index: 2;
            width: 100%;
        }
        .hero-content {
            text-align: center;
            max-width: 880px;
            margin: 0 auto;
        }
        .hero-content.is-visible .hero-eyebrow,
        .hero-content.is-visible .hero-heading,
        .hero-content.is-visible .hero-sub {
            opacity: 1;
            transform: translateY(0);
        }
        .hero-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--color-emerald);
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 0.2em;
            margin-bottom: 1.75rem;
            padding: 0.5rem 1rem;
            border-radius: var(--radius-sm);
            background: rgba(0, 168, 89, 0.12);
            border: 1px solid rgba(0, 168, 89, 0.25);
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 0.6s ease 0.15s, transform 0.6s ease 0.15s;
        }
        .hero-eyebrow-dot {
            width: 6px; height: 6px;
            border-radius: 2px;
            background: var(--color-emerald);
        }
        .hero-heading {
            font-size: clamp(2.25rem, 5vw, 3.75rem);
            font-weight: 800;
            color: var(--color-white);
            line-height: 1.15;
            margin-bottom: 1.5rem;
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 0.6s ease 0.3s, transform 0.6s ease 0.3s;
        }
        .hero-sub {
            color: rgba(255, 255, 255, 0.75);
            font-size: 1.25rem;
            line-height: 1.75;
            max-width: 700px;
            margin: 0 auto;
            font-weight: 400;
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 0.6s ease 0.45s, transform 0.6s ease 0.45s;
        }
        .hero-indicators {
            position: absolute;
            bottom: 7.5rem;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 0.625rem;
            z-index: 5;
        }
        .hero-indicator {
            width: 32px;
            height: 4px;
            border-radius: 2px;
            border: none;
            background: rgba(255, 255, 255, 0.25);
            cursor: pointer;
            padding: 0;
            transition: background 0.3s ease, width 0.3s ease;
        }
        .hero-indicator.active {
            background: var(--color-cyan);
            width: 48px;
        }
        .hero-stats-wrap {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            z-index: 5;
            padding-bottom: 2.5rem;
        }
        .hero-stats {
            display: flex;
            justify-content: center;
            gap: 3rem;
            flex-wrap: wrap;
            padding-top: 2rem;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
        }
        .hero-stat {
            text-align: center;
            padding: 1.25rem 1.75rem;
            border-radius: var(--radius-sm);
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.08);
            min-width: 140px;
        }
        .hero-stat-value {
            font-family: var(--font-display);
            font-size: 1.75rem;
            font-weight: 800;
            color: var(--color-cyan);
            line-height: 1.2;
        }
        .hero-stat-value span {
            color: var(--color-cyan);
        }
        .hero-stat-label {
            font-size: 0.8rem;
            color: rgba(255, 255, 255, 0.45);
            margin-top: 0.25rem;
            font-weight: 500;
            letter-spacing: 0.02em;
        }

        /* ── Buttons ── */
        .btn-primary {
            padding: 0.9375rem 2rem;
            border-radius: 100px;
            background: linear-gradient(135deg, var(--color-cyan) 0%, #00a3d9 100%);
            color: var(--color-midnight);
            font-weight: 600;
            font-size: 0.9375rem;
            cursor: pointer;
            text-decoration: none;
            transition: transform 0.25s, box-shadow 0.25s;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            border: none;
            box-shadow: 0 4px 20px rgba(0, 191, 255, 0.4);
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(0, 191, 255, 0.5);
        }
        .btn-outline-cyan {
            padding: 0.9375rem 2rem;
            border-radius: 100px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: var(--color-white);
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            font-weight: 500;
            font-size: 0.9375rem;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.25s;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }
        .btn-outline-cyan:hover {
            border-color: rgba(255, 255, 255, 0.4);
            background: rgba(255, 255, 255, 0.1);
            transform: translateY(-2px);
        }
        .hero .btn-primary {
            border-radius: var(--radius-sm);
            background: var(--color-cyan);
            box-shadow: none;
        }
        .hero .btn-primary:hover {
            background: #0099cc;
            box-shadow: none;
            transform: none;
        }
        .hero .btn-outline-cyan {
            border-radius: var(--radius-sm);
            backdrop-filter: none;
        }
        .hero .btn-outline-cyan:hover {
            transform: none;
        }

        /* ── Section Labels ── */
        .section-label {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.15em;
            color: var(--color-emerald);
            margin-bottom: 0.875rem;
            padding: 0.375rem 0.875rem;
            border-radius: 100px;
            background: rgba(0, 168, 89, 0.08);
            border: 1px solid rgba(0, 168, 89, 0.15);
        }
        .section-label-cyan {
            color: var(--color-cyan);
            background: rgba(0, 191, 255, 0.1);
            border-color: rgba(0, 191, 255, 0.2);
        }
        .section-label::before {
            content: '';
            width: 16px; height: 2px;
            background: currentColor;
            border-radius: 2px;
        }

        /* ── Sections ── */
        .section { padding: 6.5rem 0; }
        .section-alt {
            background: linear-gradient(180deg, #f1f5f9 0%, var(--color-cloud) 100%);
        }
        .section-dark {
            background: var(--color-midnight);
            position: relative;
            overflow: hidden;
        }
        .section-dark::before {
            content: '';
            position: absolute;
            inset: 0;
            background:
                radial-gradient(ellipse 60% 50% at 0% 100%, rgba(0, 191, 255, 0.08) 0%, transparent 60%),
                radial-gradient(ellipse 50% 40% at 100% 0%, rgba(0, 168, 89, 0.06) 0%, transparent 60%);
            pointer-events: none;
        }
        .section-dark .container { position: relative; z-index: 1; }

        .section-header { margin-bottom: 3.5rem; }
        .section-header h2 {
            font-size: clamp(1.75rem, 3vw, 2.5rem);
            font-weight: 800;
            color: var(--color-midnight);
            margin-bottom: 1rem;
        }
        .section-header-dark h2 { color: var(--color-white); }
        .section-header p {
            color: var(--color-text-muted);
            max-width: 560px;
            line-height: 1.75;
            font-size: 1.05rem;
        }

        /* ── About Cards ── */
        .about-card {
            padding: 2.25rem;
            background: var(--color-white);
            border-radius: var(--radius-lg);
            border: 1px solid var(--color-border);
            box-shadow: var(--shadow-md);
            transition: transform 0.35s ease, box-shadow 0.35s ease;
            position: relative;
            overflow: hidden;
        }
        .about-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0;
            width: 4px; height: 100%;
        }
        .about-card-emerald::before { background: linear-gradient(180deg, var(--color-emerald), var(--color-emerald-light)); }
        .about-card-royal::before { background: linear-gradient(180deg, var(--color-royal), var(--color-cyan)); }
        .about-card:hover {
            transform: translateY(-6px);
            box-shadow: var(--shadow-lg);
        }
        .about-card-header {
            display: flex;
            align-items: center;
            gap: 0.875rem;
            margin-bottom: 1.125rem;
        }
        .about-card h3 {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--color-midnight);
        }
        .about-card p {
            color: var(--color-text-muted);
            line-height: 1.75;
            font-size: 0.975rem;
        }
        .about-card strong { color: var(--color-midnight); font-weight: 600; }

        .section-subtitle {
            font-family: var(--font-display);
            font-size: 1.35rem;
            font-weight: 700;
            color: var(--color-midnight);
            text-align: center;
            margin-bottom: 2.25rem;
        }

        /* ── Icon circle ── */
        .icon-circle {
            width: 52px; height: 52px;
            border-radius: var(--radius-md);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.25rem;
            flex-shrink: 0;
            transition: transform 0.3s ease;
        }
        .icon-circle-emerald { background: linear-gradient(135deg, #ecfdf5, #d1fae5); color: var(--color-emerald); }
        .icon-circle-royal   { background: linear-gradient(135deg, #eff6ff, #dbeafe); color: var(--color-royal); }
        .icon-circle-cyan    { background: linear-gradient(135deg, #ecfeff, #cffafe); color: var(--color-cyan); }
        .icon-circle-amber   { background: linear-gradient(135deg, #fffbeb, #fef3c7); color: var(--color-amber); }

        /* ── Pillar cards ── */
        .pillars-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.25rem;
        }
        .pillar-card {
            background: var(--color-white);
            border-radius: var(--radius-lg);
            padding: 2rem 1.5rem;
            text-align: center;
            border: 1px solid var(--color-border);
            transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
        }
        .pillar-card::after {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: var(--radius-lg);
            padding: 1px;
            background: linear-gradient(135deg, transparent, rgba(0, 191, 255, 0.3), transparent);
            -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            -webkit-mask-composite: xor;
            mask-composite: exclude;
            opacity: 0;
            transition: opacity 0.35s;
        }
        .pillar-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-lg);
        }
        .pillar-card:hover::after { opacity: 1; }
        .pillar-card:hover .icon-circle { transform: scale(1.08); }
        .pillar-card .icon-circle { margin: 0 auto 1.25rem; }
        .pillar-card h4 { font-weight: 700; color: var(--color-midnight); margin-bottom: 0.5rem; font-size: 1.05rem; }
        .pillar-card p  { font-size: 0.875rem; color: var(--color-text-muted); line-height: 1.65; }

        /* ── Partnership cards ── */
        .partner-card {
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid var(--color-border-light);
            border-radius: var(--radius-lg);
            padding: 2.25rem;
            backdrop-filter: blur(12px);
            transition: all 0.35s ease;
        }
        .partner-card:hover {
            background: rgba(255, 255, 255, 0.07);
            border-color: rgba(255, 255, 255, 0.18);
            transform: translateY(-4px);
        }
        .partner-card h3 { font-size: 1.2rem; font-weight: 700; margin-bottom: 0.875rem; color: #fff; }
        .partner-card p  { color: rgba(255, 255, 255, 0.55); line-height: 1.75; font-size: 0.95rem; }
        .partner-card strong { color: rgba(255, 255, 255, 0.9); font-weight: 600; }

        .transparency-note {
            background: rgba(0, 191, 255, 0.06);
            border: 1px solid rgba(0, 191, 255, 0.15);
            border-left: 3px solid var(--color-cyan);
            padding: 1.5rem 1.75rem;
            border-radius: 0 var(--radius-md) var(--radius-md) 0;
            margin-top: 2.5rem;
        }
        .transparency-note p { color: rgba(255, 255, 255, 0.55); font-size: 0.925rem; line-height: 1.7; }
        .transparency-note strong { color: var(--color-cyan); }

        /* ── Track cards ── */
        .track-card {
            background: var(--color-white);
            border-radius: var(--radius-lg);
            padding: 2.25rem;
            border: 1px solid var(--color-border);
            box-shadow: var(--shadow-md);
            transition: all 0.35s ease;
            position: relative;
            overflow: hidden;
        }
        .track-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 4px;
        }
        .track-card-royal::before  { background: linear-gradient(90deg, var(--color-royal), var(--color-cyan)); }
        .track-card-emerald::before { background: linear-gradient(90deg, var(--color-emerald), var(--color-emerald-light)); }
        .track-card:hover {
            transform: translateY(-6px);
            box-shadow: var(--shadow-lg);
        }
        .track-badge {
            display: inline-block;
            font-size: 0.7rem;
            font-weight: 700;
            padding: 0.35rem 0.875rem;
            border-radius: 100px;
            margin-bottom: 1.25rem;
            color: #fff;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }
        .track-badge-royal   { background: linear-gradient(135deg, var(--color-royal), #3b6fc4); }
        .track-badge-emerald { background: linear-gradient(135deg, var(--color-emerald), var(--color-emerald-light)); }
        .track-card h3 { font-weight: 700; color: var(--color-midnight); margin-bottom: 0.875rem; font-size: 1.15rem; }
        .track-card p  { color: var(--color-text-muted); font-size: 0.925rem; line-height: 1.75; margin-bottom: 1.25rem; }
        .track-list { list-style: none; padding: 0; }
        .track-list li {
            display: flex;
            align-items: center;
            gap: 0.625rem;
            font-size: 0.875rem;
            color: var(--color-text);
            padding: 0.4rem 0;
        }
        .track-list li i { color: var(--color-emerald); flex-shrink: 0; }

        .disclaimer {
            background: linear-gradient(135deg, #fffbeb, #fef9c3);
            border: 1px solid #fde68a;
            border-radius: var(--radius-md);
            padding: 1.25rem 1.5rem;
            display: flex;
            gap: 0.875rem;
            align-items: flex-start;
            margin-top: 2.5rem;
        }
        .disclaimer i { color: var(--color-amber); flex-shrink: 0; margin-top: 2px; }
        .disclaimer p { font-size: 0.875rem; color: #92400e; line-height: 1.65; margin: 0; }

        /* ── Sector cards ── */
        .sectors-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 1.25rem;
        }
        .sector-card {
            background: var(--color-white);
            border-radius: var(--radius-lg);
            padding: 2rem;
            border: 1px solid var(--color-border);
            transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: var(--shadow-sm);
        }
        .sector-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-lg);
            border-color: rgba(0, 191, 255, 0.2);
        }
        .sector-card:hover .icon-circle { transform: scale(1.08) rotate(-3deg); }
        .sector-card h3 { font-weight: 700; color: var(--color-midnight); margin-bottom: 0.625rem; font-size: 1.05rem; }
        .sector-card p  { font-size: 0.875rem; color: var(--color-text-muted); line-height: 1.7; }

        /* ── Vision & genesis ── */
        .vision-banner {
            text-align: center;
            padding: 2.5rem 2rem;
            background: var(--color-midnight);
            border-radius: var(--radius-lg);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }
        .vision-quote {
            font-family: var(--font-display);
            font-size: clamp(1.5rem, 3vw, 2.25rem);
            font-weight: 800;
            color: var(--color-white);
            line-height: 1.25;
            margin-bottom: 0.75rem;
        }
        .vision-caption {
            color: rgba(255, 255, 255, 0.5);
            font-size: 0.875rem;
        }
        .info-card {
            background: var(--color-white);
            border-radius: var(--radius-lg);
            padding: 2rem;
            border: 1px solid var(--color-border);
            box-shadow: var(--shadow-sm);
        }
        .info-card h3 {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--color-midnight);
            margin-bottom: 0.75rem;
        }
        .info-card p {
            color: var(--color-text-muted);
            line-height: 1.75;
            font-size: 0.95rem;
        }
        .info-card strong { color: var(--color-midnight); }

        /* ── Strategy ── */
        .issues-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.25rem;
            margin-bottom: 1rem;
        }
        .issue-card {
            background: var(--color-white);
            border-radius: var(--radius-lg);
            padding: 1.75rem;
            border: 1px solid var(--color-border);
            box-shadow: var(--shadow-sm);
        }
        .issue-card-icon {
            width: 40px; height: 40px;
            border-radius: var(--radius-sm);
            background: rgba(0, 168, 89, 0.1);
            color: var(--color-emerald);
            display: flex; align-items: center; justify-content: center;
            margin-bottom: 1rem;
        }
        .issue-card h4 {
            font-size: 1rem;
            font-weight: 700;
            color: var(--color-midnight);
            margin-bottom: 0.5rem;
        }
        .issue-card p {
            font-size: 0.9rem;
            color: var(--color-text-muted);
            line-height: 1.7;
        }
        .issue-card strong { color: var(--color-midnight); }
        .strategy-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 1.25rem;
        }
        .strategy-card {
            background: var(--color-white);
            border-radius: var(--radius-lg);
            padding: 1.75rem;
            border: 1px solid var(--color-border);
            border-top: 3px solid var(--color-cyan);
            box-shadow: var(--shadow-sm);
        }
        .strategy-card h4 {
            font-size: 1rem;
            font-weight: 700;
            color: var(--color-midnight);
            margin-bottom: 0.625rem;
        }
        .strategy-card p {
            font-size: 0.9rem;
            color: var(--color-text-muted);
            line-height: 1.7;
        }

        /* ── Sector clusters ── */
        .sectors-clusters-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 1.25rem;
        }
        .sector-cluster-card {
            background: var(--color-white);
            border-radius: var(--radius-lg);
            padding: 2rem 1.75rem;
            border: 1px solid var(--color-border);
            box-shadow: var(--shadow-sm);
            position: relative;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .sector-cluster-card:hover {
            transform: translateY(-6px);
            box-shadow: var(--shadow-md);
        }
        .sector-cluster-card h3 {
            font-weight: 700;
            color: var(--color-midnight);
            font-size: 1rem;
            margin-bottom: 0.5rem;
        }
        .sector-cluster-card p {
            font-size: 0.875rem;
            color: var(--color-text-muted);
            line-height: 1.65;
        }
        .priority-badge {
            position: absolute;
            top: 1rem; right: 1rem;
            font-size: 0.65rem;
            font-weight: 700;
            padding: 0.25rem 0.5rem;
            border-radius: var(--radius-sm);
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }
        .priority-high { background: rgba(0, 168, 89, 0.12); color: var(--color-emerald); }
        .priority-mid  { background: rgba(45, 90, 160, 0.12); color: var(--color-royal); }
        .priority-low  { background: rgba(0, 191, 255, 0.12); color: #0099cc; }
        .priority-emerging { background: #f1f5f9; color: var(--color-text-muted); }

        .highlight-box {
            background: rgba(0, 191, 255, 0.06);
            border: 1px solid rgba(0, 191, 255, 0.15);
            border-left: 3px solid var(--color-cyan);
            padding: 1.5rem 1.75rem;
            border-radius: 0 var(--radius-md) var(--radius-md) 0;
            margin-top: 2rem;
        }
        .highlight-box p {
            color: var(--color-text-muted);
            line-height: 1.75;
            font-size: 0.975rem;
            margin: 0;
        }
        .highlight-box strong { color: var(--color-midnight); }

        /* ── Counties ── */
        .county-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.25rem;
        }
        .county-card {
            background: var(--color-white);
            border-radius: var(--radius-lg);
            padding: 2rem;
            border: 1px solid var(--color-border);
            box-shadow: var(--shadow-sm);
        }
        .county-card h3 {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 1.15rem;
            font-weight: 700;
            color: var(--color-midnight);
            margin-bottom: 1.25rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid var(--color-cyan);
        }
        .county-card h4 {
            font-size: 0.8rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--color-emerald);
            margin-bottom: 0.625rem;
        }
        .county-list {
            list-style: none;
            margin-bottom: 1.5rem;
        }
        .county-list:last-child { margin-bottom: 0; }
        .county-list li {
            position: relative;
            padding-left: 1.125rem;
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
            color: var(--color-text-muted);
            line-height: 1.65;
        }
        .county-list li::before {
            content: '';
            position: absolute;
            left: 0; top: 0.55em;
            width: 6px; height: 6px;
            border-radius: 2px;
            background: var(--color-cyan);
        }
        .county-list-compact li { font-size: 0.85rem; }

        /* ── Welfare cards ── */
        .welfare-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 1.25rem;
        }
        .welfare-card {
            background: var(--color-white);
            border-radius: var(--radius-lg);
            padding: 2rem;
            border: 1px solid var(--color-border);
            transition: all 0.35s ease;
            box-shadow: var(--shadow-sm);
            position: relative;
            overflow: hidden;
        }
        .welfare-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--color-cyan), var(--color-emerald));
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.35s ease;
        }
        .welfare-card:hover::before { transform: scaleX(1); }
        .welfare-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-lg);
        }
        .welfare-card:hover .icon-circle { transform: scale(1.08); }
        .welfare-card h4 { font-weight: 700; color: var(--color-midnight); margin-bottom: 0.5rem; font-size: 1.05rem; }
        .welfare-card p  { font-size: 0.875rem; color: var(--color-text-muted); line-height: 1.7; }

        /* ── CTA ── */
        .cta-section {
            background: linear-gradient(135deg, #007a42 0%, var(--color-emerald) 40%, #00c46a 100%);
            padding: 6rem 0;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        .cta-section::before {
            content: '';
            position: absolute;
            inset: 0;
            background:
                radial-gradient(ellipse 50% 80% at 20% 50%, rgba(255,255,255,0.12) 0%, transparent 60%),
                radial-gradient(ellipse 40% 60% at 80% 50%, rgba(0,0,0,0.1) 0%, transparent 60%);
            pointer-events: none;
        }
        .cta-section .container { position: relative; z-index: 1; }
        .cta-section h2 {
            font-size: clamp(1.75rem, 3vw, 2.5rem);
            font-weight: 800;
            color: #fff;
            margin-bottom: 1rem;
        }
        .cta-section p {
            color: rgba(255, 255, 255, 0.88);
            margin-bottom: 2.25rem;
            font-size: 1.05rem;
            max-width: 520px;
            margin-left: auto;
            margin-right: auto;
            line-height: 1.75;
        }
        .btn-white {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: var(--color-white);
            color: var(--color-emerald);
            font-weight: 700;
            font-size: 0.9375rem;
            padding: 1rem 2.25rem;
            border-radius: 100px;
            text-decoration: none;
            transition: transform 0.25s, box-shadow 0.25s;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
        }
        .btn-white:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.2);
        }

        /* ── Footer ── */
        .footer {
            background: var(--color-midnight);
            padding: 3.5rem 0 2.5rem;
            border-top: 1px solid rgba(255, 255, 255, 0.06);
        }
        .footer-inner {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            gap: 1.5rem;
        }
        .footer-brand {
            display: flex;
            align-items: center;
            gap: 0.625rem;
            color: var(--color-white);
            font-family: var(--font-display);
            font-weight: 700;
            font-size: 1.1rem;
        }
        .footer-brand-icon {
            width: 32px; height: 32px;
            border-radius: 8px;
            background: linear-gradient(135deg, var(--color-cyan), var(--color-emerald));
            display: flex; align-items: center; justify-content: center;
            color: var(--color-white);
        }
        .footer-divider {
            width: 48px; height: 2px;
            background: linear-gradient(90deg, var(--color-cyan), var(--color-emerald));
            border-radius: 2px;
        }
        .footer p {
            color: rgba(255, 255, 255, 0.4);
            font-size: 0.85rem;
            line-height: 1.7;
            max-width: 600px;
        }
        .footer-legal {
            font-size: 0.8rem !important;
            color: rgba(255, 255, 255, 0.3) !important;
        }

        /* ── Animations ── */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        .animate-fade-in-up {
            opacity: 0;
            animation: fadeInUp 0.9s cubic-bezier(0.4, 0, 0.2, 1) forwards;
        }
        .animate-fade-in {
            opacity: 0;
            animation: fadeIn 1s ease-out forwards;
        }
        .delay-100 { animation-delay: 0.1s; }
        .delay-200 { animation-delay: 0.2s; }
        .delay-300 { animation-delay: 0.3s; }
        .delay-400 { animation-delay: 0.4s; }
        .delay-500 { animation-delay: 0.5s; }

        .reveal {
            opacity: 0;
            transform: translateY(40px);
            transition: opacity 0.7s cubic-bezier(0.4, 0, 0.2, 1), transform 0.7s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .reveal.active {
            opacity: 1;
            transform: translateY(0);
        }

        .skip-link {
            position: absolute;
            top: -100px;
            left: 1rem;
            z-index: 10000;
            padding: 0.75rem 1rem;
            background: var(--color-cyan);
            color: var(--color-midnight);
            font-weight: 600;
            text-decoration: none;
            border-radius: var(--radius-sm);
        }
        .skip-link:focus {
            top: 1rem;
        }

        /* ── Layout ── */
        .container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 2rem;
        }
        .grid-2-col {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
        }

        /* ── Responsive ── */
        @media (max-width: 1024px) {
            .pillars-grid { grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); }
            .welfare-grid { grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); }
            .hero-stats { gap: 2rem; }
        }

        @media (max-width: 768px) {
            .navbar-inner { padding: 1rem 1.5rem; }
            .navbar-links { display: none; }
            .hero-slide { padding: 7rem 0 11rem; }
            .hero-indicators { bottom: 8.5rem; }
            .hero-stats { gap: 1.5rem; }
            .section { padding: 5rem 0; }
            .grid-2-col { grid-template-columns: 1fr; }
            .pillars-grid, .welfare-grid { grid-template-columns: 1fr; }
            .issues-grid, .strategy-grid, .sectors-clusters-grid, .county-grid { grid-template-columns: 1fr; }
            .container { padding: 0 1.5rem; }
        }

        @media (max-width: 480px) {
            .hero-slide { padding: 6rem 0 12rem; }
            .hero-eyebrow { font-size: 0.7rem; }
            .hero-sub { font-size: 1.125rem; }
            .hero-stats { flex-direction: column; gap: 1.25rem; }
            .hero-indicators { bottom: 9.5rem; }
            .section { padding: 4rem 0; }
            .pillar-card, .sector-card, .welfare-card, .track-card, .about-card { padding: 1.75rem; }
            .cta-section { padding: 4.5rem 0; }
        }
    </style>
</head>
<body>

<a href="#main-content" class="skip-link">Skip to main content</a>

@include('landingpage.partials.navbar')

<main id="main-content">

{{-- 1. HERO --}}
@php
    $heroSlides = [
        [
            'image' => 'landingpage/imgs/brian-kungu-rmvuk5sWP7c-unsplash.jpg',
            'label' => 'The Vision',
            'heading' => 'Building a Progressive, Inclusive, and Resilient Community.',
            'body' => 'FOD is a community-led movement driving Onagi socioeconomic empowerment through strategic introspection and shared prosperity.',
        ],
        [
            'image' => 'landingpage/imgs/patrick-mcgregor-mSK1a8akc5I-unsplash.jpg',
            'label' => 'The Action',
            'heading' => 'Buy Nyanza, Build Nyanza: A Rallying Call for Economic Empowerment',
            'body' => 'We are transforming our local economy by modernizing value chains and driving sustainable wealth creation through our FOD-Rilakin partnership.',
        ],
        [
            'image' => 'landingpage/imgs/enguerrand-photography-SDvOI6ovbAI-unsplash.jpg',
            'label' => 'The Solidarity',
            'heading' => 'Solidarity for a Resilient Future',
            'body' => 'Join a community dedicated to mutual support. Our Welfare Fund and empowerment model ensure every member stands with dignity and purpose.',
        ],
        [
            'image' => 'landingpage/imgs/omar-U0mR2l1wodc-unsplash.jpg',
            'label' => 'The Innovation Approach',
            'heading' => 'Empowered by Technology',
            'body' => 'We harness this digital platform and modern ICT solutions to connect our professionals, access global market data, and drive innovation across our community and counties.',
        ],
    ];
@endphp
<section class="hero" id="heroCarousel" aria-roledescription="carousel" aria-label="Featured messages about FOD">
    @foreach($heroSlides as $index => $slide)
    <div class="hero-slide{{ $index === 0 ? ' active' : '' }}" data-slide="{{ $index }}">
        <div class="hero-slide-bg" aria-hidden="true">
            <img src="{{ asset($slide['image']) }}" alt="{{ $slide['heading'] }} — {{ $slide['label'] }}, Forum for Onagi Development" width="1920" height="1080" loading="{{ $index === 0 ? 'eager' : 'lazy' }}" @if($index === 0) fetchpriority="high" @endif>
            <div class="hero-slide-overlay"></div>
            <div class="hero-grid"></div>
        </div>
        <div class="container">
            <div class="hero-content{{ $index === 0 ? ' is-visible' : '' }}">
                <p class="hero-eyebrow">
                    <span class="hero-eyebrow-dot"></span>
                    {{ $slide['label'] }}
                </p>
                <h1 class="hero-heading">{{ $slide['heading'] }}</h1>
                <p class="hero-sub">{{ $slide['body'] }}</p>
            </div>
        </div>
    </div>
    @endforeach

    <div class="hero-indicators" aria-label="Hero slides">
        @foreach($heroSlides as $index => $slide)
        <button
            type="button"
            class="hero-indicator{{ $index === 0 ? ' active' : '' }}"
            data-slide-to="{{ $index }}"
            aria-label="Go to slide {{ $index + 1 }}: {{ $slide['label'] }}"
        ></button>
        @endforeach
    </div>

    <div class="container hero-stats-wrap">
        <div class="hero-stats">
            <div class="hero-stat">
                <div class="hero-stat-value"><span>5</span></div>
                <div class="hero-stat-label">Core Pillars</div>
            </div>
            <div class="hero-stat">
                <div class="hero-stat-value"><span>2</span></div>
                <div class="hero-stat-label">Participation Tracks</div>
            </div>
            <div class="hero-stat">
                <div class="hero-stat-value"><span>11</span></div>
                <div class="hero-stat-label">Sector Clusters</div>
            </div>
        </div>
    </div>
</section>

{{-- 2. ABOUT FOD --}}
@include('landingpage.partials.about-summary')

{{-- VISION, GENESIS & ONAGI FIRST --}}
@include('landingpage.partials.vision-genesis')

{{-- STRATEGIC CHALLENGES & RESPONSES --}}
@include('landingpage.partials.strategy-content')

{{-- 3. PARTNERSHIP --}}
<section id="partnership" class="section section-dark">
    <div class="container">
        <div class="section-header section-header-dark reveal">
            <span class="section-label section-label-cyan">The Institutional Engine</span>
            <h2>FOD &amp; Rilakin International</h2>
            <p style="color:rgba(255,255,255,0.55);">Two complementary entities working in tandem, one governing, one growing.</p>
        </div>

        <div class="grid-2-col reveal">
            <div class="partner-card">
                <div style="display:flex;align-items:center;gap:.875rem;margin-bottom:1.125rem;">
                    <div class="icon-circle icon-circle-royal">
                        <i data-lucide="landmark" style="width:22px;height:22px;"></i>
                    </div>
                    <h3 style="color:var(--color-cyan);">Forum for Onagi Development (FOD)</h3>
                </div>
                <p>Provides <strong>community governance</strong> and manages the <strong>Members' Welfare Fund</strong>. FOD is the democratic heart of the movement, setting direction, ensuring accountability, and protecting member interests.</p>
            </div>
            <div class="partner-card">
                <div style="display:flex;align-items:center;gap:.875rem;margin-bottom:1.125rem;">
                    <div class="icon-circle icon-circle-emerald">
                        <i data-lucide="rocket" style="width:22px;height:22px;"></i>
                    </div>
                    <h3 style="color:var(--color-emerald-light);">Rilakin International Ltd</h3>
                </div>
                <p>Serves as the <strong>commercial vehicle</strong> to drive investment and generate returns. Rilakin translates the community's pooled capital into real economic activity across priority sectors.</p>
            </div>
        </div>

        
    </div>
</section>

{{-- 4. DUAL-TRACK MODEL --}}
<section id="model" class="section">
    <div class="container">
        <div class="section-header reveal">
            <span class="section-label">How Participation Works</span>
            <h2>The Dual-Track Capital Model</h2>
            <p>Two clear pathways to participate, choose the level that suits your goals and capacity.</p>
        </div>

        <div class="grid-2-col reveal" style="margin-bottom:2rem;">
            <div class="track-card track-card-royal">
                <span class="track-badge track-badge-royal">Track 1</span>
                <h3>
                    <div style="display:flex;align-items:center;gap:.5rem;">
                        <i data-lucide="trending-up" style="width:20px;height:20px;color:var(--color-royal);"></i>
                        Equity Participation
                    </div>
                </h3>
                <p>For <strong>Active Full Members</strong> to acquire shares in Rilakin International Limited. Participate in the commercial growth of the movement with equity ownership.</p>
                <ul class="track-list">
                    <li><i data-lucide="check-circle" style="width:16px;height:16px;"></i> Share acquisition in Rilakin</li>
                    <li><i data-lucide="check-circle" style="width:16px;height:16px;"></i> Voting rights in commercial decisions</li>
                    <li><i data-lucide="check-circle" style="width:16px;height:16px;"></i> Dividend participation</li>
                </ul>
            </div>
            <div class="track-card track-card-emerald">
                <span class="track-badge track-badge-emerald">Track 2</span>
                <h3>
                    <div style="display:flex;align-items:center;gap:.5rem;">
                        <i data-lucide="piggy-bank" style="width:20px;height:20px;color:var(--color-emerald);"></i>
                        Subscription (Kitty)
                    </div>
                </h3>
                <p>Contribute to the <strong>Members' Kitty</strong> without equity risk. Governed by the Law of Contract Act, a safe, accessible entry point for all members.</p>
                <ul class="track-list">
                    <li><i data-lucide="check-circle" style="width:16px;height:16px;"></i> No equity risk</li>
                    <li><i data-lucide="check-circle" style="width:16px;height:16px;"></i> Access to welfare benefits</li>
                    <li><i data-lucide="check-circle" style="width:16px;height:16px;"></i> Governed by contract law</li>
                </ul>
            </div>
        </div>

        <!-- <div class="disclaimer reveal">
            <i data-lucide="alert-triangle" style="width:18px;height:18px;"></i>
            <p><strong>Compliance Disclaimer:</strong> This is not a share certificate. It confers no ownership, voting rights, or equity interest in Rilakin International Limited unless explicitly issued under Track 1 terms.</p>
        </div> -->
    </div>
</section>

{{-- 5. SECTOR CLUSTERS --}}
@include('landingpage.partials.sectors-clusters')

{{-- COUNTY OPPORTUNITIES --}}
@include('landingpage.partials.county-opportunities')

{{-- 6. WELFARE FRAMEWORK --}}
<section id="welfare" class="section">
    <div class="container">
        <div class="section-header reveal">
            <span class="section-label">Mutual Solidarity</span>
            <h2>Members' Welfare Framework</h2>
            <p>The Members' Welfare Fund is a <strong>mutual solidarity mechanism, not charity</strong>. Every contributing member is both a benefactor and a potential beneficiary.</p>
        </div>

        <div class="welfare-grid reveal">
            @foreach([
                ['dove',          'icon-circle-royal',   'Bereavement Support', 'Financial assistance during the loss of a member or immediate family.'],
                ['heart-pulse',   'icon-circle-amber',   'Serious Illness',     'Support for members facing critical medical situations.'],
                ['graduation-cap','icon-circle-emerald', 'Education Bursaries', 'Scholarships and bursaries for members\' children and dependants.'],
                ['life-buoy',     'icon-circle-cyan',    'Disaster Support',    'Emergency relief for members affected by natural or personal disasters.'],
            ] as [$icon, $iconClass, $title, $desc])
            <div class="welfare-card">
                <div class="icon-circle {{ $iconClass }}">
                    <i data-lucide="{{ $icon }}" style="width:22px;height:22px;"></i>
                </div>
                <h4>{{ $title }}</h4>
                <p>{{ $desc }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- CTA --}}
<!-- <section class="cta-section">
    <div class="container reveal">
        <h2>Ready to Join the Movement?</h2>
        <p>Be part of a community building prosperity together — one contribution at a time.</p>
        <a href="#" class="btn-white">
            <i data-lucide="users" style="width:18px;height:18px;"></i>
            Join the Movement
        </a>
    </div>
</section> -->

</main>

{{-- FOOTER --}}
@include('landingpage.partials.footer')

<script>
    lucide.createIcons();

    // Navbar scroll effect
    const navbar = document.getElementById('navbar');
    const onScroll = () => {
        navbar.classList.toggle('scrolled', window.scrollY > 60);
    };
    window.addEventListener('scroll', onScroll);
    onScroll();

    // Hero carousel
    const heroCarousel = document.getElementById('heroCarousel');
    if (heroCarousel) {
        const slides = heroCarousel.querySelectorAll('.hero-slide');
        const indicators = heroCarousel.querySelectorAll('.hero-indicator');
        const slideInterval = 6000;
        let currentSlide = 0;
        let slideTimer;

        const showSlide = (index) => {
            slides.forEach((slide, i) => {
                const isActive = i === index;
                slide.classList.toggle('active', isActive);
                const content = slide.querySelector('.hero-content');
                if (content) {
                    content.classList.toggle('is-visible', isActive);
                }
            });
            indicators.forEach((indicator, i) => {
                indicator.classList.toggle('active', i === index);
            });
            currentSlide = index;
        };

        const nextSlide = () => {
            showSlide((currentSlide + 1) % slides.length);
        };

        const startAutoplay = () => {
            clearInterval(slideTimer);
            slideTimer = setInterval(nextSlide, slideInterval);
        };

        indicators.forEach((indicator) => {
            indicator.addEventListener('click', () => {
                showSlide(Number(indicator.dataset.slideTo));
                startAutoplay();
            });
        });

        showSlide(0);
        startAutoplay();
    }

    // Scroll Reveal Animation
    const revealElements = document.querySelectorAll('.reveal');
    const revealOnScroll = () => {
        const windowHeight = window.innerHeight;
        revealElements.forEach((reveal) => {
            const elementTop = reveal.getBoundingClientRect().top;
            if (elementTop < windowHeight - 80) {
                reveal.classList.add('active');
            }
        });
    };
    window.addEventListener('scroll', revealOnScroll);
    window.addEventListener('load', revealOnScroll);
</script>
</body>
</html>
