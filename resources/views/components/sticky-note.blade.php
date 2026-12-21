@props ([
'color' => '#C7E96A',
])

<div
    {{ $attributes->merge([
    'class' => 'sticky-note',
    'style' => 'background-color: {$color}'
    ])}}
>
    <div class="sticky-note-content">{{ $slot }}</div>
</div>
