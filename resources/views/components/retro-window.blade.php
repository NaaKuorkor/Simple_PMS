@props ([
'title' => 'Window',
'color' => 'lavender',
])

<div {{ $attributes->class(['retro-window']) }}>
    <div class="retro-window-titlebar retro-window-titlebar--{{ $color}}">
        <h2 class="retro-window-title">{{ $title }}</h2>
        <div class="retro-window-controls" aria-hidden="true">
            <button
                type="button"
                class="retro-window-close"
                @click="$dispatch('close-modal')"
            >
                &times;
            </button>
        </div>
    </div>

    <div class="retro-window-content">{{ $slot }}</div>
</div>
