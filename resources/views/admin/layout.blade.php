<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title>@yield('title', 'Admin') — NAAS</title>
    @include('partials.brand-icons')
    @vite(['resources/css/admin.css', 'resources/js/admin.js'])
</head>
<body>
@php
    $nav = [
        ['Overview', [
            ['Dashboard', 'admin.dashboard', request()->routeIs('admin.dashboard')],
        ]],
        ['Website', [
            ['Pages', 'admin.pages.index', request()->routeIs('admin.pages.*')],
            ['Projects', 'admin.projects.index', request()->routeIs('admin.projects.*')],
            ['Services', 'admin.services.index', request()->routeIs('admin.services.*')],
            ['Insights', 'admin.posts.index', request()->routeIs('admin.posts.*')],
            ['Villas', 'admin.villas.index', request()->routeIs('admin.villas.*')],
            ['Media', 'admin.media.index', request()->routeIs('admin.media.*')],
        ]],
        ['Inbox', [
            ['Inquiries', 'admin.inquiries.index', request()->routeIs('admin.inquiries.*')],
            ['Tour Data', 'admin.tours.index', request()->routeIs('admin.tours.*')],
        ]],
        ['System', [
            ['SEO Overview', 'admin.seo.index', request()->routeIs('admin.seo.*')],
            ['Settings', 'admin.settings.edit', request()->routeIs('admin.settings.*')],
            ['Account', 'admin.account.edit', request()->routeIs('admin.account.*')],
        ]],
    ];
    $newInquiries = \App\Models\Lead::query()->where('status', 'new')->count();
    $newTours = \Illuminate\Support\Facades\Schema::hasTable('tour_requests') ? \App\Models\TourRequest::query()->where('status', 'new')->count() : 0;
@endphp
<div class="admin-shell">
    <aside class="admin-sidebar hidden min-h-screen flex-col lg:flex" data-admin-sidebar>
        <div class="border-b border-white/10 px-5 py-5">
            <a href="{{ route('admin.dashboard') }}" class="block">
                <img src="{{ \App\Support\SiteSettings::logoUrl() }}" alt="NAAS Developers" class="h-9 w-auto">
                <span class="mt-2 block text-xs uppercase tracking-[0.18em] text-white/50">Admin</span>
            </a>
        </div>
        <nav class="flex-1 space-y-6 overflow-y-auto px-3 py-5">
            @foreach ($nav as [$group, $items])
                <div>
                    <p class="px-3 text-[10px] font-semibold uppercase tracking-[0.18em] text-white/35">{{ $group }}</p>
                    <div class="mt-2 space-y-1">
                        @foreach ($items as [$label, $route, $active])
                            <a href="{{ route($route) }}" class="admin-nav-link {{ $active ? 'is-active' : '' }}">
                                <span>{{ $label }}</span>
                                @if ($label === 'Inquiries' && $newInquiries)
                                    <span class="rounded-full bg-accent px-2 py-0.5 text-[10px] font-semibold text-ink">{{ $newInquiries }}</span>
                                @endif
                                @if ($label === 'Tour Data' && $newTours)
                                    <span class="rounded-full bg-accent px-2 py-0.5 text-[10px] font-semibold text-ink">{{ $newTours }}</span>
                                @endif
                            </a>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </nav>
        <div class="space-y-2 border-t border-white/10 p-4">
            <a href="{{ route('home') }}" target="_blank" class="admin-nav-link">View website</a>
            <form method="post" action="{{ route('admin.logout') }}">
                @csrf
                <button class="admin-nav-link w-full text-left" type="submit">Log out</button>
            </form>
        </div>
    </aside>
    <div class="min-w-0">
        <header class="flex items-center justify-between border-b border-ink/10 bg-white px-4 py-3 lg:px-8">
            <button type="button" class="admin-btn-ghost lg:hidden" data-admin-menu>Menu</button>
            <p class="text-sm text-muted">{{ auth()->user()->name }} · {{ auth()->user()->username ?: auth()->user()->email }}</p>
            <form method="post" action="{{ route('admin.logout') }}" class="lg:hidden">
                @csrf
                <button class="text-sm" type="submit">Log out</button>
            </form>
        </header>
        <main class="px-4 py-6 lg:px-8 lg:py-8">
            @if (session('success'))
                <div class="mb-6 border border-accent/40 bg-accent/10 px-4 py-3 text-sm">{{ session('success') }}</div>
            @endif
            @if ($errors->any())
                <div class="mb-6 border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">Please correct the highlighted fields.</div>
            @endif
            @yield('content')
        </main>
    </div>
</div>
</body>
</html>
