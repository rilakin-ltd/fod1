<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FOD – Forum for Onagi Development</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <style>
        /* ── Base ── */
        html { scroll-behavior: smooth; }
        
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            /* font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; */
            font-family: Cambria, Georgia, serif;
            background: #fafbfc;
            color: #1a1a1a;
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
        }

        /* ── Navbar ── */
        .navbar {
            position: sticky; top: 0; z-index: 1000;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(0,0,0,0.06);
        }
        .navbar-inner {
            display: flex; align-items: center; justify-content: space-between;
            padding: 1rem 2rem;
            max-width: 1200px; margin: 0 auto;
        }
        .navbar-brand {
            font-weight: 600; font-size: 1.1rem;
            color: #1a1a1a; text-decoration: none;
            display: flex; align-items: center; gap: 0.5rem;
        }
        .navbar-links { display: flex; gap: 2rem; }
        .navbar-links a {
            color: #666; text-decoration: none;
            font-size: 0.9rem; font-weight: 500;
            transition: color 0.2s;
        }
        .navbar-links a:hover { color: #1a1a1a; }

        /* ── Hero ── */
        .hero {
            background: #0a0a0a;
            padding: 8rem 0 6rem;
            text-align: center;
            position: relative;
        }
        .hero-eyebrow {
            color: #00a859; font-weight: 500;
            text-transform: uppercase; font-size: 0.75rem;
            letter-spacing: 0.15em; margin-bottom: 1.5rem;
        }
        .hero h1 {
            font-size: 3.5rem; font-weight: 600;
            color: #ffffff; line-height: 1.1;
            max-width: 900px; margin: 0 auto 1.5rem;
            letter-spacing: -0.02em;
        }
        .hero h1 span { color: #00bfff; }
        .hero-sub {
            color: #888; font-size: 1.1rem; line-height: 1.7;
            max-width: 600px; margin: 0 auto 2.5rem;
            font-weight: 400;
        }
        .hero-actions { display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap; }

        /* ── Buttons ── */
        .btn-primary {
            padding: 0.875rem 2rem;
            border-radius: 6px;
            background: #00bfff;
            color: #0a0a0a;
            font-weight: 600; cursor: pointer; text-decoration: none;
            transition: background 0.2s;
            display: inline-flex; align-items: center; gap: 0.5rem;
            border: none;
        }
        .btn-primary:hover { background: #0099cc; }
        .btn-outline-cyan {
            padding: 0.875rem 2rem;
            border-radius: 6px; border: 1px solid #333;
            color: #ffffff; background: transparent;
            font-weight: 500; cursor: pointer; text-decoration: none;
            transition: all 0.2s;
            display: inline-flex; align-items: center; gap: 0.5rem;
        }
        .btn-outline-cyan:hover { border-color: #666; color: #fff; }

        /* ── Sections ── */
        .section { padding: 5rem 0; }
        .section-alt { background: #f5f5f5; }
        .section-dark { background: #0a0a0a; }

        .section-header { margin-bottom: 3rem; }
        .section-header h2 {
            font-size: 2rem; font-weight: 600;
            color: #1a1a1a; margin-bottom: 0.75rem;
            letter-spacing: -0.01em;
        }
        .section-header-dark h2 { color: #ffffff; }
        .section-header p { color: #666; max-width: 580px; line-height: 1.7; font-size: 1rem; }

        /* ── Icon circle ── */
        .icon-circle {
            width: 48px; height: 48px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            margin-bottom: 1rem; flex-shrink: 0;
        }
        .icon-circle-emerald { background: #f0fdf4; color: #00a859; }
        .icon-circle-royal   { background: #eff6ff; color: #2d5aa0; }
        .icon-circle-cyan    { background: #ecfeff; color: #00bfff; }
        .icon-circle-amber   { background: #fefce8; color: #d97706; }

        /* ── Pillar cards ── */
        .pillars-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
        }
        .pillar-card {
            background: #ffffff;
            border-radius: 8px;
            padding: 2rem 1.5rem;
            text-align: center;
            border: 1px solid #e5e5e5;
            transition: all 0.3s ease;
        }
        .pillar-card:hover { 
            border-color: #00bfff;
            transform: translateY(-4px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }
        .pillar-card .icon-circle { margin: 0 auto 1rem; }
        .pillar-card h4 { font-weight: 600; color: #1a1a1a; margin-bottom: 0.5rem; font-size: 1rem; }
        .pillar-card p  { font-size: 0.875rem; color: #666; line-height: 1.6; }

        /* ── Partnership cards ── */
        .partner-card {
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 8px; padding: 2rem;
        }
        .partner-card h3 { font-size: 1.1rem; font-weight: 600; margin-bottom: 0.75rem; color: #fff; }
        .partner-card p  { color: #999; line-height: 1.7; font-size: 0.95rem; }
        .partner-card strong { color: #fff; }

        .transparency-note {
            background: rgba(0,191,255,0.05);
            border-left: 3px solid #00bfff;
            padding: 1.25rem 1.5rem; border-radius: 0 4px 4px 0;
            margin-top: 2rem;
        }
        .transparency-note p { color: #999; font-size: 0.9rem; line-height: 1.6; }
        .transparency-note strong { color: #00bfff; }

        /* ── Track cards ── */
        .track-card {
            background: #ffffff;
            border-radius: 8px; padding: 2rem;
            border: 1px solid #e5e5e5;
            border-top: 3px solid;
        }
        .track-card-royal  { border-top-color: #2d5aa0; }
        .track-card-emerald{ border-top-color: #00a859; }
        .track-badge {
            display: inline-block; font-size: 0.75rem; font-weight: 600;
            padding: 0.25rem 0.75rem; border-radius: 4px; margin-bottom: 1rem;
            color: #fff;
        }
        .track-badge-royal   { background: #2d5aa0; }
        .track-badge-emerald { background: #00a859; }
        .track-card h3 { font-weight: 600; color: #1a1a1a; margin-bottom: 0.75rem; font-size: 1.1rem; }
        .track-card p  { color: #666; font-size: 0.9rem; line-height: 1.7; margin-bottom: 1rem; }
        .track-list { list-style: none; padding: 0; }
        .track-list li {
            display: flex; align-items: center; gap: 0.5rem;
            font-size: 0.875rem; color: #555; padding: 0.3rem 0;
        }
        .track-list li i { color: #00a859; flex-shrink: 0; }

        .disclaimer {
            background: #fffbeb;
            border: 1px solid #fcd34d;
            border-radius: 6px; padding: 1rem 1.25rem;
            display: flex; gap: 0.75rem; align-items: flex-start;
            margin-top: 2rem;
        }
        .disclaimer i { color: #d97706; flex-shrink: 0; margin-top: 2px; }
        .disclaimer p { font-size: 0.85rem; color: #92400e; line-height: 1.6; margin: 0; }

        /* ── Sector cards ── */
        .sector-card {
            background: #ffffff;
            border-radius: 8px; padding: 1.75rem;
            border: 1px solid #e5e5e5;
            transition: all 0.3s ease;
        }
        .sector-card:hover { 
            border-color: #00bfff;
            transform: translateY(-4px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }
        .sector-card h3 { font-weight: 600; color: #1a1a1a; margin-bottom: 0.5rem; font-size: 1rem; }
        .sector-card p  { font-size: 0.875rem; color: #666; line-height: 1.6; }

        /* ── Welfare cards ── */
        .welfare-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 1.5rem;
        }
        .welfare-card {
            background: #ffffff;
            border-radius: 8px; padding: 1.75rem;
            border: 1px solid #e5e5e5;
            border-top: 3px solid #00bfff;
            transition: all 0.3s ease;
        }
        .welfare-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }
        .welfare-card h4 { font-weight: 600; color: #1a1a1a; margin-bottom: 0.5rem; font-size: 1rem; }
        .welfare-card p  { font-size: 0.85rem; color: #666; line-height: 1.6; }

        /* ── CTA ── */
        .cta-section {
            background: #00a859;
            padding: 5rem 0; text-align: center;
        }
        .cta-section h2 { 
            font-size: 2rem; 
            font-weight: 600; 
            color: #fff; 
            margin-bottom: 0.75rem; 
        }
        .cta-section p  { 
            color: rgba(255,255,255,0.9); 
            margin-bottom: 2rem; 
            font-size: 1rem;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
            line-height: 1.7;
        }
        .btn-white {
            display: inline-flex; align-items: center; gap: 0.5rem;
            background: #ffffff; color: #00a859;
            font-weight: 600; padding: 0.875rem 2rem; border-radius: 6px;
            text-decoration: none; transition: background 0.2s;
        }
        .btn-white:hover { background: #f5f5f5; }

        /* ── Footer ── */
        .footer {
            background: #0a0a0a;
            padding: 2.5rem 0; text-align: center;
            border-top: 1px solid #222;
        }
        .footer-brand { 
            color: #00bfff; 
            font-weight: 600; 
            font-size: 1rem; 
            margin-bottom: 0.5rem;
        }
        .footer p { color: #666; font-size: 0.85rem; line-height: 1.7; }

        /* ── Animations ── */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .animate-fade-in-up {
            opacity: 0;
            animation: fadeInUp 0.8s ease-out forwards;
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

        /* ── Scroll Reveal ── */
        .reveal {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.6s ease-out, transform 0.6s ease-out;
        }

        .reveal.active {
            opacity: 1;
            transform: translateY(0);
        }

        /* ── Layout ── */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        .grid-2-col {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
        }

        /* ── Responsive ── */
        @media (max-width: 1024px) {
            .hero h1 { font-size: 2.8rem; }
            .pillars-grid { grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); }
            .welfare-grid { grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); }
        }

        @media (max-width: 768px) {
            .navbar-inner { padding: 1rem 1.5rem; }
            .navbar-links { display: none; }
            .hero { padding: 5rem 0 4rem; }
            .hero h1 { font-size: 2.2rem; }
            .hero-sub { font-size: 1rem; }
            .hero-actions { flex-direction: column; align-items: stretch; }
            .btn-primary, .btn-outline-cyan { justify-content: center; }
            
            .section { padding: 4rem 0; }
            .section-header h2 { font-size: 1.75rem; }
            
            .grid-2-col { grid-template-columns: 1fr; gap: 1.5rem; }
            
            .pillars-grid { grid-template-columns: 1fr; }
            .welfare-grid { grid-template-columns: 1fr; }
            
            .container { padding: 0 1.5rem; }
        }

        @media (max-width: 480px) {
            .hero { padding: 4rem 0 3rem; }
            .hero h1 { font-size: 1.8rem; }
            .hero-eyebrow { font-size: 0.65rem; }
            .hero-sub { font-size: 0.95rem; }
            
            .section { padding: 3rem 0; }
            .section-header h2 { font-size: 1.5rem; }
            
            .pillar-card, .sector-card, .welfare-card, .track-card { padding: 1.5rem; }
            
            .cta-section { padding: 4rem 0; }
            .cta-section h2 { font-size: 1.5rem; }
        }
    </style>
</head>
<body>

{{-- NAVBAR --}}
<nav class="navbar">
    <div class="navbar-inner">
        <a href="#" class="navbar-brand">
            <i data-lucide="shield" style="width:20px;height:20px;"></i>
            Forum for Onagi Development
        </a>
        <div class="navbar-links">
            <a href="#about">About</a>
            <a href="#partnership">Partnership</a>
            <a href="#model">Model</a>
            <a href="#sectors">Sectors</a>
            <a href="#welfare">Welfare</a>
        </div>
    </div>
</nav>

{{-- 1. HERO --}}
<section class="hero">
    <div class="container">
        <p class="hero-eyebrow animate-fade-in-up">Forum for Onagi Development</p>
        <h1 class="animate-fade-in-up delay-100">
            Progressive, Inclusive &amp; Resilient:<br>
            <span>Building the Onagi Community</span> of Tomorrow.
        </h1>
        <p class="hero-sub animate-fade-in-up delay-200">
            A socio-economic empowerment movement dedicated to mobilizing our collective resources for shared prosperity.
        </p>
        <div class="hero-actions animate-fade-in-up delay-300">
            <a href="#about" class="btn btn-primary" style="text-decoration:none;display:inline-flex;align-items:center;gap:.4rem;">
                <i data-lucide="user-plus" style="width:16px;height:16px;"></i>
                Become a Member
            </a>
            <a href="#model" class="btn-outline-cyan">
                <i data-lucide="bar-chart-2" style="width:16px;height:16px;"></i>
                Understand Our Model
            </a>
        </div>
    </div>
</section>

{{-- 2. ABOUT FOD --}}
<section id="about" class="section">
    <div class="container">
        <div class="section-header reveal">
            <span class="section-label">Who We Are</span>
            <h2>About FOD: Identity &amp; Purpose</h2>
        </div>

        <div class="grid-2-col reveal" style="margin-bottom:3rem;">
            <div style="padding:2rem;background:var(--color-white);border-radius:10px;box-shadow:0 2px 8px rgba(0,0,0,.06);border-left:4px solid var(--color-emerald);">
                <div style="display:flex;align-items:center;gap:.75rem;margin-bottom:1rem;">
                    <div class="icon-circle icon-circle-emerald">
                        <i data-lucide="map-pin" style="width:22px;height:22px;"></i>
                    </div>
                    <h3 style="font-size:1.15rem;font-weight:700;color:var(--color-midnight);">Our Origin</h3>
                </div>
                <p style="color:#64748b;line-height:1.7;">
                    FOD was founded at the historic <strong style="color:var(--color-midnight);">2017 Galamoro meeting at Enigma Resort, Kisumu</strong> — a gathering that laid the foundation for a non-political forum focused on critical discussion, economic empowerment, and social transformation of the Onagi community.
                </p>
            </div>
            <div style="padding:2rem;background:var(--color-white);border-radius:10px;box-shadow:0 2px 8px rgba(0,0,0,.06);border-left:4px solid var(--color-royal);">
                <div style="display:flex;align-items:center;gap:.75rem;margin-bottom:1rem;">
                    <div class="icon-circle icon-circle-royal">
                        <i data-lucide="target" style="width:22px;height:22px;"></i>
                    </div>
                    <h3 style="font-size:1.15rem;font-weight:700;color:var(--color-midnight);">Our Mission</h3>
                </div>
                <p style="color:#64748b;line-height:1.7;">
                    To serve as a non-political platform that drives critical discourse, mobilizes collective resources, and catalyzes economic and social transformation for every member of the Onagi community — at home and in the diaspora.
                </p>
            </div>
        </div>

        <h3 style="font-size:1.25rem;font-weight:700;color:var(--color-midnight);text-align:center;margin-bottom:1.75rem;" class="reveal">The 5 Pillars of the Movement</h3>
        <div class="pillars-grid reveal">
            @foreach([
                ['wheat',        'Food',       'Ensuring food security and agricultural transformation.',   'icon-circle-emerald'],
                ['shirt',        'Clothing',   'Dignified living standards for all members.',               'icon-circle-royal'],
                ['home',         'Shelter',    'Access to affordable and decent housing.',                  'icon-circle-cyan'],
                ['heart-pulse',  'Healthcare', 'Community health and wellness programs.',                   'icon-circle-amber'],
                ['graduation-cap','Education', 'Bursaries, scholarships, and skills development.',         'icon-circle-emerald'],
            ] as [$icon, $title, $desc, $iconClass])
            <div class="pillar-card">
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

{{-- 3. PARTNERSHIP --}}
<section id="partnership" class="section section-dark">
    <div class="container">
        <div class="section-header section-header-dark reveal">
            <span class="section-label section-label-cyan">The Institutional Engine</span>
            <h2>FOD &amp; Rilakin International</h2>
            <p style="color:#94a3b8;">Two complementary entities working in tandem — one governing, one growing.</p>
        </div>

        <div class="grid-2-col reveal">
            <div class="partner-card">
                <div style="display:flex;align-items:center;gap:.75rem;margin-bottom:1rem;">
                    <div class="icon-circle icon-circle-royal">
                        <i data-lucide="landmark" style="width:22px;height:22px;"></i>
                    </div>
                    <h3 style="color:var(--color-cyan);">FOD</h3>
                </div>
                <p>Provides <strong>community governance</strong> and manages the <strong>Members' Welfare Fund</strong>. FOD is the democratic heart of the movement — setting direction, ensuring accountability, and protecting member interests.</p>
            </div>
            <div class="partner-card">
                <div style="display:flex;align-items:center;gap:.75rem;margin-bottom:1rem;">
                    <div class="icon-circle icon-circle-emerald">
                        <i data-lucide="rocket" style="width:22px;height:22px;"></i>
                    </div>
                    <h3 style="color:var(--color-emerald);">Rilakin International Ltd</h3>
                </div>
                <p>Serves as the <strong>commercial vehicle</strong> to drive investment and generate returns. Rilakin translates the community's pooled capital into real economic activity across priority sectors.</p>
            </div>
        </div>

        <div class="transparency-note reveal">
            <div style="display:flex;align-items:flex-start;gap:.75rem;">
                <i data-lucide="shield-check" style="width:20px;height:20px;color:var(--color-cyan);flex-shrink:0;margin-top:2px;"></i>
                <p><strong>Transparency Note:</strong> FOD is transitioning to a formal legal entity (Society / Company Limited by Guarantee) to ensure institutional safety, asset protection, and long-term sustainability for all members.</p>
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
            <p>Two clear pathways to participate — choose the level that suits your goals and capacity.</p>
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
                <p>Contribute to the <strong>Members' Kitty</strong> without equity risk. Governed by the Law of Contract Act — a safe, accessible entry point for all members.</p>
                <ul class="track-list">
                    <li><i data-lucide="check-circle" style="width:16px;height:16px;"></i> No equity risk</li>
                    <li><i data-lucide="check-circle" style="width:16px;height:16px;"></i> Access to welfare benefits</li>
                    <li><i data-lucide="check-circle" style="width:16px;height:16px;"></i> Governed by contract law</li>
                </ul>
            </div>
        </div>

        <div class="disclaimer reveal">
            <i data-lucide="alert-triangle" style="width:18px;height:18px;"></i>
            <p><strong>Compliance Disclaimer:</strong> This is not a share certificate. It confers no ownership, voting rights, or equity interest in Rilakin International Limited unless explicitly issued under Track 1 terms.</p>
        </div>
    </div>
</section>

{{-- 5. SECTORAL FOCUS --}}
<section id="sectors" class="section section-alt">
    <div class="container">
        <div class="section-header reveal">
            <span class="section-label">Priority Areas</span>
            <h2>Sectoral Focus Areas</h2>
            <p>Targeted investment in sectors with the highest potential for community-wide impact.</p>
        </div>

        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:1.5rem;" class="reveal">
            @foreach([
                ['sprout',      'icon-circle-emerald', 'Agricultural Transformation', 'Modernizing value chains in Sorghum, Cassava, Dairy, and Poultry for sustainable food security and income.'],
                ['monitor',     'icon-circle-cyan',    'ICT &amp; Data',              'Leveraging the <strong>www.onagi.net</strong> platform for market information, member connectivity, and digital commerce.'],
                ['briefcase',   'icon-circle-royal',   'Entrepreneurship',            'Reviving collapsed economic enterprises and providing business incubation support for community members.'],
                ['brain',       'icon-circle-amber',   'Behavioral Change',           'Using the IPC Framework to instill positive mindsets, reduce dependency, and build a culture of enterprise.'],
            ] as [$icon, $iconClass, $title, $desc])
            <div class="sector-card">
                <div class="icon-circle {{ $iconClass }}">
                    <i data-lucide="{{ $icon }}" style="width:22px;height:22px;"></i>
                </div>
                <h3>{!! $title !!}</h3>
                <p>{!! $desc !!}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- 6. WELFARE FRAMEWORK --}}
<section id="welfare" class="section">
    <div class="container">
        <div class="section-header reveal">
            <span class="section-label">Mutual Solidarity</span>
            <h2>Members' Welfare Framework</h2>
            <p>The Members' Welfare Fund is a <strong>mutual solidarity mechanism — not charity</strong>. Every contributing member is both a benefactor and a potential beneficiary.</p>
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
<section class="cta-section">
    <div class="container reveal">
        <h2>Ready to Join the Movement?</h2>
        <p>Be part of a community building prosperity together — one contribution at a time.</p>
        <a href="#" class="btn-white">
            <i data-lucide="users" style="width:18px;height:18px;"></i>
            Join the Movement
        </a>
    </div>
</section>

{{-- FOOTER --}}
<footer class="footer">
    <div class="container">
        <p class="footer-brand">FOD &amp; Rilakin International</p>
        <p>&copy; {{ date('Y') }} Forum for Onagi Development (FOD) &amp; Rilakin International Limited. All rights reserved.</p>
        <p style="margin-top:.35rem;">This website does not constitute a share offer. Participation is subject to FOD membership terms and applicable Kenyan law.</p>
    </div>
</footer>

<script>
    lucide.createIcons();
    
    // Scroll Reveal Animation
    const revealElements = document.querySelectorAll('.reveal');
    
    const revealOnScroll = () => {
        const windowHeight = window.innerHeight;
        const elementVisible = 100;
        
        revealElements.forEach((reveal) => {
            const elementTop = reveal.getBoundingClientRect().top;
            if (elementTop < windowHeight - elementVisible) {
                reveal.classList.add('active');
            }
        });
    };
    
    window.addEventListener('scroll', revealOnScroll);
    window.addEventListener('load', revealOnScroll);
</script>
</body>
</html>
