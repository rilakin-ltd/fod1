<!DOCTYPE html>
<html lang="en-KE">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @include('landingpage.partials.seo-head', ['seoPage' => $seoPage ?? 'about'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <style>
        :root {
            --color-midnight: #0f172a;
            --color-emerald: #00a859;
            --color-emerald-light: #34d399;
            --color-royal: #2d5aa0;
            --color-cyan: #00bfff;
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
            --shadow-sm: 0 1px 2px rgba(15, 23, 42, 0.04);
            --shadow-md: 0 8px 30px rgba(15, 23, 42, 0.08);
            --shadow-lg: 0 20px 60px rgba(15, 23, 42, 0.12);
        }

        html { scroll-behavior: smooth; }
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: var(--font-body);
            background: var(--color-cloud);
            color: var(--color-text);
            line-height: 1.65;
            -webkit-font-smoothing: antialiased;
        }

        h1, h2, h3, h4 {
            font-family: var(--font-display);
            letter-spacing: -0.02em;
        }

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

        /* Navbar */
        .navbar {
            position: fixed;
            top: 0; left: 0; right: 0;
            z-index: 1000;
            transition: background 0.4s ease, box-shadow 0.4s ease, border-color 0.4s ease;
        }
        .navbar.scrolled {
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(20px) saturate(180%);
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
            color: var(--color-midnight);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.625rem;
        }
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
            color: var(--color-text-muted);
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 500;
            transition: color 0.2s;
        }
        .navbar-links a:hover { color: var(--color-midnight); }
        .navbar-cta {
            padding: 0.625rem 1.25rem !important;
            background: var(--color-cyan);
            color: var(--color-midnight) !important;
            border-radius: var(--radius-sm);
            font-weight: 600 !important;
        }
        .navbar-cta:hover { background: #0099cc; }

        /* Page hero */
        .page-hero {
            background: var(--color-midnight);
            padding: 9rem 0 5rem;
            margin-top: 0;
        }
        .page-hero h1 {
            font-size: clamp(2.25rem, 5vw, 3.5rem);
            font-weight: 800;
            color: var(--color-white);
            margin-bottom: 1.5rem;
            line-height: 1.1;
        }
        .page-hero-intro {
            max-width: 780px;
        }
        .page-hero-intro p {
            color: rgba(255, 255, 255, 0.75);
            font-size: 1.1rem;
            line-height: 1.8;
            margin-bottom: 1rem;
        }
        .page-hero-intro p:last-child { margin-bottom: 0; }

        /* Sections */
        .section { padding: 6rem 0; }
        .section-alt { background: #f1f5f9; }
        .section-dark {
            background: var(--color-midnight);
            position: relative;
        }
        .section-dark .container { position: relative; z-index: 1; }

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
            border-radius: var(--radius-sm);
            background: rgba(0, 168, 89, 0.08);
            border: 1px solid rgba(0, 168, 89, 0.15);
        }
        .section-label-light {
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
        .section-header { margin-bottom: 2.5rem; }
        .section-header h2 {
            font-size: clamp(1.75rem, 3vw, 2.35rem);
            font-weight: 800;
            color: var(--color-midnight);
            margin-bottom: 1rem;
        }
        .section-header-dark h2 { color: var(--color-white); }
        .section-header p,
        .content-block p {
            color: var(--color-text-muted);
            line-height: 1.8;
            font-size: 1.02rem;
        }
        .section-header-dark p { color: rgba(255, 255, 255, 0.6); }

        .content-block {
            max-width: 820px;
        }
        .content-block p { margin-bottom: 1.25rem; }
        .content-block p:last-child { margin-bottom: 0; }

        /* Cards */
        .about-card {
            padding: 2.25rem;
            background: var(--color-white);
            border-radius: var(--radius-lg);
            border: 1px solid var(--color-border);
            box-shadow: var(--shadow-md);
            position: relative;
            overflow: hidden;
        }
        .about-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0;
            width: 4px; height: 100%;
        }
        .about-card-emerald::before { background: var(--color-emerald); }
        .about-card-royal::before { background: var(--color-royal); }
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

        .icon-circle {
            width: 52px; height: 52px;
            border-radius: var(--radius-md);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.25rem;
            flex-shrink: 0;
        }
        .icon-circle-emerald { background: #ecfdf5; color: var(--color-emerald); }
        .icon-circle-royal   { background: #eff6ff; color: var(--color-royal); }
        .icon-circle-cyan    { background: #ecfeff; color: var(--color-cyan); }
        .icon-circle-amber   { background: #fffbeb; color: var(--color-amber); }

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
            box-shadow: var(--shadow-sm);
        }
        .pillar-card .icon-circle { margin: 0 auto 1.25rem; }
        .pillar-card h4 { font-weight: 700; color: var(--color-midnight); margin-bottom: 0.5rem; }
        .pillar-card p  { font-size: 0.875rem; color: var(--color-text-muted); line-height: 1.65; }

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

        .partner-card {
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid var(--color-border-light);
            border-radius: var(--radius-lg);
            padding: 2.25rem;
        }
        .partner-card h3 { font-size: 1.2rem; font-weight: 700; margin-bottom: 0.875rem; color: #fff; }
        .partner-card p  { color: rgba(255, 255, 255, 0.6); line-height: 1.75; font-size: 0.95rem; }
        .partner-card strong { color: rgba(255, 255, 255, 0.9); }

        .track-card {
            background: var(--color-white);
            border-radius: var(--radius-lg);
            padding: 2.25rem;
            border: 1px solid var(--color-border);
            box-shadow: var(--shadow-md);
            position: relative;
            overflow: hidden;
        }
        .track-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 4px;
        }
        .track-card-royal::before  { background: var(--color-royal); }
        .track-card-emerald::before { background: var(--color-emerald); }
        .track-badge {
            display: inline-block;
            font-size: 0.7rem;
            font-weight: 700;
            padding: 0.35rem 0.875rem;
            border-radius: var(--radius-sm);
            margin-bottom: 1.25rem;
            color: #fff;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }
        .track-badge-royal   { background: var(--color-royal); }
        .track-badge-emerald { background: var(--color-emerald); }
        .track-card h3 { font-weight: 700; color: var(--color-midnight); margin-bottom: 0.875rem; font-size: 1.1rem; }
        .track-card p  { color: var(--color-text-muted); font-size: 0.95rem; line-height: 1.75; }

        .detail-list {
            list-style: none;
            display: grid;
            gap: 1rem;
        }
        .detail-list li {
            display: flex;
            gap: 1rem;
            align-items: flex-start;
            padding: 1.25rem 1.5rem;
            background: var(--color-white);
            border: 1px solid var(--color-border);
            border-radius: var(--radius-md);
            box-shadow: var(--shadow-sm);
        }
        .detail-list li i {
            color: var(--color-emerald);
            flex-shrink: 0;
            margin-top: 2px;
        }
        .detail-list strong {
            display: block;
            color: var(--color-midnight);
            font-weight: 700;
            margin-bottom: 0.25rem;
        }
        .detail-list span {
            color: var(--color-text-muted);
            font-size: 0.95rem;
            line-height: 1.7;
        }

        .roadmap-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 1.25rem;
        }
        .roadmap-card {
            background: var(--color-white);
            border-radius: var(--radius-lg);
            padding: 2rem;
            border: 1px solid var(--color-border);
            border-top: 4px solid var(--color-cyan);
            box-shadow: var(--shadow-sm);
        }
        .roadmap-card h4 {
            font-size: 1rem;
            font-weight: 700;
            color: var(--color-midnight);
            margin-bottom: 0.625rem;
        }
        .roadmap-card p {
            color: var(--color-text-muted);
            font-size: 0.925rem;
            line-height: 1.7;
        }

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
        }
        .highlight-box strong { color: var(--color-midnight); }

        /* Footer */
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
            border-radius: var(--radius-sm);
            background: var(--color-cyan);
            display: flex; align-items: center; justify-content: center;
            color: var(--color-midnight);
        }
        .footer-divider {
            width: 48px; height: 2px;
            background: var(--color-cyan);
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

        .reveal {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.6s ease, transform 0.6s ease;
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
        .skip-link:focus { top: 1rem; }

        @media (max-width: 768px) {
            .navbar-links { display: none; }
            .grid-2-col { grid-template-columns: 1fr; }
            .section { padding: 4.5rem 0; }
            .page-hero { padding: 8rem 0 4rem; }
            .container { padding: 0 1.5rem; }
        }
    </style>
</head>
<body>

<a href="#main-content" class="skip-link">Skip to main content</a>

@include('landingpage.partials.navbar', ['navbarScrolled' => true])

<main id="main-content">

<header class="page-hero">
    <div class="container">
        <span class="section-label section-label-light" style="color:var(--color-emerald);background:rgba(0,168,89,0.12);border-color:rgba(0,168,89,0.25);">Who We Are</span>
        <h1>Progressive, Inclusive, and Resilient</h1>
        <div class="page-hero-intro">
            <p>
                The Forum for Onagi Development (FOD) is a community-oriented socioeconomic empowerment movement founded to galvanize the Onagi people, a vibrant sub-group of the Luo community, across Siaya, Kisumu, Migori, Homa Bay counties, and the global diaspora.
            </p>
            <p>
                We are a non-political forum dedicated exclusively to community development, social transformation, and long-term economic resilience.
            </p>
        </div>
    </div>
</header>

@include('landingpage.partials.about-summary')

<section class="section section-alt">
    <div class="container">
        <div class="section-header reveal">
            <span class="section-label">Our Story</span>
            <h2>From "Talk Shop" to Action</h2>
        </div>
        <div class="content-block reveal">
            <p>
                FOD was inaugurated on <strong>22 December 2017</strong> at the Galamoro meeting held at Enigma Resort, Kisumu. Our movement was born from the realization that we needed to look at ourselves in the mirror and decide the trajectory of our social and economic future.
            </p>
            <p>
                We moved beyond the limitations of early WhatsApp and Telegram discussions to create a robust, member-governed movement. Our defining rallying call is to stop being "fence sitters" and instead engage in practical, positive actions that empower our people.
            </p>
        </div>
    </div>
</section>

<section class="section section-dark">
    <div class="container">
        <div class="section-header section-header-dark reveal">
            <span class="section-label section-label-light">Partnership</span>
            <h2>The FOD-Rilakin Partnership</h2>
            <p>A unique feature of our movement is the deliberate separation of Community Governance (FOD) and Commercial Investment (Rilakin).</p>
        </div>
        <div class="grid-2-col reveal">
            <div class="partner-card">
                <div style="display:flex;align-items:center;gap:.875rem;margin-bottom:1.125rem;">
                    <div class="icon-circle icon-circle-royal">
                        <i data-lucide="landmark" style="width:22px;height:22px;"></i>
                    </div>
                    <h3 style="color:var(--color-cyan);">Forum for Onagi Development (FOD)</h3>
                </div>
                <p>The movement itself. It governs our membership, administers the Welfare Fund, conducts community research, and manages our social agenda.</p>
            </div>
            <div class="partner-card">
                <div style="display:flex;align-items:center;gap:.875rem;margin-bottom:1.125rem;">
                    <div class="icon-circle icon-circle-emerald">
                        <i data-lucide="rocket" style="width:22px;height:22px;"></i>
                    </div>
                    <h3 style="color:var(--color-emerald-light);">Rilakin International Limited</h3>
                </div>
                <p>Our partner commercial vehicle. This private company limited by shares is the engine that drives our investment activities, managing the capital mobilized by our members.</p>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-header reveal">
            <span class="section-label">Participation</span>
            <h2>The Dual-Track Capital Model</h2>
            <p>To ensure both inclusivity and investment stability, we operate a dual-track system.</p>
        </div>
        <div class="grid-2-col reveal">
            <div class="track-card track-card-royal">
                <span class="track-badge track-badge-royal">Track 1</span>
                <h3>Equity Shareholding</h3>
                <p>Active Full Members may acquire ordinary shares in Rilakin, conferring voting rights and dividend entitlement (capped to comply with legal shareholder limits).</p>
            </div>
            <div class="track-card track-card-emerald">
                <span class="track-badge track-badge-emerald">Track 2</span>
                <h3>Subscription Programme</h3>
                <p>A contractual programme for all members in good standing. Contributions here fund our economic initiatives and carry no equity risk, ensuring even those not in the shareholding track can participate in our growth.</p>
            </div>
        </div>
    </div>
</section>

<section class="section section-alt">
    <div class="container">
        <div class="section-header reveal">
            <span class="section-label">Development Focus</span>
            <h2>Our Pillars of Development</h2>
            <p>Everything we do is focused on five fundamental pillars to improve the quality of life for all Onagi.</p>
        </div>
        <ul class="detail-list reveal">
            <li>
                <i data-lucide="wheat" style="width:20px;height:20px;"></i>
                <div>
                    <strong>Food</strong>
                    <span>Agricultural modernization and value chain development (e.g., Sorghum, Cassava, Dairy, and Poultry).</span>
                </div>
            </li>
            <li>
                <i data-lucide="shirt" style="width:20px;height:20px;"></i>
                <div>
                    <strong>Clothing</strong>
                    <span>Reviving local industries and manufacturing hubs.</span>
                </div>
            </li>
            <li>
                <i data-lucide="home" style="width:20px;height:20px;"></i>
                <div>
                    <strong>Shelter</strong>
                    <span>Promoting sustainable housing and infrastructure.</span>
                </div>
            </li>
            <li>
                <i data-lucide="heart-pulse" style="width:20px;height:20px;"></i>
                <div>
                    <strong>Health</strong>
                    <span>Supporting access to quality healthcare and specialist facilities.</span>
                </div>
            </li>
            <li>
                <i data-lucide="graduation-cap" style="width:20px;height:20px;"></i>
                <div>
                    <strong>Education</strong>
                    <span>Supporting TIVET skills, academic excellence, and HR development.</span>
                </div>
            </li>
        </ul>
        <div class="highlight-box reveal">
            <p>
                We complement this with a focus on <strong>Behavior Change Management</strong>, using the IPC framework to foster a positive mindset, reduce dependency, and encourage entrepreneurship.
            </p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-header reveal">
            <span class="section-label">Accountability</span>
            <h2>Governance &amp; Accountability</h2>
            <p>We believe in transparency. FOD is governed by a clear hierarchy to ensure your contributions and ideas are safe.</p>
        </div>
        <ul class="detail-list reveal">
            <li>
                <i data-lucide="users" style="width:20px;height:20px;"></i>
                <div>
                    <strong>The Galamoro</strong>
                    <span>Our supreme annual meeting where members vote on the movement's direction.</span>
                </div>
            </li>
            <li>
                <i data-lucide="git-branch" style="width:20px;height:20px;"></i>
                <div>
                    <strong>Liaison Committee</strong>
                    <span>The operational bridge between FOD and Rilakin. It ensures that Rilakin's investments align with FOD's social mission and that financial performance is reported quarterly.</span>
                </div>
            </li>
            <li>
                <i data-lucide="shield-check" style="width:20px;height:20px;"></i>
                <div>
                    <strong>Transparency Standards</strong>
                    <span>All contributions are processed through official bank accounts or M-Pesa PayBills. No cash is accepted, and all financial records are subject to annual audit and member review.</span>
                </div>
            </li>
        </ul>
    </div>
</section>

<section class="section section-alt">
    <div class="container">
        <div class="section-header reveal">
            <span class="section-label">Looking Ahead</span>
            <h2>Our Roadmap</h2>
            <p>We are currently in a transition toward formal legal registration to protect our community assets and enhance our ability to enter into contracts.</p>
        </div>
        <div class="roadmap-grid reveal">
            <div class="roadmap-card">
                <h4>Immediate</h4>
                <p>Formal registration as a Society under the Societies Act.</p>
            </div>
            <div class="roadmap-card">
                <h4>Short-term</h4>
                <p>Establishing a comprehensive Constitution and formal Welfare Fund administration.</p>
            </div>
            <div class="roadmap-card">
                <h4>Medium-term</h4>
                <p>Reviewing conversion to a Company Limited by Guarantee to strengthen institutional capacity.</p>
            </div>
        </div>
    </div>
</section>

</main>

@include('landingpage.partials.footer')

<script>
    lucide.createIcons();

    const revealElements = document.querySelectorAll('.reveal');
    const revealOnScroll = () => {
        revealElements.forEach((el) => {
            if (el.getBoundingClientRect().top < window.innerHeight - 80) {
                el.classList.add('active');
            }
        });
    };
    window.addEventListener('scroll', revealOnScroll);
    window.addEventListener('load', revealOnScroll);
</script>
</body>
</html>
