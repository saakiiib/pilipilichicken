@props(['item'])

<article class="card-doodle">
    <div class="card-img-wrap">
        @if($item->badge)<span class="sticker-badge {{ str_contains(strtolower($item->badge), 'new') ? 'green' : 'red' }}">{{ $item->badge }}</span>@endif
        <img src="{{ $item->imageSized(640) ?: 'https://images.unsplash.com/photo-1562967914-608f82629710?auto=format&fit=crop&w=640&q=60' }}" @if($item->imageSized(640) && $item->imageSrcset([480, 640, 800])) srcset="{{ $item->imageSrcset([480, 640, 800]) }}" sizes="(max-width: 576px) 92vw, (max-width: 992px) 44vw, 400px" @endif alt="{{ $item->name }}" loading="lazy" decoding="async" width="640" height="480">
    </div>
    <div class="card-body">
        @if($item->category)<p class="hand" style="color:var(--orange);font-size:1.15rem;margin:0 0 2px">{{ $item->category->parent?->name ?? $item->category->name }}</p>@endif
        <h3>{{ $item->name }}</h3>
        @if($item->description)<p>{{ \Illuminate\Support\Str::limit(strip_tags($item->description), 120) }}</p>@endif
        <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap">
            <x-spice-meter :level="$item->spice_level" />
            @if($item->price !== null && $item->price !== '')
                <span class="price-tag">£{{ number_format((float) $item->price, 2) }}</span>
            @endif
        </div>
        <a href="{{ route('frontend.menu.show', $item) }}" @spa class="view-link" aria-label="See {{ $item->name }}" style="margin-top:12px;display:inline-block">See this dish <i class="bi bi-arrow-right"></i></a>
    </div>
</article>
