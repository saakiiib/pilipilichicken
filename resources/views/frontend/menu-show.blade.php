@extends('frontend.master')

@section('content')
<section class="page-hero">
    <div class="container-x">
        <div class="breadcrumb">
            <a href="{{ route('frontend.home') }}" @spa>Home</a> ·
            <a href="{{ route('frontend.menu') }}" @spa>Menu</a> ·
            {{ $menuItem->name }}
        </div>
        <span class="eyebrow">fresh off the grill</span>
        <h1>{{ $menuItem->name }}</h1>
    </div>
</section>

<section class="section" style="padding-top:56px">
    <div class="container-x">
        <a href="{{ route('frontend.menu') }}" @spa class="view-link"><i class="bi bi-arrow-left"></i> Back to menu</a>

        <div class="detail-grid" style="margin-top:26px">
            <div class="reveal">
                <img class="story-img" src="{{ $menuItem->imageSized(1000) ?: 'https://images.unsplash.com/photo-1562967914-608f82629710?auto=format&fit=crop&w=1000&q=80' }}" @if($menuItem->imageSrcset([700, 1000, 1400])) srcset="{{ $menuItem->imageSrcset([700, 1000, 1400]) }}" sizes="(max-width: 992px) 92vw, 560px" @endif alt="{{ $menuItem->name }}" fetchpriority="high" decoding="async">
            </div>

            <div class="reveal reveal-d1">
                @if($menuItem->badge)<span class="sticker-badge {{ str_contains(strtolower($menuItem->badge), 'new') ? 'green' : 'red' }}" style="position:static;display:inline-block;margin-bottom:14px">{{ $menuItem->badge }}</span>@endif
                @if($menuItem->category)
                    <p class="hand" style="color:var(--orange);font-size:1.4rem;margin:0 0 4px">{{ $menuItem->category->parent?->name ?? $menuItem->category->name }}</p>
                @endif
                <h2 class="section-title" style="font-size:clamp(1.9rem,4vw,2.8rem)">{{ $menuItem->name }}</h2>

                <div style="display:flex;align-items:center;gap:16px;flex-wrap:wrap;margin-top:16px">
                    <x-spice-meter :level="$menuItem->spice_level" />
                    <span style="font-weight:800">{{ $menuItem->spiceLabel() }} ({{ $menuItem->spice_level }}/5)</span>
                    @if($menuItem->price !== null && $menuItem->price !== '')
                        <span class="price-tag">£{{ number_format((float) $menuItem->price, 2) }}</span>
                    @endif
                </div>

                @if($menuItem->description)
                    <div class="prose-content" style="margin-top:18px">{!! $menuItem->description !!}</div>
                @endif

                @if($menuItem->allergens)
                    <p style="margin-top:18px;font-weight:600;color:#63503F;line-height:1.65"><strong style="color:var(--ink)">Allergens:</strong> {{ $menuItem->allergens }}. Please tell our team about any allergies before ordering.</p>
                @endif

                <div style="display:flex;gap:12px;flex-wrap:wrap;margin-top:26px">
                    <a href="{{ route('frontend.locations') }}" @spa class="btn btn-chilli btn-sm"><i class="bi bi-geo-alt-fill"></i> Find It Near You</a>
                    <a href="{{ route('frontend.offers') }}" @spa class="btn btn-light btn-sm">See Offers</a>
                </div>
            </div>
        </div>

        @if($related->count())
            <div style="margin-top:72px">
                <x-section-heading eyebrow="keep the craving going" title="You might also like" align="center" />
                <div class="grid-3" style="margin-top:32px">
                    @foreach($related as $item)
                        <div class="reveal"><x-menu-card :item="$item" /></div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>
@endsection
