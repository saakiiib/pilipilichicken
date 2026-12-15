@props(['location'])

<article class="card-doodle loc-card">
    <div class="card-img-wrap">
        @if($location->is_flagship)<span class="sticker-badge">⭐ Flagship</span>@elseif($location->is_halal)<span class="sticker-badge green">✓ Halal</span>@endif
        <img src="{{ $location->imageSized(800) ?: 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=800&q=80' }}" @if($location->imageSized(800) && $location->imageSrcset([600, 800, 1200])) srcset="{{ $location->imageSrcset([600, 800, 1200]) }}" sizes="(max-width: 576px) 92vw, (max-width: 992px) 44vw, 420px" @endif alt="{{ $location->name }}" loading="lazy" decoding="async" width="800" height="560">
    </div>
    <div class="card-body" style="display:flex;flex-direction:column;flex:1">
        <h3>{{ $location->name }}</h3>
        <div class="loc-meta">
            @if($location->fullAddress())<span><i class="bi bi-geo-alt-fill"></i>{{ $location->fullAddress() }}</span>@endif
            @if($location->phone)<span><i class="bi bi-telephone-fill"></i><a href="tel:{{ preg_replace('/\s+/', '', $location->phone) }}">{{ $location->phone }}</a></span>@endif
        </div>
        @if($location->featureList())
            <div class="chip-row">
                @foreach($location->featureList() as $feature)
                    <span class="mini-chip">{{ $feature }}</span>
                @endforeach
            </div>
        @endif
        <a href="{{ route('frontend.location.show', $location->slug) }}" @spa class="view-link mt-auto">See this restaurant <i class="bi bi-arrow-right"></i></a>
    </div>
</article>
