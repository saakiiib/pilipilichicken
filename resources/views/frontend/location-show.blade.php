@extends('frontend.master')

@section('content')
<section class="page-hero">
    <div class="container-x">
        <div class="breadcrumb"><a href="{{ route('frontend.home') }}" @spa>Home</a> · <a href="{{ route('frontend.locations') }}" @spa>Locations</a> · {{ $location->name }}</div>
        <span class="eyebrow">{{ $location->is_flagship ? '⭐ our flagship restaurant' : 'come & find us' }}</span>
        @if($location->is_halal)<span class="eyebrow" style="margin-left:8px">✓ halal certified</span>@endif
        <h1>{{ $location->name }}</h1>
        <p>{{ $location->fullAddress() ?: 'Find us, follow the smell of the grill.' }}</p>
    </div>
</section>

<section class="section" style="padding-top:56px">
    <div class="container-x">
        <div class="detail-grid">
            <div>
                <div class="reveal">
                    <img class="story-img" src="{{ $location->imageSized(1000) ?: 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=1000&q=80' }}" @if($location->imageSrcset([700, 1000, 1400])) srcset="{{ $location->imageSrcset([700, 1000, 1400]) }}" sizes="(max-width: 992px) 92vw, 560px" @endif alt="{{ $location->name }}" fetchpriority="high" decoding="async">
                </div>
                @if($location->featureList())
                    <div class="chip-row reveal" style="margin-top:22px">
                        @foreach($location->featureList() as $feature)<span class="mini-chip">{{ $feature }}</span>@endforeach
                    </div>
                @endif
                @if($location->description)
                    <div class="reveal" style="margin-top:8px">
                        <h2 class="section-title" style="font-size:1.9rem">About this restaurant</h2>
                        <div class="prose-content">{!! $location->description !!}</div>
                    </div>
                @endif
                <div class="reveal" style="margin-top:26px">
                    <h2 class="section-title" style="font-size:1.9rem">Find us here</h2>
                    @if($location->map_embed)
                        <div class="map-frame">{!! $location->map_embed !!}</div>
                    @elseif($location->map_url)
                        <div class="map-frame" style="padding:34px;text-align:center">
                            <p class="hand" style="font-size:1.7rem;color:var(--chilli);margin:0 0 8px">get directions in one tap</p>
                            <p style="font-weight:700;color:#63503F">Open {{ $location->name }} in Google Maps for the route, parking and live opening status.</p>
                            <a href="{{ $location->map_url }}" target="_blank" rel="noopener" class="btn btn-chilli btn-sm" style="margin-top:10px"><i class="bi bi-map-fill"></i> Open in Google Maps</a>
                        </div>
                    @endif
                </div>
            </div>

            <aside>
                <div class="info-card reveal">
                    <h3 class="hand" style="font-family:'Caveat';text-transform:none;font-size:1.7rem;color:var(--yellow)">the essentials</h3>
                    @if($location->fullAddress())<div class="info-row"><span class="ic"><i class="bi bi-geo-alt-fill"></i></span><div><div class="t">Address</div><div class="v">{{ $location->fullAddress() }}</div></div></div>@endif
                    @if($location->phone)<div class="info-row"><span class="ic"><i class="bi bi-telephone-fill"></i></span><div><div class="t">Phone</div><div class="v"><a href="tel:{{ preg_replace('/\s+/', '', $location->phone) }}">{{ $location->phone }}</a></div></div></div>@endif
                    @if($location->email)<div class="info-row"><span class="ic"><i class="bi bi-envelope-fill"></i></span><div><div class="t">Email</div><div class="v"><a href="mailto:{{ $location->email }}">{{ $location->email }}</a></div></div></div>@endif
                    <div class="info-row"><span class="ic"><i class="bi bi-clock-fill"></i></span><div><div class="t">Good to know</div><div class="v">Walk-ins welcome — big tables, big appetites, big flavour.</div></div></div>
                    <div style="display:flex;gap:12px;flex-wrap:wrap;margin-top:20px">
                        @if($location->map_url)<a href="{{ $location->map_url }}" target="_blank" rel="noopener" class="btn btn-yellow btn-sm"><i class="bi bi-signpost-2-fill"></i> Get Directions</a>@endif
                        <a href="{{ route('frontend.menu') }}" @spa class="btn btn-light btn-sm">See the Menu</a>
                    </div>
                </div>

                @if($location->hoursLines())
                    <div class="reveal" style="margin-top:28px">
                        <h2 class="section-title" style="font-size:1.7rem">Opening hours</h2>
                        <table class="hours-table">
                            @foreach($location->hoursLines() as $line)
                                @php $parts = explode(': ', $line, 2); @endphp
                                <tr data-day="{{ trim($parts[0]) }}">
                                    <td>{{ trim($parts[0]) }}</td>
                                    <td>{{ isset($parts[1]) ? trim($parts[1]) : '' }}</td>
                                </tr>
                            @endforeach
                        </table>
                        <p class="hand" style="color:var(--chilli);font-size:1.25rem;margin-top:10px">today is highlighted — no excuses! 😉</p>
                    </div>
                @endif
            </aside>
        </div>

        @if($otherLocations->isNotEmpty())
            <div style="margin-top:72px">
                <x-section-heading eyebrow="keep exploring" title="More Pili Pili near you" align="center" />
                <div class="grid-3" style="margin-top:32px">
                    @foreach($otherLocations as $other)
                        <div class="reveal"><x-location-card :location="$other" /></div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>
@endsection
