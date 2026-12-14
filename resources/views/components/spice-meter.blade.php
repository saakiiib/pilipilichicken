@props(['level' => 1, 'label' => null])

@php
    $level = max(0, min(5, (int) $level));
    $labels = [0 => 'No heat', 1 => 'Mild', 2 => 'Medium', 3 => 'Hot', 4 => 'Extra hot', 5 => 'Inferno'];
    $label = $label ?? ($labels[$level] ?? 'Mild');
    $flame = '<svg viewBox="0 0 24 24" fill="CURRENT"><path d="M12 2c1 4-2 5.5-2 8a4 4 0 0 0 8 0c0-1.5-.5-2.5-1-3.5C18.5 8 20 10 20 13a8 8 0 1 1-16 0c0-4 3-6 5-9 .5 1.5 1.5 2.5 3 3-.5-1.8-.3-3.5 0-5z"/></svg>';
@endphp

<span class="spice-meter" title="Spice level: {{ $label }}">
    <span class="spice-flames" aria-hidden="true">
        @for ($i = 1; $i <= 5; $i++)
            <span style="color:{{ $i <= $level ? '#D92B1C' : '#E4D5BE' }}">{!! str_replace('CURRENT', $i <= $level ? '#D92B1C' : '#E4D5BE', $flame) !!}</span>
        @endfor
    </span>
    <span class="spice-label">{{ $label }} · {{ $level }}/5</span>
</span>
