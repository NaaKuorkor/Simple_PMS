<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Red Potatoes</title>
    <style>
        .auth-layout {
            background-image: url("{{ asset('images/first_paper.jpeg') }}");
        }
    </style>

    @vite (['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="auth-layout">
    <main class="auth-content">
        @yield ('content')
    </main>
</body>
</html>
