@extends('frontend.master')

@section('content')
<section class="page-hero">
    <div class="container-x">
        <div class="breadcrumb"><a href="{{ route('frontend.home') }}" @spa>Home</a> · Gallery</div>
        <span class="eyebrow">warning: may cause hunger</span>
        <h1>The Gallery</h1>
        <p>Grills, plates, rooms and repeat customers — a little flavour of life at Pili Pili. Tap any photo to zoom in.</p>
    </div>
</section>

<section class="section" style="padding-top:52px">
    <div class="container-x">
        @if($categories->isNotEmpty())
            <div class="filter-chips reveal" style="margin-top:0">
                <button type="button" class="chip gallery-filter active" data-filter="all">Everything</button>
                @foreach($categories as $cat)
                    <button type="button" class="chip gallery-filter" data-filter="{{ $cat }}">{{ $cat }}</button>
                @endforeach
            </div>
        @endif

        <div class="gallery-grid reveal" data-gallery style="margin-top:28px">
            @forelse($galleryItems as $g)
                <div class="gallery-item" data-category="{{ $g->category }}" data-full="{{ $g->image_url }}" role="button" tabindex="0" aria-label="View photo: {{ $g->title ?: 'Pili Pili photo' }}">
                    <img src="{{ $g->imageSized(800) }}" @if($g->imageSrcset([600, 800, 1200])) srcset="{{ $g->imageSrcset([600, 800, 1200]) }}" sizes="(max-width: 576px) 92vw, (max-width: 992px) 44vw, 420px" @endif alt="{{ $g->title ?: 'Pili Pili Chicken photo' }}" loading="lazy" decoding="async">
                    @if($g->title)<span class="g-cap"><span class="g-cat">{{ $g->category ?: 'Pili Pili moments' }}</span>{{ $g->title }}</span>@endif
                </div>
            @empty
                <div class="empty-state" style="grid-column:1/-1"><p class="big">cameras at the ready…</p><p>Photos are coming soon. Meanwhile, come and make some memories in person.</p></div>
            @endforelse
        </div>
    </div>
</section>

<div class="lightbox" role="dialog" aria-modal="true">
    <button type="button" class="lb-close" aria-label="Close">✕</button>
    <img src="" alt="Gallery photo enlarged">
    <div class="lb-cap"></div>
</div>
@endsection
