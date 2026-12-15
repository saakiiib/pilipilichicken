@extends('frontend.master')

@section('content')
<section class="page-hero">
    <div class="container-x">
        <div class="breadcrumb"><a href="{{ route('frontend.home') }}" @spa>Home</a> · Franchising</div>
        <span class="eyebrow">grow with us</span>
        <h1>Open your own Pili Pili Chicken</h1>
        <p>A proven flame-grilled menu, a brand people queue for, and full support from day one.</p>
    </div>
</section>

<section class="section" style="padding-top:56px">
    <div class="container-x">
        <div class="grid-3" style="grid-template-columns:repeat(auto-fit,minmax(230px,1fr))">
            @foreach([
                ['icon' => 'bi bi-fire', 'title' => 'Menu people queue for', 'text' => 'Flame-grilled peri-peri chicken, burgers, wings and loaded fries — a focused menu built to sell fast, all day.'],
                ['icon' => 'bi bi-mortarboard', 'title' => 'Training & support', 'text' => 'We train your team on the grill, the menu and the Pili Pili way — and keep supporting you after launch.'],
                ['icon' => 'bi bi-megaphone', 'title' => 'Brand & marketing', 'text' => 'Launch campaigns, social content and local marketing toolkits so your opening week makes some noise.'],
                ['icon' => 'bi bi-diagram-3', 'title' => 'Site & setup help', 'text' => 'Guidance on picking the right spot, fitting out your kitchen and setting up for a smooth opening.'],
            ] as $perk)
                <div class="card-doodle reveal" style="padding:26px">
                    <span style="display:inline-flex;align-items:center;justify-content:center;width:52px;height:52px;border-radius:50%;background:var(--yellow);border:2.5px solid var(--ink);font-size:22px;margin-bottom:14px">
                        <i class="{{ $perk['icon'] }}"></i>
                    </span>
                    <h3 style="margin:0 0 8px">{{ $perk['title'] }}</h3>
                    <p style="margin:0;line-height:1.65">{{ $perk['text'] }}</p>
                </div>
            @endforeach
        </div>

        <div class="reveal" style="max-width:820px;margin:56px auto 0;background:#fff;border:2.5px solid var(--ink);border-radius:22px;box-shadow:6px 6px 0 var(--ink);padding:32px">
            <x-section-heading eyebrow="start the conversation" title="Tell us where you'd like to open" align="center" subtitle="A little about you, your town and your timeline — we'll be in touch." />
            <form class="pili-form" method="POST" action="{{ route('frontend.contact.store') }}" novalidate style="margin-top:22px">
                @csrf
                <input type="hidden" name="subject" value="Franchising">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label" for="f-name">Your name *</label>
                        <input id="f-name" type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required placeholder="Full name">
                        @error('name')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="f-email">Email address *</label>
                        <input id="f-email" type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required placeholder="you@example.co.uk">
                        @error('email')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label" for="f-message">Where would you like to open? *</label>
                        <textarea id="f-message" name="message" rows="4" class="form-control @error('message') is-invalid @enderror" required placeholder="Your town or city, experience, timeline — anything helpful...">{{ old('message') }}</textarea>
                        @error('message')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="f-math">Quick math check: {{ $mathQuestion ?? '' }} = ? *</label>
                        <input id="f-math" type="text" inputmode="numeric" name="math_answer" class="form-control @error('math_answer') is-invalid @enderror" value="{{ old('math_answer') }}" required placeholder="Your answer">
                        @error('math_answer')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                    {{-- Honeypot: humans never see or fill this field. --}}
                    <div style="position:absolute;left:-9999px;top:-9999px;height:0;width:0;overflow:hidden" aria-hidden="true">
                        <label>Website<input type="text" name="url" tabindex="-1" autocomplete="off"></label>
                    </div>
                </div>
                <button type="submit" class="btn btn-chilli" style="margin-top:22px"><i class="bi bi-send-fill"></i> Send Enquiry 🌶️</button>
            </form>
        </div>
    </div>
</section>
@endsection
