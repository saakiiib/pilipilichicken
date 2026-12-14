@extends('frontend.master')

@section('content')
<section class="page-hero">
    <div class="container-x">
        <div class="breadcrumb"><a href="{{ route('frontend.home') }}" @spa>Home</a> · Locations</div>
        <span class="eyebrow">we're closer than you think</span>
        <h1>Our Restaurants</h1>
        <p>Same flame-grilled favourites, four (and growing!) neighbourhoods. Tap a restaurant for its address, opening hours and contact details.</p>
    </div>
</section>

<section class="section">
    <div class="container-x">
        @if($locations->isNotEmpty())
            <div class="grid-3">
                @foreach($locations as $location)
                    <div class="reveal reveal-d{{ ($loop->index % 3) + 1 }}"><x-location-card :location="$location" /></div>
                @endforeach
            </div>
        @else
            <div class="empty-state reveal"><p class="big">plotting on the map…</p><p>Our restaurant list is being polished. Check back very soon.</p></div>
        @endif

        <div class="cta-band reveal" style="margin-top:64px">
            <span class="hand" style="font-size:1.6rem;color:var(--yellow)">can't decide?</span>
            <h2>Start with the flagship</h2>
            <p>Our flagship restaurant is where the Pili Pili story began — biggest grill, liveliest room, and the full menu in glorious technicolour.</p>
            @php $flagship = $locations->firstWhere('is_flagship', true) ?? $locations->first(); @endphp
            @if($flagship)<a href="{{ route('frontend.location.show', $flagship->slug) }}" @spa class="btn btn-yellow">Visit {{ $flagship->name }} <i class="bi bi-arrow-right"></i></a>@endif
        </div>
    </div>
</section>
@endsection
