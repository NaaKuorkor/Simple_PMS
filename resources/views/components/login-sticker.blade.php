@props ([
'title' => 'Login'
])

<div {{ $attributes->class(['login-sticker'])}}>
    <div class="login-sticker-top">
        <h2 class="login-sticker-title">{{ $title }}</h2>
    </div>
    <div class="login-sticker-content">{{ $slot }}</div>
</div>
