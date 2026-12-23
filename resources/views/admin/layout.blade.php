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
    $user = auth()->user();
    $initials = collect(preg_split('/\s+/', trim((string) $user->name)))->filter()->take(2)->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))->implode('') ?: 'A';
@endphp
<div class="admin-shell">
    <button type="button" class="admin-overlay" data-admin-overlay aria-label="Close menu"></button>
    <aside class="admin-sidebar" data-admin-sidebar>
        <div class="admin-sidebar-brand">
            <a href="{{ route('admin.dashboard') }}" class="block">
                <img src="{{ \App\Support\SiteSettings::logoUrl() }}" alt="NAAS Developers" class="h-9 w-auto">
                <span class="mt-2 block text-[11px] uppercase tracking-[0.2em] text-white/45">Control centre</span>
            </a>
        </div>
        <nav class="admin-sidebar-nav" aria-label="Admin">
            @foreach ($nav as [$group, $items])
                <div>
                    <p class="admin-nav-group">{{ $group }}</p>
                    <div class="mt-2 space-y-1">
                        @foreach ($items as [$label, $route, $active])
                            <a href="{{ route($route) }}" class="admin-nav-link {{ $active ? 'is-active' : '' }}">
                                <span class="flex items-center gap-2.5">
                                    <span class="admin-nav-icon" aria-hidden="true">
                                        @include('admin.partials.nav-icon', ['label' => $label])
                                    </span>
                                    <span>{{ $label }}</span>
                                </span>
                                @if ($label === 'Inquiries' && $newInquiries)
                                    <span class="admin-count">{{ $newInquiries }}</span>
                                @endif
                                @if ($label === 'Tour Data' && $newTours)
                                    <span class="admin-count">{{ $newTours }}</span>
                                @endif
                            </a>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </nav>
        <div class="admin-sidebar-foot">
            <p class="truncate text-xs text-white/45">{{ $user->email }}</p>
        </div>
    </aside>
    <div class="admin-main">
        <header class="admin-topbar">
            <div class="flex min-w-0 items-center gap-3">
                <button type="button" class="admin-btn-ghost lg:hidden" data-admin-menu aria-label="Open menu">Menu</button>
                <div class="min-w-0">
                    <p class="truncate text-sm font-medium text-ink">@yield('title', 'Admin')</p>
                    <p class="hidden truncate text-xs text-muted sm:block">NAAS Developers website</p>
                </div>
            </div>
            <div class="flex items-center gap-2 sm:gap-3">
                <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer" class="admin-btn-ghost !px-3 !py-2">View site</a>
                <div class="relative" data-user-menu>
                    <button type="button" class="admin-user-btn" data-user-toggle aria-expanded="false" aria-haspopup="menu" aria-label="Account menu">
                        <span class="admin-avatar">{{ $initials }}</span>
                        <span class="hidden text-left sm:block">
                            <span class="block max-w-36 truncate text-sm font-medium text-ink">{{ $user->name }}</span>
                            <span class="block max-w-36 truncate text-[11px] text-muted">{{ $user->username ?: $user->email }}</span>
                        </span>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="hidden h-4 w-4 text-ink/40 sm:block" aria-hidden="true"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 0 1 1.06.02L10 10.94l3.71-3.71a.75.75 0 1 1 1.06 1.06l-4.24 4.24a.75.75 0 0 1-1.06 0L5.21 8.29a.75.75 0 0 1 .02-1.08Z" clip-rule="evenodd"/></svg>
                    </button>
                    <div class="admin-dropdown hidden" data-user-dropdown role="menu">
                        <div class="border-b border-ink/8 px-3 py-2.5">
                            <p class="truncate text-sm font-medium text-ink">{{ $user->name }}</p>
                            <p class="truncate text-xs text-muted">{{ $user->email }}</p>
                        </div>
                        <a href="{{ route('admin.settings.edit') }}" class="admin-dropdown-link" role="menuitem">Settings</a>
                        <a href="{{ route('admin.account.edit') }}" class="admin-dropdown-link" role="menuitem">Account</a>
                        <form method="post" action="{{ route('admin.logout') }}">
                            @csrf
                            <button class="admin-dropdown-link w-full text-left text-red-700" type="submit" role="menuitem">Logout</button>
                        </form>
                    </div>
                </div>
            </div>
        </header>
        <main class="admin-content">
            @if (session('success'))
                <div class="admin-flash admin-flash-success">{{ session('success') }}</div>
            @endif
            @if ($errors->any())
                <div class="admin-flash admin-flash-error">Please correct the highlighted fields.</div>
            @endif
            @yield('content')
        </main>
    </div>
</div>
</body>
</html>
