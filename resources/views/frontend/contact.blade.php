@extends('frontend.master')

@section('content')
@php $company = App\Models\CompanyDetails::first(); @endphp
<section class="page-hero">
    <div class="container-x">
        <div class="breadcrumb"><a href="{{ route('frontend.home') }}" @spa>Home</a> · Contact</div>
        <span class="eyebrow">we don't bite (the chicken might)</span>
        <h1>Say Hello</h1>
        <p>Questions, feedback, big group bookings or just peri-peri admiration — drop us a line and we'll get back to you.</p>
    </div>
</section>

<section class="section" style="padding-top:56px">
    <div class="container-x">
        <div class="detail-grid" style="grid-template-columns:1.15fr .85fr">
            <div class="form-card reveal">
                <h2 style="font-size:1.7rem;margin-bottom:6px">Send a message</h2>
                <p style="font-weight:600;color:#63503F;line-height:1.65;margin-top:0">We usually reply within one working day. For same-day restaurant questions, calling your local spot is fastest.</p>
                <form class="pili-form" method="POST" action="{{ route('frontend.contact.store') }}" novalidate>
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="name">Your name *</label>
                            <input id="name" type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required placeholder="e.g. Samira K">
                            @error('name')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="email">Email address *</label>
                            <input id="email" type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required placeholder="you@example.co.uk">
                            @error('email')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="subject">Subject</label>
                            <input id="subject" type="text" name="subject" class="form-control @error('subject') is-invalid @enderror" value="{{ old('subject') }}" placeholder="What's it about?">
                            @error('subject')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="location">Restaurant (optional)</label>
                            <select id="location" name="location" class="form-select @error('location') is-invalid @enderror">
                                <option value="">General / not sure yet</option>
                                @foreach($locations as $loc)
                                    <option value="{{ $loc->name }}" {{ old('location') === $loc->name ? 'selected' : '' }}>{{ $loc->name }}{{ $loc->city ? ' — ' . $loc->city : '' }}</option>
                                @endforeach
                            </select>
                            @error('location')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="message">Your message *</label>
                            <textarea id="message" name="message" rows="6" class="form-control @error('message') is-invalid @enderror" required placeholder="Tell us everything — the good, the spicy and the constructive…">{{ old('message') }}</textarea>
                            @error('message')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="math_answer">Quick math check: {{ $mathQuestion ?? '' }} = ? *</label>
                            <input id="math_answer" type="text" inputmode="numeric" name="math_answer" class="form-control @error('math_answer') is-invalid @enderror" value="{{ old('math_answer') }}" required placeholder="Your answer">
                            @error('math_answer')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>
                        {{-- Honeypot: humans never see or fill this field. --}}
                        <div style="position:absolute;left:-9999px;top:-9999px;height:0;width:0;overflow:hidden" aria-hidden="true">
                            <label>Website<input type="text" name="url" tabindex="-1" autocomplete="off"></label>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-chilli" style="margin-top:22px"><i class="bi bi-send-fill"></i> Send Message 🌶️</button>
                </form>
            </div>

            <aside>
                <div class="info-card reveal reveal-d1">
                    <h3 class="hand" style="font-family:'Caveat';text-transform:none;font-size:1.7rem;color:var(--yellow)">or reach us directly</h3>
                    @if($company?->address1)<div class="info-row"><span class="ic"><i class="bi bi-geo-alt-fill"></i></span><div><div class="t">Head office</div><div class="v">{{ $company->address1 }}{{ $company->address2 ? ', ' . $company->address2 : '' }}</div></div></div>@endif
                    @if($company?->phone1)<div class="info-row"><span class="ic"><i class="bi bi-telephone-fill"></i></span><div><div class="t">Phone</div><div class="v"><a href="tel:{{ preg_replace('/\s+/', '', $company->phone1) }}">{{ $company->phone1 }}</a></div></div></div>@endif
                    @if($company?->email1)<div class="info-row"><span class="ic"><i class="bi bi-envelope-fill"></i></span><div><div class="t">Email</div><div class="v"><a href="mailto:{{ $company->email1 }}">{{ $company->email1 }}</a></div></div></div>@endif
                    @if($company?->opening_time)<div class="info-row"><span class="ic"><i class="bi bi-clock-fill"></i></span><div><div class="t">Opening hours</div><div class="v">{{ $company->opening_time }}</div></div></div>@endif
                    <div class="social-row" style="margin-top:18px">
                        @if($company?->facebook)<a href="{{ $company->facebook }}" target="_blank" rel="noopener" aria-label="Facebook"><i class="bi bi-facebook"></i></a>@endif
                        @if($company?->instagram)<a href="{{ $company->instagram }}" target="_blank" rel="noopener" aria-label="Instagram"><i class="bi bi-instagram"></i></a>@endif
                        @if($company?->youtube)<a href="{{ $company->youtube }}" target="_blank" rel="noopener" aria-label="YouTube"><i class="bi bi-youtube"></i></a>@endif
                        @if($company?->tiktok)<a href="{{ $company->tiktok }}" target="_blank" rel="noopener" aria-label="TikTok"><i class="bi bi-tiktok"></i></a>@endif
                    </div>
                </div>

                @if($locations->isNotEmpty())
                    <div class="reveal reveal-d2" style="margin-top:26px;background:#fff;border:2.5px solid var(--ink);border-radius:22px;box-shadow:6px 6px 0 var(--ink);padding:26px">
                        <h3 style="font-size:1.25rem;margin:0 0 14px">Prefer to visit?</h3>
                        @foreach($locations->take(4) as $loc)
                            <div style="display:flex;justify-content:space-between;gap:14px;padding:9px 0;border-bottom:1.5px dashed #E7D3B8">
                                <span style="font-weight:800">{{ $loc->name }}</span>
                                <a class="view-link" href="{{ route('frontend.location.show', $loc->slug) }}" @spa>Details →</a>
                            </div>
                        @endforeach
                        <a href="{{ route('frontend.locations') }}" @spa class="btn btn-dark btn-sm" style="margin-top:18px">All Locations</a>
                    </div>
                @endif
            </aside>
        </div>
    </div>
</section>
@endsection
