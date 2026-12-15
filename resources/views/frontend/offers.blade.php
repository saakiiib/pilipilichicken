@extends('frontend.master')

@section('content')
<section class="page-hero">
    <div class="container-x">
        <div class="breadcrumb"><a href="{{ route('frontend.home') }}" @spa>Home</a> · Offers</div>
        <span class="eyebrow">what's on</span>
        <h1>Offers &amp; Deals</h1>
        <p>Tasty reasons to drop by — updated as new offers land.</p>
    </div>
</section>

<section class="section" style="padding-top:56px">
    <div class="container-x">
        @if($offers->count())
            <div class="grid-3">
                @foreach($offers as $offer)
                    <article class="card-doodle reveal" style="display:flex;flex-direction:column">
                        @if($offer->image_url)
                            <div class="card-img-wrap">
                                <span class="sticker-badge red">Limited-time</span>
                                <img src="{{ $offer->imageSized(800) }}" @if($offer->imageSrcset([600, 800, 1200])) srcset="{{ $offer->imageSrcset([600, 800, 1200]) }}" sizes="(max-width: 576px) 92vw, (max-width: 992px) 44vw, 420px" @endif alt="{{ $offer->title }}" loading="lazy" decoding="async">
                            </div>
                        @endif
                        <div class="card-body" style="display:flex;flex-direction:column;flex:1">
                            @unless($offer->image_url)<span class="sticker-badge red" style="position:static;align-self:flex-start;margin-bottom:10px">Limited-time</span>@endunless
                            <h3>{{ $offer->title }}</h3>
                            @if($offer->description)<p>{{ $offer->description }}</p>@endif
                            @if($offer->valid_note)
                                <p class="mt-auto" style="font-weight:800;margin-bottom:0"><i class="bi bi-calendar3 me-1"></i>{{ $offer->valid_note }}</p>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <div class="empty-state reveal">
                <p class="big">nothing piping hot… yet!</p>
                <p>New offers are coming soon — join the list in the footer to hear about them first.</p>
            </div>
        @endif

        @if($testimonials->count())
            <div style="margin-top:72px">
                <x-section-heading eyebrow="hot takes" title="People are talking" align="center" />
                <div class="grid-3" style="margin-top:32px">
                    @foreach($testimonials as $t)
                        <article class="card-doodle reveal" style="padding:26px">
                            <div style="color:var(--orange);margin-bottom:10px">
                                @for($i = 1; $i <= 5; $i++)<i class="bi {{ $i <= $t->rating ? 'bi-star-fill' : 'bi-star' }}"></i>@endfor
                            </div>
                            <p style="line-height:1.65;margin-top:0">{{ $t->quote }}</p>
                            <p style="margin-bottom:0;font-weight:800">{{ $t->author_name }}@if($t->author_role) <span style="font-weight:600;color:#63503F">— {{ $t->author_role }}</span>@endif</p>
                        </article>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="reveal" style="margin-top:64px;background:#fff;border:2.5px solid var(--ink);border-radius:22px;box-shadow:6px 6px 0 var(--ink);padding:30px 32px;text-align:center">
            <h2 class="section-title" style="font-size:1.9rem">Never miss a deal</h2>
            <p style="font-weight:600;color:#63503F;line-height:1.65;max-width:520px;margin:10px auto 18px">Join the list for exclusive offers and new menu drops — straight to your inbox, no spam-flavoured nonsense.</p>
            <form class="newsletter-form pili-form" method="POST" action="{{ route('frontend.newsletter.store') }}" style="display:flex;justify-content:center;gap:10px;flex-wrap:wrap">
                @csrf
                <input type="email" name="email" required placeholder="Your email address" aria-label="Email address" style="max-width:340px;width:100%">
                <button type="submit" class="btn btn-chilli btn-sm"><i class="bi bi-send-fill"></i> Sign Up</button>
            </form>
        </div>
    </div>
</section>
@endsection
