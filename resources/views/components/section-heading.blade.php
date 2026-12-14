@props(['eyebrow' => null, 'title' => null, 'subtitle' => null, 'align' => 'left'])

<div class="{{ $align === 'center' ? 'center' : '' }} reveal">
    @if($eyebrow)<span class="eyebrow">{{ $eyebrow }}</span>@endif
    @if($title)<h2 class="section-title">{{ $title }}</h2>@endif
    @if($subtitle)<p class="section-sub">{{ $subtitle }}</p>@endif
    {{ $slot }}
</div>
