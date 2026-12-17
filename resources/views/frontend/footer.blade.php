@php
    $company = App\Models\CompanyDetails::first();
    $footerLocations = App\Models\Location::where('status', 1)->orderBy('sort_order')->take(4)->get();

    // Footer logo: uploaded footer logo, else the company logo (same source as the header), else built-in SVG badge.
    $footerLogoUrl = null;
    if ($company?->footer_logo && file_exists(public_path('uploads/company/' . $company->footer_logo))) {
        $footerLogoUrl = asset('uploads/company/' . $company->footer_logo);
    } elseif ($company?->company_logo) {
        $footerLogoUrl = file_exists(public_path('resources/frontend/img/company-logo.png'))
            ? asset('resources/frontend/img/company-logo.png')
            : asset('uploads/company/' . $company->company_logo);
    }
@endphp
<footer class="site-footer">
    <div class="container-x">
        <div class="footer-grid">
            <div class="footer-brand">
                <a href="{{ route('frontend.home') }}" @spa class="logo-wrap footer-logo-link" style="margin-bottom:16px">
                    @if($footerLogoUrl)
                        <img src="{{ $footerLogoUrl }}" alt="{{ $company->company_name ?? 'Pili Pili Chicken' }}" class="footer-logo-img" loading="lazy" decoding="async">
                    @else
                        <span class="logo-badge" aria-hidden="true">
                            <svg width="30" height="30" viewBox="0 0 64 64"><path d="M20 46 C15 32 24 19 40 14 C34 24 37 32 45 37 C35 40 29 44 28 51 C27 57 22 54 20 46 Z" fill="#FFC531"/><path d="M40 14 C42 8 46 5 51 5" fill="none" stroke="#7BC47F" stroke-width="4" stroke-linecap="round"/></svg>
                        </span>
                        <span class="logo-text"><span class="l1" style="color:var(--cream)">PILI PILI</span><span class="l2">CHICKEN</span></span>
                    @endif
                </a>
                <p>Flame-grilled peri-peri chicken, juicy burgers and wings with proper personality. Come hungry, leave happy — that's the rule here.</p>
                <div class="social-row">
                    @if($company?->facebook)<a href="{{ $company->facebook }}" target="_blank" rel="noopener" aria-label="Facebook"><i class="bi bi-facebook"></i></a>@endif
                    @if($company?->instagram)<a href="{{ $company->instagram }}" target="_blank" rel="noopener" aria-label="Instagram"><i class="bi bi-instagram"></i></a>@endif
                    @if($company?->youtube)<a href="{{ $company->youtube }}" target="_blank" rel="noopener" aria-label="YouTube"><i class="bi bi-youtube"></i></a>@endif
                    @if($company?->twitter)<a href="{{ $company->twitter }}" target="_blank" rel="noopener" aria-label="X / Twitter"><i class="bi bi-twitter-x"></i></a>@endif
                    @if($company?->tiktok)<a href="{{ $company->tiktok }}" target="_blank" rel="noopener" aria-label="TikTok"><i class="bi bi-tiktok"></i></a>@endif
                    @if($company?->linkedin)<a href="{{ $company->linkedin }}" target="_blank" rel="noopener" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a>@endif
                </div>
            </div>

            <div>
                <h2>Explore</h2>
                <a href="{{ route('frontend.menu') }}" @spa>Our Menu</a>
                <a href="{{ route('frontend.about') }}" @spa>Our Story</a>
                <a href="{{ route('frontend.offers') }}" @spa>Offers &amp; What's On</a>
                <a href="{{ route('frontend.gallery') }}" @spa>Gallery</a>
                <a href="{{ route('frontend.franchising') }}" @spa>Franchising</a>
                <a href="{{ route('frontend.contact') }}" @spa>Contact Us</a>
                <a href="{{ route('frontend.locations') }}" @spa>All Locations</a>
            </div>

            <div>
                <h2>Our Restaurants</h2>
                @forelse($footerLocations as $loc)
                    <a href="{{ route('frontend.location.show', $loc->slug) }}" @spa>{{ $loc->name }}{{ $loc->city ? ' — ' . $loc->city : '' }}</a>
                @empty
                    <a href="{{ route('frontend.locations') }}" @spa>Find your nearest</a>
                @endforelse
            </div>

            <div class="footer-contact">
                <h2>Say Hello</h2>
                @if($company?->address1)<p><i class="bi bi-geo-alt-fill"></i><span>{{ $company->address1 }}{{ $company->address2 ? ', ' . $company->address2 : '' }}</span></p>@endif
                @if($company?->phone1)<p><i class="bi bi-telephone-fill"></i><a href="tel:{{ preg_replace('/\s+/', '', $company->phone1) }}" style="display:inline;padding:0">{{ $company->phone1 }}</a></p>@endif
                @if($company?->email1)<p><i class="bi bi-envelope-fill"></i><a href="mailto:{{ $company->email1 }}" style="display:inline;padding:0">{{ $company->email1 }}</a></p>@endif
                @if($company?->opening_time)<p><i class="bi bi-clock-fill"></i><span>{{ $company->opening_time }}</span></p>@endif
                <form class="newsletter-form pili-form" method="POST" action="{{ route('frontend.subscribe') }}" style="margin-top:18px;max-width:320px">
                    @csrf
                    <input type="email" name="email" required placeholder="Email for tasty news" aria-label="Email address">
                    <button type="submit" class="btn btn-yellow btn-sm" aria-label="Subscribe"><i class="bi bi-send-fill"></i></button>
                </form>
            </div>
        </div>

        <div class="footer-bottom">
            <span>© {{ date('Y') }} {{ $company->company_name ?? 'Pili Pili Chicken' }}. All rights reserved.</span>
            <span>
                <a href="{{ route('frontend.privacy') }}" @spa style="display:inline;padding:0;margin-right:14px">Privacy Policy</a>
                <a href="{{ route('frontend.terms') }}" @spa style="display:inline;padding:0">Terms &amp; Conditions</a>
            </span>
            <span class="hand">made fresh, served loud 🌶️</span>
            <span class="footer-credit">Flame-crafted by <a href="https://mentosoftware.co.uk/" target="_blank" rel="noopener">Mento Software</a></span>
        </div>
    </div>
</footer>
