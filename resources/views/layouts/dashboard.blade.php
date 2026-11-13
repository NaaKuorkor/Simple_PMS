<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token()}}" />
    @vite (['resources/css/app.css', 'resources/js/app.js'])
    <title>@yield ('title', 'Simple PMS')</title>
</head>

<body class="min-h-screen justify-center items-center bg-sky-200">
    <header class="dashboard-header">
        <div class="dashboard-welcome">
            <h1>Welcome Back!</h1>
            <p>Ready to get things done?</p>
        </div>
        <form method="POST" action="{{ route('logout')}}">
            @csrf
            <x-retro-button type="submit" variant="primary"
                >Logout</x-retro-button
            >
        </form>
    </header>
    <main class="dashboard-content">
        @yield ('content')
    </main>
</body>
</html>
