@extends('frontend.master')

@section('head')
    {{-- Performance (PageSpeed): preload the first hero image so the
         browser starts fetching it immediately (mobile LCP). --}}
    @if($banners->isNotEmpty() && $banners->first()->image_url)
        <link rel="preload" as="image" fetchpriority="high" href="{{ $banners->first()->imageSized(640) }}" @if($banners->first()->imageSrcset([480, 640, 900])) imagesrcset="{{ $banners->first()->imageSrcset([480, 640, 900]) }}" imagesizes="(max-width: 992px) 92vw, 560px" @endif>
    @endif
@endsection

@section('content')

{{-- HERO --}}
<section class="hero">
    <div class="hero-dots"></div>
    <div class="container-x">
        <div class="hero-grid">
            <div>
                <span class="hero-sticker">🌶️ Flame-grilled · Always fresh</span>
                @if($banners->isNotEmpty())
                    @foreach($banners as $banner)
                        <div class="hero-slide {{ $loop->first ? 'active' : '' }}">
                            <h1>
                                {{ $banner->title }}
                                @if($banner->highlight_text)<br><span class="line-chilli">{{ $banner->highlight_text }}</span>@endif
                            </h1>
                            @if($banner->subtitle)<p class="hero-sub">{{ $banner->subtitle }}</p>@endif
                            <div class="hero-btns">
                                @if($banner->button_url)<a href="{{ $banner->button_url }}" class="btn btn-chilli" {{ \Illuminate\Support\Str::startsWith($banner->button_url, '/') ? '@spa' : '' }}>{{ $banner->button_text ?: 'See the Menu' }} <i class="bi bi-arrow-right"></i></a>@endif
                                <a href="{{ route('frontend.locations') }}" @spa class="btn btn-light"><i class="bi bi-geo-alt-fill"></i> Find a Restaurant</a>
                            </div>
                        </div>
                    @endforeach
                    <div class="hero-dots-nav"></div>
                @else
                    <h1>Chicken with<br><span class="line-chilli">serious</span><br><span class="line-outline">flavour</span></h1>
                    <span class="hero-note">that's our peri-peri promise! ↑</span>
                    <p class="hero-sub">Flame-grilled peri-peri chicken, stacked burgers and wings that bring the heat — served loud, colourful and unmistakably Pili Pili.</p>
                    <div class="hero-btns">
                        <a href="{{ route('frontend.menu') }}" @spa class="btn btn-chilli">See the Menu <i class="bi bi-arrow-right"></i></a>
                        <a href="{{ route('frontend.locations') }}" @spa class="btn btn-light"><i class="bi bi-geo-alt-fill"></i> Find a Restaurant</a>
                    </div>
                @endif
                <div class="hero-mini-stats">
                    <div><div class="num"><span data-count="{{ $locations->count() ?: \App\Models\Location::where('status',1)->count() }}">0</span>+</div><div class="lbl">Restaurants</div></div>
                    <div><div class="num">5<span style="font-size:1.1rem">/5</span></div><div class="lbl">Max spice heat</div></div>
                    <div><div class="num"><span data-count="{{ \App\Models\MenuItem::where('status',1)->count() }}">0</span></div><div class="lbl">Menu favourites</div></div>
                </div>
            </div>

            <div class="hero-visual reveal in-view">
                @php $heroSlides = $banners->isNotEmpty() ? $banners : collect([(object)['image_url' => 'https://images.unsplash.com/photo-1562967914-608f82629710?auto=format&fit=crop&w=1200&q=60', 'title' => '']]); @endphp
                @foreach($heroSlides as $slide)
                    <div class="hero-slide visual-slide {{ $loop->first ? 'active' : '' }}">
                        @php
                            $heroSrc = method_exists($slide, 'imageSized') ? $slide->imageSized(900) : null;
                            $heroSrcset = method_exists($slide, 'imageSrcset') ? $slide->imageSrcset([480, 640, 900]) : null;
                        @endphp
                        <img class="hero-img-main" src="{{ $heroSrc ?: 'https://images.unsplash.com/photo-1562967914-608f82629710?auto=format&fit=crop&w=900&q=60' }}" @if($heroSrcset) srcset="{{ $heroSrcset }}" sizes="(max-width: 992px) 92vw, 560px" @endif alt="{{ $slide->title ?? 'Pili Pili Chicken dish' }}" width="900" height="675" decoding="async" {!! $loop->first ? 'fetchpriority="high"' : 'loading="lazy"' !!}>
                    </div>
                @endforeach
                <div class="hero-badge-spice floaty">🌶️ Spice<br>levels 0–5<br><span class="hand" style="color:var(--yellow);font-size:1.1rem">pick your brave!</span></div>
                <div class="hero-badge-price"><div><small>from only</small><div class="big">£6.99</div><small>burgers &amp; more</small></div></div>
                <span class="hero-doodle-star" style="top:-18px;right:12%">⭐</span>
                <span class="hero-doodle-star" style="bottom:110px;left:-14px;animation-delay:1s">💥</span>
            </div>
        </div>
    </div>
</section>

{{-- MARQUEE --}}
<div class="marquee-strip" aria-hidden="true">
    <div class="marquee-track">
        @for($r = 0; $r < 2; $r++)
            @foreach(['Flame-Grilled Peri-Peri','Stacked Chicken Burgers','Wings With A Kick','Fresh Sides Daily','Open Late','Walk-Ins Welcome'] as $word)
                <span>{{ $word }}</span><span class="star">✦</span>
            @endforeach
        @endfor
    </div>
</div>

{{-- CATEGORIES --}}
@if($categories->isNotEmpty())
<section class="section">
    <div class="container-x">
        <x-section-heading eyebrow="what are you craving?" title="Pick your poison (the tasty kind)" subtitle="Burgers, flame-grilled classics, wings and sides — there's a lane for every appetite. Tap a tile to jump straight to that part of the menu." />
        <div class="grid-4" style="margin-top:38px">
            @foreach($categories as $cat)
                <div class="reveal reveal-d{{ ($loop->index % 3) + 1 }}">
                    <a class="cat-tile" href="{{ route('frontend.menu') }}?category={{ $cat->slug }}" @spa>
                        <span class="cat-emoji">{{ ['🍔','🔥','🍗','🍟'][$loop->index % 4] }}</span>
                        <h3>{{ $cat->name }}</h3>
                        <p>{{ $cat->description ? \Illuminate\Support\Str::limit(strip_tags($cat->description), 60) : 'Explore the range' }}</p>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- FEATURED MENU --}}
<section class="section bg-cream-2" style="padding-top:72px">
    <div class="container-x">
        <div style="display:flex;justify-content:space-between;align-items:end;gap:24px;flex-wrap:wrap">
            <x-section-heading eyebrow="the crowd pleasers" title="Fan favourites, fresh off the grill" subtitle="These are the dishes people cross town for. Full spice spectrum — from a gentle warm-up to full inferno." />
            <a href="{{ route('frontend.menu') }}" @spa class="btn btn-dark btn-sm reveal">Full Menu <i class="bi bi-arrow-right"></i></a>
        </div>
        @if($featuredItems->isNotEmpty())
            <div class="grid-3" style="margin-top:38px">
                @foreach($featuredItems as $item)
                    <div class="reveal reveal-d{{ ($loop->index % 3) + 1 }}"><x-menu-card :item="$item" /></div>
                @endforeach
            </div>
        @else
            <div class="empty-state reveal" style="margin-top:34px"><p class="big">grill warming up…</p><p>Featured dishes are coming soon. Meanwhile, come hungry.</p></div>
        @endif
    </div>
</section>

{{-- PROMOTIONS --}}
@if($promotions->isNotEmpty())
<section class="section-tight">
    <div class="container-x">
        <x-section-heading eyebrow="good news first" title="This week's tasty deals" align="center" />
        <div class="grid-2" style="margin-top:34px">
            @foreach($promotions as $promo)
                <div class="promo-card reveal reveal-d{{ $loop->index + 1 }}">
                    @if($promo->image_url)<img class="bg" src="{{ $promo->imageSized(900) }}" @if($promo->imageSrcset([600, 900])) srcset="{{ $promo->imageSrcset([600, 900]) }}" sizes="(max-width: 992px) 92vw, 560px" @endif alt="{{ $promo->title }}" loading="lazy" decoding="async">@endif
                    <div class="promo-overlay">
                        @if($promo->subtitle)<span class="hand" style="color:var(--yellow);font-size:1.4rem">{{ $promo->subtitle }}</span>@endif
                        <h3>{{ $promo->title }}</h3>
                        @if($promo->description)<p>{{ \Illuminate\Support\Str::limit(strip_tags($promo->description), 160) }}</p>@endif
                        @if($promo->button_url)<div style="margin-top:14px"><a href="{{ $promo->button_url }}" class="btn btn-yellow btn-sm" {{ \Illuminate\Support\Str::startsWith($promo->button_url, '/') ? '@spa' : '' }}>{{ $promo->button_text ?: 'Find Out More' }}</a></div>@endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- STORY --}}
<section class="section">
    <div class="container-x">
        <div class="story-grid">
            <div class="reveal">
                <img class="story-img" src="{{ $homeStory?->imageSized(900) ?: 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=900&q=60' }}" @if($homeStory?->imageSrcset([600, 900])) srcset="{{ $homeStory->imageSrcset([600, 900]) }}" sizes="(max-width: 992px) 92vw, 560px" @endif alt="{{ $homeStory?->title ?? 'Inside a Pili Pili Chicken restaurant' }}" loading="lazy" decoding="async">
                <span class="hand" style="display:block;text-align:center;margin-top:16px;color:var(--chilli);font-size:1.35rem;transform:rotate(-2deg)">good food, loud colours, zero fuss ↑</span>
            </div>
            <div class="story-content reveal reveal-d1">
                <span class="eyebrow">{{ $homeStory?->subtitle ?: 'our story' }}</span>
                <h2 class="section-title">{{ $homeStory?->title ?: 'Born from a love of fire, flavour & fun' }}</h2>
                @if($homeStory?->content)
                    <div class="prose-content">{!! $homeStory->content !!}</div>
                @else
                    <p>It started with one simple idea: chicken cooked over real fire, rubbed with a peri-peri marinade packed with proper flavour, and served in a room that's as fun as the food.</p>
                    <p>Today Pili Pili Chicken is a family of restaurants where every plate comes with a little theatre — sizzling grills, bold colours and spice levels for the brave and the curious alike.</p>
                @endif
                <div style="display:flex;gap:14px;flex-wrap:wrap;margin-top:22px">
                    <a href="{{ route('frontend.about') }}" @spa class="btn btn-chilli">Read Our Story</a>
                    @if($homeStory?->button_url)<a href="{{ $homeStory->button_url }}" @spa class="btn btn-light">{{ $homeStory->button_text ?: 'Explore' }}</a>@endif
                </div>
            </div>
        </div>
    </div>
</section>

{{-- LOCATIONS PREVIEW --}}
@if($locations->isNotEmpty())
<section class="section bg-cream-2">
    <div class="container-x">
        <div style="display:flex;justify-content:space-between;align-items:end;gap:24px;flex-wrap:wrap">
            <x-section-heading eyebrow="come & find us" title="Your nearest flavour fix" subtitle="Every restaurant has its own energy — same grill-fired menu, same warm welcome. Pick one and come say hi." />
            <a href="{{ route('frontend.locations') }}" @spa class="btn btn-dark btn-sm reveal">All Locations <i class="bi bi-arrow-right"></i></a>
        </div>
        <div class="grid-3" style="margin-top:38px">
            @foreach($locations as $location)
                <div class="reveal reveal-d{{ ($loop->index % 3) + 1 }}"><x-location-card :location="$location" /></div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- GALLERY STRIP --}}
@if($galleryItems->isNotEmpty())
<section class="section-tight">
    <div class="container-x">
        <x-section-heading eyebrow="straight from the pass" title="Looks as good as it tastes" align="center" subtitle="A little look inside our kitchens and dining rooms." />
        <div class="gallery-grid reveal" style="margin-top:32px">
            @foreach($galleryItems->take(4) as $g)
                <a class="gallery-item" href="{{ route('frontend.gallery') }}" @spa>
                    <img src="{{ $g->imageSized(700) }}" @if($g->imageSrcset([500, 700])) srcset="{{ $g->imageSrcset([500, 700]) }}" sizes="(max-width: 576px) 92vw, (max-width: 992px) 44vw, 300px" @endif alt="{{ $g->title ?: 'Pili Pili gallery photo' }}" loading="lazy" decoding="async">
                    @if($g->title)<span class="g-cap"><span class="g-cat">{{ $g->category ?: 'Pili Pili moments' }}</span>{{ $g->title }}</span>@endif
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- TESTIMONIALS --}}
@if($testimonials->isNotEmpty())
<section class="section bg-dark-sec">
    <div class="container-x">
        <x-section-heading eyebrow="word on the street" title="People are talking (with full mouths)" align="center" subtitle="Unfiltered love from the tables that matter most — yours." />
        <div class="grid-3" style="margin-top:38px">
            @foreach($testimonials as $t)
                <div class="reveal reveal-d{{ ($loop->index % 3) + 1 }}">
                    <div class="testi-card">
                        <div class="stars">{{ str_repeat('★', max(1, min(5, $t->rating ?: 5))) }}{{ str_repeat('☆', 5 - max(1, min(5, $t->rating ?: 5))) }}</div>
                        <p class="testi-quote">“{{ $t->quote }}”</p>
                        <div class="testi-who">
                            @if($t->image_url)<img src="{{ $t->imageSized(160) }}" alt="{{ $t->author_name }}" loading="lazy" decoding="async" width="50" height="50" style="width:50px;height:50px;border-radius:50%;object-fit:cover;border:2.5px solid var(--ink)">
                            @else<span class="testi-avatar">{{ strtoupper(substr($t->author_name, 0, 1)) }}</span>@endif
                            <div><div class="name">{{ $t->author_name }}</div>@if($t->author_role)<div class="role">{{ $t->author_role }}</div>@endif</div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- CTA --}}
<section class="section-tight">
    <div class="container-x">
        <div class="cta-band reveal">
            <span class="hand" style="font-size:1.6rem;color:var(--yellow)">{{ $homeCta?->subtitle ?: 'hungry yet?' }}</span>
            <h2>{{ $homeCta?->title ?: 'Come hungry. Leave happy.' }}</h2>
            @if($homeCta?->content)<div class="prose-content" style="color:#FFE9E2">{!! $homeCta->content !!}</div>
            @else<p>Find your nearest Pili Pili, grab a table, and let the grill do the talking. Walk-ins always welcome.</p>@endif
            <div style="display:flex;gap:14px;flex-wrap:wrap;margin-top:8px">
                <a href="{{ $homeCta?->button_url ?: route('frontend.locations') }}" @spa class="btn btn-yellow">{{ $homeCta?->button_text ?: 'Find a Restaurant' }} <i class="bi bi-arrow-right"></i></a>
                <a href="{{ route('frontend.menu') }}" @spa class="btn btn-light">Browse the Menu</a>
            </div>
            <form class="newsletter-form pili-form" method="POST" action="{{ route('frontend.subscribe') }}">
                @csrf
                <input type="email" name="email" required placeholder="Your email for tasty news & offers" aria-label="Email address">
                <button type="submit" class="btn btn-dark">Join the Club 🌶️</button>
            </form>
            @error('email')<p style="color:#fff;font-weight:800;margin-top:10px">{{ $message }}</p>@enderror
        </div>
    </div>
</section>

@endsection
