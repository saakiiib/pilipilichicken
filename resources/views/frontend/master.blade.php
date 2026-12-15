<!DOCTYPE html>
<html lang="en">

@php
    $company = App\Models\CompanyDetails::firstOrCreate();
@endphp

<head>
    <meta charset="utf-8">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="language" content="English">

    <meta name="author" content="{{ $company->company_name ?? 'Pili Pili Chicken' }}">

    <meta name="revisit-after" content="7 days">

    <link rel="alternate" hreflang="en-GB" href="{{ url()->current() }}">

    <link rel="canonical" href="{{ url()->current() }}">

    {!! SEOMeta::generate() !!}
    {!! OpenGraph::generate() !!}
    {!! Twitter::generate() !!}

    <script type="application/ld+json">
        {
            "@@context": "https://schema.org",
            "@type": "FastFoodRestaurant",
            "name": "{{ $company->company_name ?? config('app.name') }}",
            "image": "{{ $company->company_logo ? asset('uploads/company/' . $company->company_logo) : asset('favicon.svg') }}",
            "description": "{{ $company->meta_description ?? 'Flame-grilled peri-peri chicken, burgers, wings and good times.' }}",
            "servesCuisine": ["Chicken", "Peri-Peri", "Fast Food"],
            "priceRange": "{{ $company->currency ?? '£' }}",
            "url": "{{ url('/') }}",
            "telephone": "{{ $company->phone1 ?? '' }}",
            "email": "{{ $company->email1 ?? '' }}",
            "address": {
                "@type": "PostalAddress",
                "streetAddress": "{{ $company->address1 ?? '' }}",
                "addressLocality": "{{ $company->city ?? '' }}",
                "postalCode": "{{ $company->postcode ?? '' }}",
                "addressCountry": "GB"
            }
        }
    </script>

    @yield('ld-json')

    @if (!empty($company->google_site_verification))
        <meta name="google-site-verification" content="{{ $company->google_site_verification }}">
    @endif

    @if (!empty($company->google_analytics))
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ $company->google_analytics }}"></script>
        <script>
            window.dataLayer = window.dataLayer || [];

            function gtag() {
                dataLayer.push(arguments);
            }
            gtag('js', new Date());
            gtag('config', '{{ $company->google_analytics }}');
        </script>
    @endif

    @if (!empty($company->google_tag_manager))
        <script>
            (function(w, d, s, l, i) {
                w[l] = w[l] || [];
                w[l].push({
                    'gtm.start': new Date().getTime(),
                    event: 'gtm.js'
                });
                var f = d.getElementsByTagName(s)[0],
                    j = d.createElement(s),
                    dl = l == 'dataLayer' ? '' : '&l=' + l;
                j.async = true;
                j.src =
                    'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
                f.parentNode.insertBefore(j, f);
            })(window, document, 'script', 'dataLayer', '{{ $company->google_tag_manager }}');
        </script>
    @endif

    @if (!empty($company->facebook_pixel_id))
        <script>
            ! function(f, b, e, v, n, t, s) {
                if (f.fbq) return;
                n = f.fbq = function() {
                    n.callMethod ?
                        n.callMethod.apply(n, arguments) : n.queue.push(arguments)
                };
                if (!f._fbq) f._fbq = n;
                n.queue = [];
                t = b.createElement(e);
                t.async = !0;
                t.src = v;
                s = b.getElementsByTagName(e)[0];
                s.parentNode.insertBefore(t, s)
            }(window,
                document, 'script', 'https://connect.facebook.net/en_US/fbevents.js');
            fbq('init', '{{ $company->facebook_pixel_id }}');
            fbq('track', 'PageView');
        </script>
    @endif

    @if (!empty($company->fav_icon))
        <link rel="icon" href="{{ asset('uploads/company/' . $company->fav_icon) }}" sizes="48x48" type="image/svg+xml">
    @else
        <link rel="icon" href="{{ asset('favicon.svg') }}" sizes="48x48" type="image/svg+xml">
    @endif

    @if (file_exists(public_path('.well-known/ard.json')))
        <link rel="ard" href="{{ asset('.well-known/ard.json') }}">
    @endif

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    {{-- Performance (PageSpeed): preload the actual font files so text
         (incl. the hero H1, the mobile LCP element) paints with the
         right fonts early instead of after the CSS chain finishes. --}}
    <link rel="preload" href="https://fonts.gstatic.com/s/anton/v27/1Ptgg87LROyAm3Kz-C8.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="https://fonts.gstatic.com/s/caveat/v23/Wnz6HAc5bAfYB2Q7ZjYY.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="https://fonts.gstatic.com/s/nunitosans/v19/pe0AMImSLYBIv1o4X1M8ce2xCx3yop4tQpF_MeTm0lfUVwoNnq4CLz0_kJ3xzA.woff2" as="font" type="font/woff2" crossorigin>

    {{-- Performance (PageSpeed): Google Fonts, Bootstrap CSS and
         Bootstrap Icons are loaded without render-blocking (preload +
         onload swap). pilipili.css below stays blocking because it
         carries the above-the-fold design/layout. --}}
    <link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Anton&family=Caveat:wght@600;700&family=Nunito+Sans:opsz,wght@6..12,400;6..12,600;6..12,700;6..12,800;6..12,900&display=swap" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link href="https://fonts.googleapis.com/css2?family=Anton&family=Caveat:wght@600;700&family=Nunito+Sans:opsz,wght@6..12,400;6..12,600;6..12,700;6..12,800;6..12,900&display=swap" rel="stylesheet"></noscript>

    <link rel="preload" as="style" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"></noscript>

    {{-- Bootstrap Icons self-hosted with font-display:swap (fixes
         PageSpeed "Font display" audit; CDN version uses block). --}}
    <link rel="preload" as="style" href="{{ asset('resources/frontend/css/bootstrap-icons.css') }}?v={{ filemtime(public_path('resources/frontend/css/bootstrap-icons.css')) }}" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="{{ asset('resources/frontend/css/bootstrap-icons.css') }}?v={{ filemtime(public_path('resources/frontend/css/bootstrap-icons.css')) }}"></noscript>

    {{-- pilipili.css inlined (same approach as friesnbuns): removes the
         render-blocking request that delayed the hero H1 on mobile.
         Relative ../img/ URLs are rewritten to absolute asset URLs. --}}
    @php
        $piliCss = file_get_contents(public_path('resources/frontend/css/pilipili.css'));
        $piliCss = str_replace('../img/', asset('resources/frontend/img') . '/', $piliCss);
    @endphp
    <style>{!! $piliCss !!}</style>

    @yield('style')
    @yield('head')

</head>

<body>

    @include('frontend.header')

    <div id="flash-msg"></div>

    <main @spaContent>

        @yield('content')

    </main>

    @include('frontend.footer')

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script src="{{ asset('resources/frontend/js/app.js') }}?v={{ filemtime(public_path('resources/frontend/js/app.js')) }}"></script>

    <script src="{{ asset('resources/frontend/js/pilipili.js') }}?v={{ filemtime(public_path('resources/frontend/js/pilipili.js')) }}"></script>

    @spaEngine

    @yield('script')

    @if (session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                if (window.showSuccess) showSuccess(@json(session('success')));
            });
        </script>
    @endif

    @if (session('error'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                if (window.showError) showError(@json(session('error')));
            });
        </script>
    @endif

</body>

</html>
