@php $company = App\Models\CompanyDetails::first(); @endphp
<header class="site-header">
    <div class="container-x">
        <a href="{{ route('frontend.home') }}" @spa class="logo-wrap" aria-label="Pili Pili Chicken home">
            @if($company?->company_logo)
                <span class="logo-badge" style="background:#fff;overflow:hidden;padding:4px"><img src="{{ file_exists(public_path('resources/frontend/img/company-logo.png')) ? asset('resources/frontend/img/company-logo.png') : asset('uploads/company/' . $company->company_logo) }}" alt="Pili Pili Chicken" width="70" height="70" decoding="async" style="width:100%;height:100%;object-fit:contain"></span>
            @else
                <span class="logo-badge" aria-hidden="true">
                    <svg width="30" height="30" viewBox="0 0 64 64"><path d="M20 46 C15 32 24 19 40 14 C34 24 37 32 45 37 C35 40 29 44 28 51 C27 57 22 54 20 46 Z" fill="#FFC531"/><path d="M40 14 C42 8 46 5 51 5" fill="none" stroke="#7BC47F" stroke-width="4" stroke-linecap="round"/></svg>
                </span>
            @endif
            <span class="logo-text">
                <span class="l1">PILI PILI</span>
                <span class="l2">CHICKEN</span>
                <span class="scribble">flame-grilled fun!</span>
            </span>
        </a>

        <button class="nav-toggle" type="button" aria-label="Toggle menu" aria-expanded="false">☰</button>

        <nav class="main-nav" aria-label="Main navigation">
            <ul>
                <li><a href="{{ route('frontend.home') }}" @spa class="{{ request()->routeIs('frontend.home') ? 'active' : '' }}">Home</a></li>
                <li><a href="{{ route('frontend.menu') }}" @spa class="{{ request()->routeIs('frontend.menu') ? 'active' : '' }}">Menu</a></li>
                <li><a href="{{ route('frontend.about') }}" @spa class="{{ request()->routeIs('frontend.about') ? 'active' : '' }}">Our Story</a></li>
                <li><a href="{{ route('frontend.locations') }}" @spa class="{{ request()->routeIs('frontend.locations') || request()->routeIs('frontend.location.show') ? 'active' : '' }}">Locations</a></li>
                <li><a href="{{ route('frontend.offers') }}" @spa class="{{ request()->routeIs('frontend.offers') ? 'active' : '' }}">Offers</a></li>
                <li><a href="{{ route('frontend.gallery') }}" @spa class="{{ request()->routeIs('frontend.gallery') ? 'active' : '' }}">Gallery</a></li>
                <li><a href="{{ route('frontend.contact') }}" @spa class="{{ request()->routeIs('frontend.contact') ? 'active' : '' }}">Contact</a></li>
            </ul>
        </nav>

        <a href="{{ route('frontend.locations') }}" @spa class="btn btn-chilli btn-sm header-cta"><i class="bi bi-geo-alt-fill"></i> Find a Restaurant</a>
    </div>
</header>
