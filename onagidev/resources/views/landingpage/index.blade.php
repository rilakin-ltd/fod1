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

        /* ── Navbar ── */
        .navbar {
            position: sticky; top: 0; z-index: 100;
            background: var(--color-midnight);
            border-bottom: 1px solid rgba(255,255,255,.08);
            backdrop-filter: blur(8px);
        }
        .navbar-inner {
            display: flex; align-items: center; justify-content: space-between;
            padding: .9rem var(--space-md);
            max-width: 1200px; margin: 0 auto;
        }
        .navbar-brand {
            font-weight: 700; font-size: 1.15rem;
            color: var(--color-cyan); text-decoration: none;
            display: flex; align-items: center; gap: .5rem;
        }
        .navbar-links { display: flex; gap: var(--space-lg); }
        .navbar-links a {
            color: #94a3b8; text-decoration: none;
            font-size: .875rem; font-weight: 500;
            transition: color .2s;
        }
        .navbar-links a:hover { color: var(--color-white); }

        /* ── Section labels ── */
        .section-label {
            display: inline-block;
            color: var(--color-emerald); font-weight: 600;
            text-transform: uppercase; font-size: .75rem;
            letter-spacing: .12em; margin-bottom: .75rem;
        }
        .section-label-cyan { color: var(--color-cyan); }

        /* ── Hero ── */
        .hero {
            background: var(--color-midnight);
            padding: 6rem 0 5rem;
            text-align: center;
            position: relative; overflow: hidden;
        }
        .hero::before {
            content: '';
            position: absolute; inset: 0;
            background: radial-gradient(ellipse 80% 60% at 50% 0%, rgba(0,168,89,.15) 0%, transparent 70%);
            pointer-events: none;
        }
        .hero-eyebrow {
            color: var(--color-emerald); font-weight: 600;
            text-transform: uppercase; font-size: .75rem;
            letter-spacing: .15em; margin-bottom: 1.25rem;
        }
        .hero h1 {
            font-size: var(--text-h1); font-weight: 700;
            color: var(--color-white); line-height: 1.15;
            max-width: 820px; margin: 0 auto 1.5rem;
        }
        .hero h1 span { color: var(--color-cyan); }
        .hero-sub {
            color: #94a3b8; font-size: 1.1rem; line-height: 1.7;
            max-width: 580px; margin: 0 auto 2.5rem;
        }
        .hero-actions { display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap; }

        /* ── Buttons ── */
        .btn-outline-cyan {
            padding: var(--space-sm) var(--space-lg);
            border-radius: 4px; border: 2px solid var(--color-cyan);
            color: var(--color-cyan); background: transparent;
            font-weight: 600; cursor: pointer; text-decoration: none;
            transition: background .2s, color .2s;
            display: inline-flex; align-items: center; gap: .4rem;
        }
        .btn-outline-cyan:hover { background: var(--color-cyan); color: var(--color-midnight); }

        /* ── Sections ── */
        .section { padding: 5rem 0; }
        .section-alt { background: #f1f5f9; }
        .section-dark { background: var(--color-midnight); }

        .section-header { margin-bottom: 3rem; }
        .section-header h2 {
            font-size: var(--text-h2); font-weight: 700;
            color: var(--color-midnight); margin-bottom: .5rem;
        }
        .section-header-dark h2 { color: var(--color-white); }
        .section-header p { color: #64748b; max-width: 560px; line-height: 1.7; }

        /* ── Icon circle ── */
        .icon-circle {
            width: 52px; height: 52px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            margin-bottom: 1rem; flex-shrink: 0;
        }
        .icon-circle-emerald { background: rgba(0,168,89,.12); color: var(--color-emerald); }
        .icon-circle-royal   { background: rgba(45,90,160,.12); color: var(--color-royal); }
        .icon-circle-cyan    { background: rgba(0,191,255,.12); color: var(--color-cyan); }
        .icon-circle-amber   { background: rgba(245,158,11,.12); color: #d97706; }

        /* ── Pillar cards ── */
        .pillars-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(170px, 1fr));
            gap: var(--space-md);
        }
        .pillar-card {
            background: var(--color-white);
            border-radius: 10px;
            padding: 1.75rem 1.25rem;
            text-align: center;
            border-top: 3px solid var(--color-emerald);
            box-shadow: 0 2px 8px rgba(0,0,0,.06);
            transition: transform .2s, box-shadow .2s;
        }
        .pillar-card:hover { transform: translateY(-4px); box-shadow: 0 8px 24px rgba(0,0,0,.1); }
        .pillar-card .icon-circle { margin: 0 auto 1rem; }
        .pillar-card h4 { font-weight: 700; color: var(--color-midnight); margin-bottom: .35rem; }
        .pillar-card p  { font-size: .82rem; color: #64748b; line-height: 1.5; }

        /* ── Partnership cards ── */
        .partner-card {
            background: rgba(255,255,255,.05);
            border: 1px solid rgba(255,255,255,.1);
            border-radius: 10px; padding: 2rem;
        }
        .partner-card h3 { font-size: 1.2rem; font-weight: 700; margin-bottom: .75rem; }
        .partner-card p  { color: #94a3b8; line-height: 1.7; font-size: .95rem; }
        .partner-card strong { color: var(--color-white); }

        .transparency-note {
            background: rgba(0,191,255,.07);
            border-left: 4px solid var(--color-cyan);
            padding: 1.25rem 1.5rem; border-radius: 0 6px 6px 0;
            margin-top: 2rem;
        }
        .transparency-note p { color: #94a3b8; font-size: .9rem; line-height: 1.6; }
        .transparency-note strong { color: var(--color-cyan); }

        /* ── Track cards ── */
        .track-card {
            background: var(--color-white);
            border-radius: 10px; padding: 2rem;
            box-shadow: 0 2px 8px rgba(0,0,0,.06);
            border-top: 4px solid;
        }
        .track-card-royal  { border-top-color: var(--color-royal); }
        .track-card-emerald{ border-top-color: var(--color-emerald); }
        .track-badge {
            display: inline-block; font-size: .75rem; font-weight: 700;
            padding: .2rem .75rem; border-radius: 20px; margin-bottom: 1rem;
            color: #fff;
        }
        .track-badge-royal   { background: var(--color-royal); }
        .track-badge-emerald { background: var(--color-emerald); }
        .track-card h3 { font-weight: 700; color: var(--color-midnight); margin-bottom: .75rem; font-size: 1.15rem; }
        .track-card p  { color: #64748b; font-size: .9rem; line-height: 1.7; margin-bottom: 1rem; }
        .track-list { list-style: none; padding: 0; }
        .track-list li {
            display: flex; align-items: center; gap: .5rem;
            font-size: .875rem; color: #475569; padding: .3rem 0;
        }
        .track-list li i { color: var(--color-emerald); flex-shrink: 0; }

        .disclaimer {
            background: #fffbeb; border: 1px solid #fcd34d;
            border-radius: 6px; padding: 1rem 1.25rem;
            display: flex; gap: .75rem; align-items: flex-start;
            margin-top: 2rem;
        }
        .disclaimer i { color: #d97706; flex-shrink: 0; margin-top: 2px; }
        .disclaimer p { font-size: .82rem; color: #92400e; line-height: 1.6; margin: 0; }

        /* ── Sector cards ── */
        .sector-card {
            background: var(--color-white);
            border-radius: 10px; padding: 1.75rem;
            box-shadow: 0 2px 8px rgba(0,0,0,.06);
            transition: transform .2s, box-shadow .2s;
        }
        .sector-card:hover { transform: translateY(-4px); box-shadow: 0 8px 24px rgba(0,0,0,.1); }
        .sector-card h3 { font-weight: 700; color: var(--color-midnight); margin-bottom: .5rem; font-size: 1rem; }
        .sector-card p  { font-size: .875rem; color: #64748b; line-height: 1.6; }

        /* ── Welfare cards ── */
        .welfare-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            gap: var(--space-md);
        }
        .welfare-card {
            background: var(--color-white);
            border-radius: 10px; padding: 1.75rem;
            border-top: 3px solid var(--color-cyan);
            box-shadow: 0 2px 8px rgba(0,0,0,.06);
        }
        .welfare-card h4 { font-weight: 700; color: var(--color-midnight); margin-bottom: .4rem; }
        .welfare-card p  { font-size: .85rem; color: #64748b; line-height: 1.6; }

        /* ── CTA ── */
        .cta-section {
            background: linear-gradient(135deg, var(--color-emerald) 0%, #007a40 100%);
            padding: 5rem 0; text-align: center;
        }
        .cta-section h2 { font-size: var(--text-h2); font-weight: 700; color: #fff; margin-bottom: .75rem; }
        .cta-section p  { color: rgba(255,255,255,.85); margin-bottom: 2rem; font-size: 1.05rem; }
        .btn-white {
            display: inline-flex; align-items: center; gap: .5rem;
            background: var(--color-white); color: var(--color-emerald);
            font-weight: 700; padding: .75rem 2rem; border-radius: 4px;
            text-decoration: none; transition: transform .2s, box-shadow .2s;
            box-shadow: 0 4px 14px rgba(0,0,0,.15);
        }
        .btn-white:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(0,0,0,.2); }

        /* ── Footer ── */
        .footer {
            background: #0f172a; padding: 2.5rem 0; text-align: center;
            border-top: 1px solid rgba(255,255,255,.06);
        }
        .footer-brand { color: var(--color-cyan); font-weight: 700; font-size: 1rem; margin-bottom: .5rem; }
        .footer p { color: #475569; font-size: .8rem; line-height: 1.7; }

        /* ── Responsive ── */
        @media (max-width: 767px) {
            .navbar-links { display: none; }
            .hero { padding: 4rem 0 3rem; }
            .hero h1 { font-size: 2rem; }
        }
    </style>
</head>
<body>

{{-- NAVBAR --}}
<nav class="navbar">
    <div class="navbar-inner">
        <a href="#" class="navbar-brand">
            <i data-lucide="shield" style="width:20px;height:20px;"></i>
            FOD &amp; Rilakin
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
        <p class="hero-eyebrow">Forum for Onagi Development</p>
        <h1>
            Progressive, Inclusive &amp; Resilient:<br>
            <span>Building the Onagi Community</span> of Tomorrow.
        </h1>
        <p class="hero-sub">
            A socio-economic empowerment movement dedicated to mobilizing our collective resources for shared prosperity.
        </p>
        <div class="hero-actions">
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
        <div class="section-header">
            <span class="section-label">Who We Are</span>
            <h2>About FOD: Identity &amp; Purpose</h2>
        </div>

        <div class="grid-2-col" style="margin-bottom:3rem;">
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

        <h3 style="font-size:1.25rem;font-weight:700;color:var(--color-midnight);text-align:center;margin-bottom:1.75rem;">The 5 Pillars of the Movement</h3>
        <div class="pillars-grid">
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
        <div class="section-header section-header-dark">
            <span class="section-label section-label-cyan">The Institutional Engine</span>
            <h2>FOD &amp; Rilakin International</h2>
            <p style="color:#94a3b8;">Two complementary entities working in tandem — one governing, one growing.</p>
        </div>

        <div class="grid-2-col">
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

        <div class="transparency-note">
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
        <div class="section-header">
            <span class="section-label">How Participation Works</span>
            <h2>The Dual-Track Capital Model</h2>
            <p>Two clear pathways to participate — choose the level that suits your goals and capacity.</p>
        </div>

        <div class="grid-2-col" style="margin-bottom:2rem;">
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

        <div class="disclaimer">
            <i data-lucide="alert-triangle" style="width:18px;height:18px;"></i>
            <p><strong>Compliance Disclaimer:</strong> This is not a share certificate. It confers no ownership, voting rights, or equity interest in Rilakin International Limited unless explicitly issued under Track 1 terms.</p>
        </div>
    </div>
</section>

{{-- 5. SECTORAL FOCUS --}}
<section id="sectors" class="section section-alt">
    <div class="container">
        <div class="section-header">
            <span class="section-label">Priority Areas</span>
            <h2>Sectoral Focus Areas</h2>
            <p>Targeted investment in sectors with the highest potential for community-wide impact.</p>
        </div>

        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:var(--space-md);">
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
        <div class="section-header">
            <span class="section-label">Mutual Solidarity</span>
            <h2>Members' Welfare Framework</h2>
            <p>The Members' Welfare Fund is a <strong>mutual solidarity mechanism — not charity</strong>. Every contributing member is both a benefactor and a potential beneficiary.</p>
        </div>

        <div class="welfare-grid">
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
    <div class="container">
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

<script>lucide.createIcons();</script>
</body>
</html>
