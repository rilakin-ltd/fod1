<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FOD – Forum for Onagi Development</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body>

    {{-- ===================== NAVBAR ===================== --}}
    <nav class="bg-midnight" style="position:sticky;top:0;z-index:100;">
        <div class="container" style="display:flex;align-items:center;justify-content:space-between;padding-top:var(--space-sm);padding-bottom:var(--space-sm);">
            <span style="font-weight:700;font-size:1.25rem;color:var(--color-cyan);">FOD &amp; Rilakin</span>
            <div style="display:flex;gap:var(--space-md);">
                <a href="#about" style="color:var(--color-white);text-decoration:none;font-size:.9rem;">About</a>
                <a href="#partnership" style="color:var(--color-white);text-decoration:none;font-size:.9rem;">Partnership</a>
                <a href="#model" style="color:var(--color-white);text-decoration:none;font-size:.9rem;">Model</a>
                <a href="#sectors" style="color:var(--color-white);text-decoration:none;font-size:.9rem;">Sectors</a>
                <a href="#welfare" style="color:var(--color-white);text-decoration:none;font-size:.9rem;">Welfare</a>
            </div>
        </div>
    </nav>

    {{-- ===================== 1. HERO ===================== --}}
    <section class="bg-midnight" style="padding:var(--space-xl) 0;text-align:center;">
        <div class="container">
            <p style="color:var(--color-emerald);font-weight:600;letter-spacing:.1em;text-transform:uppercase;font-size:.85rem;margin-bottom:var(--space-sm);">Forum for Onagi Development</p>
            <h1 style="font-size:var(--text-h1);font-weight:700;color:var(--color-white);line-height:1.2;max-width:800px;margin:0 auto var(--space-md);">
                Progressive, Inclusive, and Resilient:<br>Building the Onagi Community of Tomorrow.
            </h1>
            <p style="color:#94a3b8;font-size:1.1rem;max-width:600px;margin:0 auto var(--space-lg);">
                A socio-economic empowerment movement dedicated to mobilizing our collective resources for shared prosperity.
            </p>
            <div style="display:flex;gap:var(--space-md);justify-content:center;flex-wrap:wrap;">
                <a href="#about" class="btn btn-primary" style="text-decoration:none;">Become a Member</a>
                <a href="#model" class="btn" style="background:transparent;border:2px solid var(--color-cyan);color:var(--color-cyan);text-decoration:none;">Understand Our Model</a>
            </div>
        </div>
    </section>

    {{-- ===================== 2. ABOUT FOD ===================== --}}
    <section id="about" style="padding:var(--space-xl) 0;">
        <div class="container">
            <p style="color:var(--color-emerald);font-weight:600;text-transform:uppercase;font-size:.85rem;letter-spacing:.1em;margin-bottom:var(--space-sm);">Who We Are</p>
            <h2 style="font-size:var(--text-h2);font-weight:700;color:var(--color-midnight);margin-bottom:var(--space-md);">About FOD: Identity &amp; Purpose</h2>

            <div class="grid-2-col" style="gap:var(--space-lg);margin-bottom:var(--space-lg);">
                <div>
                    <h3 style="font-size:var(--text-h3);font-weight:600;color:var(--color-midnight);margin-bottom:var(--space-sm);">Our Origin</h3>
                    <p style="color:var(--color-text);">
                        FOD was founded at the historic <strong>2017 Galamoro meeting at Enigma Resort, Kisumu</strong> — a gathering that laid the foundation for a non-political forum focused on critical discussion, economic empowerment, and social transformation of the Onagi community.
                    </p>
                </div>
                <div>
                    <h3 style="font-size:var(--text-h3);font-weight:600;color:var(--color-midnight);margin-bottom:var(--space-sm);">Our Mission</h3>
                    <p style="color:var(--color-text);">
                        To serve as a non-political platform that drives critical discourse, mobilizes collective resources, and catalyzes economic and social transformation for every member of the Onagi community — at home and in the diaspora.
                    </p>
                </div>
            </div>

            <h3 style="font-size:var(--text-h3);font-weight:600;color:var(--color-midnight);margin-bottom:var(--space-md);text-align:center;">The 5 Pillars of the Movement</h3>
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:var(--space-md);">
                @foreach([
                    ['🌾','Food','Ensuring food security and agricultural transformation'],
                    ['👕','Clothing','Dignified living standards for all members'],
                    ['🏠','Shelter','Access to affordable and decent housing'],
                    ['🏥','Healthcare','Community health and wellness programs'],
                    ['📚','Education','Bursaries, scholarships, and skills development'],
                ] as [$icon, $title, $desc])
                <div class="card" style="text-align:center;border-top-color:var(--color-emerald);">
                    <div style="font-size:2rem;margin-bottom:var(--space-sm);">{{ $icon }}</div>
                    <h4 style="font-weight:700;color:var(--color-midnight);margin-bottom:var(--space-xs);">{{ $title }}</h4>
                    <p style="font-size:.85rem;color:var(--color-text);">{{ $desc }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ===================== 3. FOD & RILAKIN PARTNERSHIP ===================== --}}
    <section id="partnership" style="padding:var(--space-xl) 0;background:var(--color-midnight);">
        <div class="container">
            <p style="color:var(--color-cyan);font-weight:600;text-transform:uppercase;font-size:.85rem;letter-spacing:.1em;margin-bottom:var(--space-sm);">The Institutional Engine</p>
            <h2 style="font-size:var(--text-h2);font-weight:700;color:var(--color-white);margin-bottom:var(--space-lg);">FOD &amp; Rilakin International</h2>

            <div class="grid-2-col" style="gap:var(--space-lg);margin-bottom:var(--space-lg);">
                <div class="card">
                    <h3 style="font-size:var(--text-h3);font-weight:700;color:var(--color-royal);margin-bottom:var(--space-sm);">🏛 FOD</h3>
                    <p style="color:var(--color-text);">Provides <strong>community governance</strong> and manages the <strong>Members' Welfare Fund</strong>. FOD is the democratic heart of the movement — setting direction, ensuring accountability, and protecting member interests.</p>
                </div>
                <div class="card">
                    <h3 style="font-size:var(--text-h3);font-weight:700;color:var(--color-emerald);margin-bottom:var(--space-sm);">🚀 Rilakin International Ltd</h3>
                    <p style="color:var(--color-text);">Serves as the <strong>commercial vehicle</strong> to drive investment and generate returns. Rilakin translates the community's pooled capital into real economic activity across priority sectors.</p>
                </div>
            </div>

            <div style="background:rgba(255,255,255,.07);border-left:4px solid var(--color-cyan);padding:var(--space-md);border-radius:4px;">
                <p style="color:#cbd5e1;font-size:.9rem;">
                    <strong style="color:var(--color-cyan);">Transparency Note:</strong>
                    FOD is transitioning to a formal legal entity (Society / Company Limited by Guarantee) to ensure institutional safety, asset protection, and long-term sustainability for all members.
                </p>
            </div>
        </div>
    </section>

    {{-- ===================== 4. DUAL-TRACK CAPITAL MODEL ===================== --}}
    <section id="model" style="padding:var(--space-xl) 0;">
        <div class="container">
            <p style="color:var(--color-emerald);font-weight:600;text-transform:uppercase;font-size:.85rem;letter-spacing:.1em;margin-bottom:var(--space-sm);">How Participation Works</p>
            <h2 style="font-size:var(--text-h2);font-weight:700;color:var(--color-midnight);margin-bottom:var(--space-lg);">The Dual-Track Capital Model</h2>

            <div class="grid-2-col" style="gap:var(--space-lg);margin-bottom:var(--space-lg);">
                <div class="card" style="border-top-color:var(--color-royal);">
                    <div style="display:flex;align-items:center;gap:var(--space-sm);margin-bottom:var(--space-sm);">
                        <span style="background:var(--color-royal);color:#fff;font-weight:700;padding:.25rem .75rem;border-radius:20px;font-size:.85rem;">Track 1</span>
                        <h3 style="font-weight:700;color:var(--color-midnight);">Equity Participation</h3>
                    </div>
                    <p style="color:var(--color-text);margin-bottom:var(--space-sm);">For <strong>Active Full Members</strong> to acquire shares in Rilakin International Limited. Participate in the commercial growth of the movement with equity ownership.</p>
                    <ul style="color:var(--color-text);padding-left:var(--space-md);font-size:.9rem;">
                        <li>Share acquisition in Rilakin</li>
                        <li>Voting rights in commercial decisions</li>
                        <li>Dividend participation</li>
                    </ul>
                </div>
                <div class="card" style="border-top-color:var(--color-emerald);">
                    <div style="display:flex;align-items:center;gap:var(--space-sm);margin-bottom:var(--space-sm);">
                        <span style="background:var(--color-emerald);color:#fff;font-weight:700;padding:.25rem .75rem;border-radius:20px;font-size:.85rem;">Track 2</span>
                        <h3 style="font-weight:700;color:var(--color-midnight);">Subscription (Kitty)</h3>
                    </div>
                    <p style="color:var(--color-text);margin-bottom:var(--space-sm);">Contribute to the <strong>Members' Kitty</strong> without equity risk. Governed by the Law of Contract Act — a safe, accessible entry point for all members.</p>
                    <ul style="color:var(--color-text);padding-left:var(--space-md);font-size:.9rem;">
                        <li>No equity risk</li>
                        <li>Access to welfare benefits</li>
                        <li>Governed by contract law</li>
                    </ul>
                </div>
            </div>

            <div style="background:#fef3c7;border:1px solid #f59e0b;padding:var(--space-md);border-radius:4px;font-size:.85rem;color:#92400e;">
                <strong>⚠ Compliance Disclaimer:</strong>
                This is not a share certificate. It confers no ownership, voting rights, or equity interest in Rilakin International Limited unless explicitly issued under Track 1 terms.
            </div>
        </div>
    </section>

    {{-- ===================== 5. SECTORAL FOCUS ===================== --}}
    <section id="sectors" style="padding:var(--space-xl) 0;background:#f1f5f9;">
        <div class="container">
            <p style="color:var(--color-emerald);font-weight:600;text-transform:uppercase;font-size:.85rem;letter-spacing:.1em;margin-bottom:var(--space-sm);">Priority Areas</p>
            <h2 style="font-size:var(--text-h2);font-weight:700;color:var(--color-midnight);margin-bottom:var(--space-lg);">Sectoral Focus Areas</h2>

            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:var(--space-md);">
                @foreach([
                    ['🌱','Agricultural Transformation','Modernizing value chains in Sorghum, Cassava, Dairy, and Poultry for sustainable food security and income.'],
                    ['💻','ICT &amp; Data','Leveraging the <strong>www.onagi.net</strong> platform for market information, member connectivity, and digital commerce.'],
                    ['🏗','Entrepreneurship','Reviving collapsed economic enterprises and providing business incubation support for community members.'],
                    ['🧠','Behavioral Change','Using the IPC Framework to instill positive mindsets, reduce dependency, and build a culture of enterprise.'],
                ] as [$icon, $title, $desc])
                <div class="card">
                    <div style="font-size:2rem;margin-bottom:var(--space-sm);">{{ $icon }}</div>
                    <h3 style="font-size:1.1rem;font-weight:700;color:var(--color-midnight);margin-bottom:var(--space-xs);">{!! $title !!}</h3>
                    <p style="font-size:.9rem;color:var(--color-text);">{!! $desc !!}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ===================== 6. WELFARE FRAMEWORK ===================== --}}
    <section id="welfare" style="padding:var(--space-xl) 0;">
        <div class="container">
            <p style="color:var(--color-emerald);font-weight:600;text-transform:uppercase;font-size:.85rem;letter-spacing:.1em;margin-bottom:var(--space-sm);">Mutual Solidarity</p>
            <h2 style="font-size:var(--text-h2);font-weight:700;color:var(--color-midnight);margin-bottom:var(--space-sm);">Members' Welfare Framework</h2>
            <p style="color:var(--color-text);max-width:640px;margin-bottom:var(--space-lg);">
                The Members' Welfare Fund is a <strong>mutual solidarity mechanism — not charity</strong>. Every contributing member is both a benefactor and a potential beneficiary.
            </p>

            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:var(--space-md);">
                @foreach([
                    ['🕊','Bereavement Support','Financial assistance during the loss of a member or immediate family.'],
                    ['🏥','Serious Illness','Support for members facing critical medical situations.'],
                    ['🎓','Education Bursaries','Scholarships and bursaries for members\' children and dependants.'],
                    ['🆘','Disaster Support','Emergency relief for members affected by natural or personal disasters.'],
                ] as [$icon, $title, $desc])
                <div class="card" style="border-top-color:var(--color-cyan);">
                    <div style="font-size:1.75rem;margin-bottom:var(--space-sm);">{{ $icon }}</div>
                    <h4 style="font-weight:700;color:var(--color-midnight);margin-bottom:var(--space-xs);">{{ $title }}</h4>
                    <p style="font-size:.85rem;color:var(--color-text);">{{ $desc }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ===================== CTA BANNER ===================== --}}
    <section class="bg-emerald" style="padding:var(--space-xl) 0;text-align:center;">
        <div class="container">
            <h2 style="font-size:var(--text-h2);font-weight:700;color:var(--color-white);margin-bottom:var(--space-sm);">Ready to Join the Movement?</h2>
            <p style="color:rgba(255,255,255,.85);margin-bottom:var(--space-lg);">Be part of a community building prosperity together — one contribution at a time.</p>
            <a href="#" class="btn" style="background:var(--color-white);color:var(--color-emerald);font-weight:700;text-decoration:none;">Join the Movement</a>
        </div>
    </section>

    {{-- ===================== FOOTER ===================== --}}
    <footer class="bg-midnight" style="padding:var(--space-lg) 0;text-align:center;">
        <div class="container">
            <p style="color:#64748b;font-size:.85rem;">
                &copy; {{ date('Y') }} Forum for Onagi Development (FOD) &amp; Rilakin International Limited. All rights reserved.
            </p>
            <p style="color:#475569;font-size:.75rem;margin-top:var(--space-xs);">
                This website does not constitute a share offer. Participation is subject to FOD membership terms and applicable Kenyan law.
            </p>
        </div>
    </footer>

</body>
</html>
