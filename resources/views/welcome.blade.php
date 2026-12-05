<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#fff8e7">
    <meta name="description" content="{{ $content['seo']['description'] }}">
    <meta name="keywords" content="{{ $content['seo']['keywords'] }}">
    <meta name="author" content="Veringroup and Eshrak G">
    <meta name="robots" content="index, follow, max-image-preview:large">
    <link rel="canonical" href="{{ $content['seo']['canonical_url'] }}">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="VELTRIX">
    <meta property="og:title" content="{{ $content['seo']['title'] }}">
    <meta property="og:description" content="{{ $content['seo']['description'] }}">
    <meta property="og:url" content="{{ $content['seo']['canonical_url'] }}">
    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="{{ $content['seo']['title'] }}">
    <meta name="twitter:description" content="{{ $content['seo']['description'] }}">
    <title>{{ $content['seo']['title'] }}</title>
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
    <link rel="icon" href="{{ asset('logo/veltrix-icon.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=dm-sans:400,500,600,700|space-grotesk:500,600,700" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/home.css') }}?v={{ filemtime(public_path('css/home.css')) }}" media="all">
    <script type="application/ld+json">@json($content['seo']['structured_data'])</script>
</head>
<body>
    <div class="site-shell">
        @include('home.partials.nav')
        <main>
            @include('home.partials.hero')
            @include('home.partials.platform')
            @include('home.partials.operations')
            @include('home.partials.pricing')
            @include('home.partials.developer')
            @include('home.partials.contact')
        </main>
        @include('home.partials.footer')
    </div>
    <script src="{{ asset('js/home.js') }}" defer></script>
</body>
</html>
