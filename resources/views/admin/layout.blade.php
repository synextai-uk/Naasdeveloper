<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title>@yield('title', 'Admin') — NAAS</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-paper text-ink">
    @auth
        <header class="border-b border-ink/10 bg-white">
            <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-5 py-4">
                <div class="flex items-center gap-6">
                    <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-3" aria-label="NAAS Admin">
                        <img src="{{ asset('images/logo-naas.png') }}" alt="NAAS Developers" class="h-9 w-auto" width="250" height="92">
                        <span class="text-sm font-semibold tracking-wide text-ink/70">Admin</span>
                    </a>
                    <nav class="hidden gap-4 text-sm sm:flex">
                        <a href="{{ route('admin.projects.index') }}" class="hover:text-accent-deep">Projects</a>
                        <a href="{{ route('admin.posts.index') }}" class="hover:text-accent-deep">Insights</a>
                        <a href="{{ route('admin.villas.index') }}" class="hover:text-accent-deep">Villas</a>
                        <a href="{{ route('admin.leads.index') }}" class="hover:text-accent-deep">Leads</a>
                        <a href="{{ route('home') }}" class="hover:text-accent-deep" target="_blank">View site</a>
                    </nav>
                </div>
                <form method="post" action="{{ route('admin.logout') }}">
                    @csrf
                    <button class="btn-ghost !py-2 !text-xs" type="submit">Log out</button>
                </form>
            </div>
        </header>
    @endauth
    <main class="mx-auto max-w-6xl px-5 py-8">
        @if (session('success'))
            <div class="mb-6 border border-accent/40 bg-accent/10 px-4 py-3 text-sm">{{ session('success') }}</div>
        @endif
        @yield('content')
    </main>
</body>
</html>
