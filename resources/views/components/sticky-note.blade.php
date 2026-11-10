@props ([
'color' => 'lime',
])

@php
    $colors = [
'lime' => 'sticky-note-lime',
'lavender' => 'sticky-note-lavender',
'pink' => 'sticky-note-pink',
'sky' => 'sticky-note-sky',
'blue' => 'sticky-note-blue',
'rose' => 'sticky-note-rose',
'yellow' => 'sticky-note-yellow'
];
@endphp

<div
    {{ $attributes->class([
    'sticky-note',
    $colors[$color] ?? $colors['lime']
    ])}}
>
    <div class="sticky-note-content">{{ $slot }}</div>
</div>
