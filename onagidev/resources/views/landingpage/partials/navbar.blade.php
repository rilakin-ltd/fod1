<nav class="navbar{{ !empty($navbarScrolled) ? ' scrolled' : '' }}" id="navbar" aria-label="Main navigation" role="navigation">
    <div class="navbar-inner">
        <a href="{{ url('/') }}" class="navbar-brand">
            <span class="navbar-brand-icon">
                <i data-lucide="shield" style="width:18px;height:18px;"></i>
            </span>
            Forum for Onagi Development
        </a>
        <div class="navbar-links">
            <a href="{{ url('/') }}">Home</a>
            <a href="{{ url('/about') }}">About</a>
            <a href="{{ url('/#vision') }}">Vision</a>
            <a href="{{ url('/#strategy') }}">Strategy</a>
            <a href="{{ url('/#partnership') }}">Partnership</a>
            <a href="{{ url('/#sectors') }}">Sectors</a>
            <a href="{{ url('/#counties') }}">Counties</a>
            <a href="{{ url('/#welfare') }}">Welfare</a>
            <!-- <a href="{{ url('/#about') }}" class="navbar-cta">Join FOD</a> -->
        </div>
    </div>
</nav>
