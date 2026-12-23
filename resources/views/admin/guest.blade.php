<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <meta name="theme-color" content="#1c2b24">
    <title>@yield('title', 'Admin') — NAAS</title>
    @include('partials.brand-icons')
    @vite(['resources/css/admin.css', 'resources/js/admin.js'])
</head>
<body class="min-h-screen bg-ink text-white">
    <div class="grid min-h-screen lg:grid-cols-2">
        <aside class="relative hidden overflow-hidden lg:flex lg:flex-col lg:justify-between lg:p-12">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.28em] text-accent">NAAS Developers</p>
                <h1 class="mt-6 max-w-md font-sans text-4xl font-semibold leading-tight">Website control centre</h1>
                <p class="mt-4 max-w-sm text-sm leading-relaxed text-white/65">Luxury. Precision. Permanence. Sign in to update projects, pages, SEO, and enquiries.</p>
            </div>
            <p class="text-xs text-white/40">{{ config('naas.address') }}</p>
            <div class="pointer-events-none absolute -right-16 -bottom-16 h-72 w-72 rounded-full border border-accent/20"></div>
        </aside>
        <main class="flex items-center justify-center bg-paper px-5 py-12 text-charcoal">
            <div class="admin-guest-panel w-full max-w-md">
                @if (session('success'))
                    <div class="mb-5 border border-accent/40 bg-accent/10 px-4 py-3 text-sm">{{ session('success') }}</div>
                @endif
                @yield('content')
            </div>
        </main>
    </div>
</body>
</html>
