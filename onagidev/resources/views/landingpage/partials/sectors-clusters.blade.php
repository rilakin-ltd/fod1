@php
    $sectorClusters = [
        ['sprout',         'icon-circle-emerald', 15, 'Agriculture / Livestock / Fisheries', 'Agricultural modernization, value chains in Sorghum, Cassava, Dairy, Poultry, and fisheries across all four counties.'],
        ['factory',        'icon-circle-royal',   11, 'Trade, Industry &amp; Spatial Planning', 'Reviving collapsed enterprises, manufacturing hubs, motorbike assembly, textile revival, breweries, and spatial economic planning.'],
        ['camera',         'icon-circle-amber',   11, 'Culture, Heritage, Tourism &amp; Behavior Change', 'IPC framework for positive mindset, youth mentorship, tourism marketing, attitude transformation, and preserving Onagi cultural heritage.'],
        ['landmark',       'icon-circle-cyan',     7, 'Finance, Banking &amp; Cooperatives', 'SACCO formation, MFI growth, cooperative societies, and the SACCO > MFI > community bank pathway for resource mobilization.'],
        ['monitor',        'icon-circle-cyan',     7, 'ICT &amp; Data Management', 'The www.onagidev.net platform, digital villages, market information systems, and regional ICT connectivity.'],
        ['droplets',       'icon-circle-cyan',     2, 'Water, Forestry &amp; Wildlife', 'Strategic water partnerships, agroforestry, natural resource management, and environmental conservation.'],
        ['zap',            'icon-circle-amber',    2, 'Energy', 'Waste-to-energy projects, renewable energy, and energy solutions for productive sectors.'],
        ['heart-pulse',    'icon-circle-royal',    2, 'Health Beyond Welfare', 'Specialist hospitals, regional health ICT, improving doctor-patient ratios (1:40,000), and health infrastructure investment.'],
        ['route',          'icon-circle-royal',    0, 'Infrastructure', 'Roads, waterways, Lake Victoria ring road concept, and transport infrastructure linking counties.'],
        ['graduation-cap', 'icon-circle-emerald',  0, 'Education &amp; TIVET / HRD', 'TIVET skills development, centres of excellence, academic support, scholarships, and human resource development.'],
        ['mountain',       'icon-circle-amber',    0, 'Mining', 'Identified as an emerging cluster for future exploration and resource assessment.'],
    ];
@endphp

<section id="sectors" class="section section-alt">
    <div class="container">
        <div class="section-header reveal">
            <span class="section-label">Priority Clusters</span>
            <h2>Sector &amp; Theme Clusters</h2>
            <p>Eleven sector clusters identified at the Galamoro inaugural meeting, ranked by member priority scores from wall discussions.</p>
        </div>
        <div class="sectors-clusters-grid reveal reveal-stagger">
            @foreach($sectorClusters as [$icon, $iconClass, $score, $title, $desc])
            <div class="sector-cluster-card">
                @if($score > 0)
                <span class="priority-badge priority-{{ $score >= 10 ? 'high' : ($score >= 5 ? 'mid' : 'low') }}">Score: {{ $score }}</span>
                @else
                <span class="priority-badge priority-emerging">Emerging</span>
                @endif
                <div class="icon-circle {{ $iconClass }}">
                    <i data-lucide="{{ $icon }}" style="width:22px;height:22px;"></i>
                </div>
                <h3>{!! $title !!}</h3>
                <p>{{ $desc }}</p>
            </div>
            @endforeach
        </div>
        <div class="highlight-box reveal">
            <p><strong>Finance pathway:</strong> The Galamoro report envisions a progression from SACCO formation > Micro Finance Institution (MFI) > community bank, creating a regional financial facility to support entrepreneurship and bankable projects.</p>
        </div>
    </div>
</section>
