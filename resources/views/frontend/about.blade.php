@extends('frontend.master')

@section('content')
<section class="page-hero">
    <div class="container-x">
        <div class="breadcrumb"><a href="{{ route('frontend.home') }}" @spa>Home</a> · Our Story</div>
        <span class="eyebrow">pull up a chair</span>
        <h1>Our Story</h1>
        <p>Fire, flavour and a little bit of mischief — that's been the recipe since day one.</p>
    </div>
</section>

<section class="section">
    <div class="container-x">
        <div class="story-grid">
            <div class="reveal">
                <img class="story-img" src="{{ $story?->imageSized(900) ?: 'https://images.unsplash.com/photo-1552566626-52f8b828add9?auto=format&fit=crop&w=900&q=80' }}" @if($story?->imageSrcset([700, 900, 1200])) srcset="{{ $story->imageSrcset([700, 900, 1200]) }}" sizes="(max-width: 992px) 92vw, 560px" @endif alt="Inside Pili Pili Chicken" loading="lazy" decoding="async">
                <span class="hand" style="display:block;text-align:center;margin-top:16px;color:var(--chilli);font-size:1.35rem;transform:rotate(-2deg)">where the magic (and the marinade) happens</span>
            </div>
            <div class="story-content reveal reveal-d1">
                <span class="eyebrow">{{ $story?->subtitle ?: 'since the first grill lit' }}</span>
                <h2 class="section-title">{{ $story?->title ?: 'Chicken cooked with fire — and a lot of heart' }}</h2>
                @if($story?->content)
                    <div class="prose-content">{!! $story->content !!}</div>
                @elseif($company?->about_us)
                    <div class="prose-content">{!! $company->about_us !!}</div>
                @else
                    <p>Pili Pili Chicken began with a simple craving:proper flame-grilled chicken with a peri-peri marinade that actually tasted of something — chilli, citrus, garlic and fire.</p>
                    <p>We built rooms full of colour and energy around that idea, so eating with us feels like a good time before the food even lands. Bold, friendly and always fresh from the grill.</p>
                @endif
                @if($story?->button_url)<a href="{{ $story->button_url }}" @spa class="btn btn-chilli" style="margin-top:8px">{{ $story->button_text ?: 'Find a Restaurant' }}</a>@endif
            </div>
        </div>

        <div class="stat-band reveal" style="margin-top:64px">
            <div class="stat-box"><div class="num"><span data-count="{{ $locationsCount }}">0</span></div><div class="lbl">Restaurants</div></div>
            <div class="stat-box"><div class="num"><span data-count="{{ $menuCount }}">0</span></div><div class="lbl">Menu Favourites</div></div>
            <div class="stat-box"><div class="num">5<span style="font-size:1.3rem">/5</span></div><div class="lbl">Spice Levels</div></div>
            <div class="stat-box"><div class="num">100<span style="font-size:1.3rem">%</span></div><div class="lbl">Flame-Grilled Fun</div></div>
        </div>
    </div>
</section>

<section class="section bg-cream-2" style="padding-top:64px">
    <div class="container-x">
        <x-section-heading eyebrow="what we stand for" title="The Pili Pili way" align="center" subtitle="Four little rules we cook by, every single service." />
        <div class="grid-4" style="margin-top:36px">
            <div class="value-card reveal"><div class="v-icon">🔥</div><h3>Fire First</h3><p>Real flames, real char, real flavour. No shortcuts, no boring chicken.</p></div>
            <div class="value-card reveal reveal-d1"><div class="v-icon">🌶️</div><h3>Your Heat, Your Call</h3><p>From no-heat to inferno — spice is a dial here, never a dare you didn't choose.</p></div>
            <div class="value-card reveal reveal-d2"><div class="v-icon">🌱</div><h3>Fresh, Daily</h3><p>Marinated in-house and prepped fresh every morning. You can taste the difference.</p></div>
            <div class="value-card reveal reveal-d3"><div class="v-icon">🎉</div><h3>Good Times</h3><p>Colourful rooms, loud playlists and friendly faces. Food should be fun.</p></div>
        </div>
        @if($company?->about_us && $story?->content)
            <div class="reveal" style="max-width:820px;margin:44px auto 0;background:#fff;border:2.5px solid var(--ink);border-radius:22px;box-shadow:6px 6px 0 var(--ink);padding:32px">
                <span class="eyebrow">a little more about us</span>
                <div class="prose-content" style="margin-top:10px">{!! $company->about_us !!}</div>
            </div>
        @endif
    </div>
</section>

@if($galleryItems->isNotEmpty())
<section class="section-tight">
    <div class="container-x">
        <x-section-heading eyebrow="moments" title="Life at Pili Pili" align="center" />
        <div class="gallery-grid reveal" style="margin-top:30px;grid-template-columns:repeat(4,1fr)">
            @foreach($galleryItems as $g)
                <a class="gallery-item" href="{{ route('frontend.gallery') }}" @spa>
                    <img src="{{ $g->imageSized(700) }}" @if($g->imageSrcset([500, 700, 1000])) srcset="{{ $g->imageSrcset([500, 700, 1000]) }}" sizes="(max-width: 576px) 92vw, (max-width: 992px) 44vw, 300px" @endif alt="{{ $g->title ?: 'Pili Pili moment' }}" loading="lazy" decoding="async">
                    @if($g->title)<span class="g-cap"><span class="g-cat">{{ $g->category ?: '' }}</span>{{ $g->title }}</span>@endif
                </a>
            @endforeach
        </div>
        <div class="center" style="margin-top:28px"><a href="{{ route('frontend.gallery') }}" @spa class="btn btn-dark btn-sm">See the Gallery</a></div>
    </div>
</section>
@endif

<section class="section-tight" style="padding-bottom:80px">
    <div class="container-x">
        <div class="cta-band reveal center">
            <span class="hand" style="font-size:1.6rem;color:var(--yellow)">taste the story yourself</span>
            <h2>Come &amp; say hello</h2>
            <p style="margin:0 auto">The best way to understand Pili Pili is a plate of it. Find your nearest restaurant and pull up a chair.</p>
            <div style="display:flex;gap:14px;justify-content:center;flex-wrap:wrap;margin-top:20px">
                <a href="{{ route('frontend.locations') }}" @spa class="btn btn-yellow">Find a Restaurant</a>
                <a href="{{ route('frontend.menu') }}" @spa class="btn btn-light">See the Menu</a>
            </div>
        </div>
    </div>
</section>
@endsection
