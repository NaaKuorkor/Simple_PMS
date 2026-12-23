@props ([
'variant' => 'primary',
'type' => 'button',
])

@php
    $variants = [
        'primary' => 'bg-red-500 text-white border-red-800',
        'secondary' => 'bg-yellow-300 text-navy-500 border-navy-500',
        'outline' => 'bg-offwhite-100 text-navy-500 border-navy-500',
        'danger' => 'bg-rose-500 text-navy-500 border-navy-800',
        'green' => 'bg-green-500 text-navy-500 border-navy-800',
        'lavender' => 'bg-lavender-500 text-navy-500 border-navy-800',
        'pink' => 'bg-pink-500 text-navy-500 border-pink-700',
        'yellow' => 'bg-yellow-500 text-navy-500 border-yellow-700',
        'mint' => 'bg-mint-500 text-navy-500 border-mint-700',
        'navy' => "bg-navy-400 text-white border-navy-500",
    ];
@endphp

<button
    type="{{ $type }}"
    {{ $attributes->class([
    'retro-button',
    $variants[$variant] ?? $variants['primary']
    ])}}
>
    {{ $slot}}
</button>
