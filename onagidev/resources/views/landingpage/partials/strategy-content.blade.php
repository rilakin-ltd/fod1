<section class="section section-alt" id="strategy">
    <div class="container">
        <div class="section-header reveal">
            <span class="section-label">Strategic Framework</span>
            <h2>Challenges &amp; Strategic Solutions</h2>
            <p>Our approach is grounded in the issues identified at the Galamoro inaugural meeting and the remedies agreed by members.</p>
        </div>

        <div class="issues-grid reveal reveal-stagger">
            @foreach([
                ['trending-down', 'Underdevelopment', 'Set and focus on short, medium, and long-term objectives, putting Onagi community interests first.'],
                ['user-x', 'Negative Profiling', 'Address youth behaviour, define the role of professionals in behaviour change, tame appetite for public resources, and cultivate virtuous value systems.'],
                ['building-2', 'Depleted Economies', 'Drive behaviour and attitude change, balance export promotion with import substitution, and pursue comparative advantage in what we do best.'],
                ['compass', 'Clarity of Purpose', 'Draw a roadmap with clear action points, timeframes, and rules of engagement. Undertake SWOT/SCWOTRIPEL analysis leading to bankable projects.'],
                ['history', 'Linking Past & Future', 'Interrogate past initiatives, revive collapsed enterprises, align CIDPs to priority sectors and value chains, and strengthen inter-county collaboration.'],
                ['handshake', 'Professional Engagement', 'Build professional consensus before political engagement. Form expert clusters pooling intellectual and financial capital, with diaspora membership.'],
            ] as [$icon, $title, $remedy])
            <div class="issue-card">
                <i data-lucide="{{ $icon }}" class="plain-icon issue-card-icon" style="width:20px;height:20px;"></i>
                <div>
                <h4>{{ $title }}</h4>
                <p><strong>Proposed Solution:</strong> {{ $remedy }}</p>
                </div>
            </div>
            @endforeach
        </div>

        <h3 class="section-subtitle reveal" style="margin-top:3.5rem;">Economic &amp; Regional Strategy</h3>
        <div class="strategy-grid reveal reveal-stagger">
            <div class="strategy-card">
                <h4>Import Substitution &amp; Export Promotion</h4>
                <p>A dual economic approach, reducing imports into the region while producing surplus for export beyond Nyanza, to grow local cash flow and build resilient local economies.</p>
            </div>
            <div class="strategy-card">
                <h4>CIDP &amp; County Plan Alignment</h4>
                <p>Using County Integrated Development Plans and County Strategic Plans as entry points to mainstream FOD priorities into local government development agendas.</p>
            </div>
            <div class="strategy-card">
                <h4>Lake Region Economic Blueprint</h4>
                <p>Aligning FOD aspirations with the LREB strategy, leveraging economies of scale, shared resources, and Lake Victoria assets across the Lake Region Economic Block.</p>
            </div>
            <div class="strategy-card">
                <h4>SWOT &amp; Bankable Projects</h4>
                <p>Conducting regional SWOT/SCWOTRIPEL analysis to strategically guide the initiative toward actionable, bankable projects with clear deliverables and timelines.</p>
            </div>
            <div class="strategy-card">
                <h4>Revival of Collapsed Enterprises</h4>
                <p>A broad strategic commitment to reviving stalled and collapsed economic enterprises - ginneries, breweries, textile industries, and other productive assets across the region.</p>
            </div>
            <div class="strategy-card">
                <h4>Expert &amp; Professional Clusters</h4>
                <p>Forming clusters of professionals and practitioners who pool intellectual and financial capital, invest together, and leverage government links to identify opportunities.</p>
            </div>
            <div class="strategy-card">
                <h4>Diaspora Chapter</h4>
                <p>Engaging Onagi members abroad, across the US, Europe, Africa, and Asia, as a distinct chapter contributing networks, capital, skills, and market access back to the homeland.</p>
            </div>
            <div class="strategy-card">
                <h4>Investment Climate</h4>
                <p>Addressing unfavourable investment conditions, not just capital shortages, by improving the enabling environment for enterprise and local business ownership.</p>
            </div>
        </div>
    </div>
</section>
