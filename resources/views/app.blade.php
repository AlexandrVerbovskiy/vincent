<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title inertia>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet"/>

    <!-- Scripts -->
    @routes
    @vite([
        'resources/js/app.js',
        'resources/js/nifty/tags.min.js',
        'resources/js/nifty/popper.min.js',
        'resources/js/nifty/nifty.min.js',
        'resources/js/nifty/chart.min.js',
        'resources/js/nifty/demo-purpose-only.min.js',
        'resources/js/nifty/bootstrap.min.js',
        "resources/js/Pages/{$page['component']}.vue"
    ])
    @inertiaHead
</head>
<body class="font-sans antialiased">
@inertia
</body>
</html>
