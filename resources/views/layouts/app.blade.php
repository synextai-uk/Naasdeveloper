<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name').' | Luxury Construction in Islamabad')</title>
    <meta name="description" content="@yield('meta_description', 'NAAS Developers — residential and commercial construction in Islamabad. Architecture, turnkey build, premium finishing. Luxury. Precision. Permanence.')">
    <link rel="canonical" href="@yield('canonical', url()->current())">
    <meta property="og:title" content="@yield('title', config('app.name'))">
    <meta property="og:description" content="@yield('meta_description', 'Islamabad residential & commercial construction — Luxury. Precision. Permanence.')">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:site_name" content="NAAS Developers">
    <meta property="og:locale" content="en_PK">
    @hasSection('og_image')
        <meta property="og:image" content="@yield('og_image')">
    @else
        <meta property="og:image" content="{{ url('/images/og-default.svg') }}">
    @endif
    <meta name="twitter:card" content="summary_large_image">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=syne:600,700,800|dm-sans:400,500,600,700" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @include('partials.analytics')
    @stack('head')
    @include('partials.schema-organization')
</head>
<body class="min-h-screen flex flex-col">
    <a href="#main" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:bg-accent focus:px-4 focus:py-2">Skip to content</a>
    @include('partials.header')
    <main id="main" class="flex-1">
        @yield('content')
    </main>
    @include('partials.footer')
    @include('partials.whatsapp-fab')
</body>
</html>
