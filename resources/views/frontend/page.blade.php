@extends('frontend.master')

@section('content')
<section class="page-hero">
    <div class="container-x">
        <div class="breadcrumb"><a href="{{ route('frontend.home') }}" @spa>Home</a> · {{ $title }}</div>
        <span class="eyebrow">the fine print, plainly put</span>
        <h1>{{ $title }}</h1>
    </div>
</section>

<section class="section" style="padding-top:56px">
    <div class="container-x">
        <div class="reveal" style="max-width:860px;margin:0 auto;background:#fff;border:2.5px solid var(--ink);border-radius:22px;box-shadow:6px 6px 0 var(--ink);padding:34px 36px;line-height:1.8">
            @if(!empty($body))
                <div class="prose-content">{!! $body !!}</div>
            @else
                <p style="margin:0;font-weight:600;color:#63503F">This page is being updated. Please check back shortly — or contact us at <a href="mailto:{{ \App\Models\CompanyDetails::first()?->email1 }}">{{ \App\Models\CompanyDetails::first()?->email1 }}</a> if you need anything in the meantime.</p>
            @endif
        </div>
    </div>
</section>
@endsection
