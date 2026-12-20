<section id="about" class="section">
    <div class="container">
        <div class="section-header reveal">
            <span class="section-label">Who We Are</span>
            <h2>About FOD: Identity &amp; Purpose</h2>
        </div>

        <div class="grid-2-col reveal reveal-stagger" style="margin-bottom:3.5rem;">
            <div class="about-card about-card-emerald">
                <div class="about-card-header">
                    <div class="icon-circle icon-circle-emerald">
                        <i data-lucide="map-pin" style="width:22px;height:22px;"></i>
                    </div>
                    <h3>Our Origin</h3>
                </div>
                <p>
                    FOD was founded at the historic <strong>2017 Galamoro meeting at Enigma Resort, Kisumu</strong> - a gathering that laid the foundation for a non-political forum focused on critical discussion, economic empowerment, and social transformation of the Onagi community.
                </p>
            </div>
            <div class="about-card about-card-royal">
                <div class="about-card-header">
                    <div class="icon-circle icon-circle-royal">
                        <i data-lucide="target" style="width:22px;height:22px;"></i>
                    </div>
                    <h3>Our Mission</h3>
                </div>
                <p>
                    To serve as a non-political platform that drives critical discourse, mobilizes collective resources, and catalyzes economic and social transformation for every member of the Onagi community, at home and in the diaspora.
                </p>
            </div>
        </div>

        <h3 class="section-subtitle reveal">The 5 Pillars of the Movement</h3>
        <div class="pillars-grid reveal reveal-stagger">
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
