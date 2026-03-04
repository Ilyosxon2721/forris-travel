<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- ── SEO: Title & Description ─────────────────────────────── --}}
    <title>@yield('title', 'FORRIS TRAVEL — Туристическое агентство Узбекистана')</title>
    <meta name="description" content="@yield('meta_description', 'FORRIS TRAVEL — туры, авиабилеты, отели и визовая поддержка. Лучшие предложения для путешествий из Узбекистана.')">

    {{-- ── SEO: Canonical & Robots ─────────────────────────────── --}}
    <link rel="canonical" href="@yield('canonical', url()->current())">
    <meta name="robots" content="@yield('robots', 'index, follow')">

    {{-- ── SEO: Open Graph ─────────────────────────────────────── --}}
    <meta property="og:type"         content="@yield('og_type', 'website')">
    <meta property="og:url"          content="@yield('canonical', url()->current())">
    <meta property="og:title"        content="@yield('og_title', '')">
    <meta property="og:description"  content="@yield('og_description', '')">
    <meta property="og:image"        content="@yield('og_image', asset('images/og-default.jpg'))">
    <meta property="og:site_name"    content="FORRIS TRAVEL">
    <meta property="og:locale"       content="{{ str_replace('-', '_', app()->getLocale()) }}">

    {{-- ── SEO: Twitter Card ───────────────────────────────────── --}}
    <meta name="twitter:card"        content="summary_large_image">
    <meta name="twitter:title"       content="@yield('og_title', 'FORRIS TRAVEL')">
    <meta name="twitter:description" content="@yield('og_description', '')">
    <meta name="twitter:image"       content="@yield('og_image', asset('images/og-default.jpg'))">

    {{-- ── Fonts ──────────────────────────────────────────────── --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@400;500;600;700;800;900&family=Barlow:wght@300;400;500;600;700&display=swap"
          rel="stylesheet">

    {{-- ── Favicon ─────────────────────────────────────────────── --}}
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">

    {{-- ── Assets ──────────────────────────────────────────────── --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- ── Page-specific styles ────────────────────────────────── --}}
    @stack('styles')

    {{-- ── Structured Data (JSON-LD) ───────────────────────────── --}}
    @stack('schema')
</head>
<body class="bg-white antialiased">

    <x-header />

    <main>
        @yield('content')
    </main>

    <x-footer />

    @stack('scripts')
</body>
</html>
