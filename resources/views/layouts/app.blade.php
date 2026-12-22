<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name', 'Emely Fashion'))</title>
    <meta name="description" content="@yield('description', 'Emely Fashion – Custom fashion & sprei pre-order, dibuat rapi sesuai ukuran dan selera Anda.')">
    <meta name="theme-color" content="#1B1719">

    <meta property="og:title" content="@yield('title', 'Emely Fashion – Custom Fashion & Sprei Pre-Order')">
    <meta property="og:description" content="@yield('description', 'Emely Fashion – Custom fashion & sprei pre-order, dibuat rapi sesuai ukuran dan selera Anda.')">
    <meta property="og:type" content="website">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600&family=DM+Sans:wght@300;400;500;600&family=Great+Vibes&display=swap" rel="stylesheet">

    @php
        $cssVer = file_exists(public_path('css/style.css')) ? filemtime(public_path('css/style.css')) : time();
        $jsVer  = file_exists(public_path('js/app.js')) ? filemtime(public_path('js/app.js')) : time();
    @endphp
    <link rel="stylesheet" href="/css/style.css?v={{ $cssVer }}">
</head>
<body>
    @yield('content')

    <script src="/js/app.js?v={{ $jsVer }}" defer></script>
</body>
</html>