@extends('frontend.master')

@section('content')
<section class="page-hero">
    <div class="container-x">
        <div class="breadcrumb"><a href="{{ route('frontend.home') }}" @spa>Home</a> · Menu</div>
        <span class="eyebrow">fresh off the grill</span>
        <h1>The Menu</h1>
        <p>Display-only, flavour-full. Browse the favourites, pick your spice level, then come in and order face-to-face.</p>
    </div>
</section>

<section class="section" style="padding-top:52px">
    <div class="container-x">
        <form method="GET" action="{{ route('frontend.menu') }}" id="menuFilters">
            <p class="hand" style="color:var(--chilli);font-size:1.4rem;margin:0">filter by craving ↓</p>
            <div class="filter-chips">
                <input type="search" name="search" value="{{ $search ?? '' }}" class="form-control" placeholder="Search the menu… e.g. wings" aria-label="Search the menu" style="max-width:320px">
                <input type="hidden" name="category" value="{{ $activeCategory }}">
                <input type="hidden" name="spice" value="{{ $spice }}">
                <button type="submit" class="btn btn-chilli btn-sm">Search</button>
                @if(($search ?? '') !== '')
                    <a class="chip" href="{{ route('frontend.menu', array_filter(['category' => $activeCategory, 'spice' => $spice])) }}" @spa>Clear search ✕</a>
                @endif
            </div>
            <div class="filter-chips">
                <a class="chip {{ !$activeCategory ? 'active' : '' }}" href="{{ route('frontend.menu', array_filter(['spice' => $spice, 'search' => $search ?? null])) }}" @spa>Everything</a>
                @foreach($categories as $cat)
                    <a class="chip {{ $activeCategory === $cat->slug ? 'active' : '' }}" href="{{ route('frontend.menu', array_filter(['category' => $cat->slug, 'spice' => $spice, 'search' => $search ?? null])) }}" @spa>{{ $cat->name }}</a>
                @endforeach
            </div>
            <div class="filter-chips" style="margin-top:4px">
                <span style="font-weight:900;align-self:center">🌶️ Spice:</span>
                <a class="chip {{ ($spice === null || $spice === '') ? 'active' : '' }}" href="{{ route('frontend.menu', array_filter(['category' => $activeCategory, 'search' => $search ?? null])) }}" @spa>Any heat</a>
                @foreach([0=>'No heat',1=>'Mild',2=>'Medium',3=>'Hot',4=>'Extra hot',5=>'Inferno'] as $val => $lbl)
                    <a class="chip {{ (string) $spice === (string) $val ? 'active' : '' }}" href="{{ route('frontend.menu', array_filter(['category' => $activeCategory, 'spice' => $val, 'search' => $search ?? null])) }}" @spa>{{ $lbl }}</a>
                @endforeach
            </div>
        </form>

        @if($items->isEmpty())
            <div class="empty-state reveal" style="margin-top:36px">
                <p class="big">nothing on the pass… yet!</p>
                <p>No dishes match that filter combo. Try easing the spice — or widening the craving.</p>
                <a href="{{ route('frontend.menu') }}" @spa class="btn btn-chilli btn-sm" style="margin-top:10px">Show Everything</a>
            </div>
        @else
            @foreach($items as $group => $groupItems)
                <div style="margin-top:52px">
                    <h2 class="section-title reveal" style="font-size:clamp(1.7rem,3.4vw,2.5rem)">{{ $group }}</h2>
                    <div class="grid-3" style="margin-top:22px">
                        @foreach($groupItems as $item)
                            <div class="reveal"><x-menu-card :item="$item" /></div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        @endif

        <div class="reveal" style="margin-top:56px;background:var(--ink);color:var(--cream);border:2.5px solid var(--ink);border-radius:22px;box-shadow:8px 8px 0 var(--chilli);padding:30px 32px">
            <h3 style="font-size:1.3rem;margin:0 0 14px;color:var(--yellow)">🌶️ The Spice Scale</h3>
            <div style="display:flex;flex-wrap:wrap;gap:22px">
                @foreach([0=>'No heat',1=>'Mild',2=>'Medium',3=>'Hot',4=>'Extra hot',5=>'Inferno'] as $val => $lbl)
                    <x-spice-meter :level="$val" />
                @endforeach
            </div>
            <p style="margin:16px 0 0;font-weight:600;color:#E8D8C3;line-height:1.65">Prices shown are guide prices and may vary between restaurants. Allergies or questions? Just ask us in-restaurant — we're a friendly bunch.</p>
        </div>
    </div>
</section>
@endsection
