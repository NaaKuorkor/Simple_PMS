@props ([
'title' => 'Window',
'color' => 'lavender',
])

<div {{ $attributes->class(['retro-window']) }}>
    <div class="retro-modal-overlay" aria-hidden="true">
        <div></div>
        <div class="retro-window-titlebar retro-window-titlebar--{{ $color}}">
            <h2 class="retro-window-title">{{ $title }}</h2>
            <div class="retro-window-controls" aria-hidden="true">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>

        <div class="retro-window-content">{{ $slot }}</div>
    </div>
