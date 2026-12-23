@php
    $nav = [
        ['label' => 'Home', 'url' => route('home'), 'active' => request()->routeIs('home')],
        ['label' => 'Projects', 'url' => route('projects.index'), 'active' => request()->routeIs('projects.*')],
        ['label' => 'Services', 'url' => route('services.index'), 'active' => request()->routeIs('services.*')],
        ['label' => 'Process', 'url' => route('process'), 'active' => request()->routeIs('process')],
        ['label' => 'Portal', 'url' => route('portal'), 'active' => request()->routeIs('portal')],
        ['label' => 'Resources', 'url' => route('resources'), 'active' => request()->routeIs(['resources', 'tools.*', 'costs.*', 'compare.*', 'checklists.*', 'glossary', 'standards', 'payment', 'guides.*', 'faqs', 'why', 'locations.*'])],
        ['label' => 'About', 'url' => route('about'), 'active' => request()->routeIs('about')],
        ['label' => 'Contact', 'url' => route('contact.show'), 'active' => request()->routeIs('contact.*')],
    ];
    if (! empty($showVillasNav)) {
        array_splice($nav, 1, 0, [[
            'label' => 'Villas',
            'url' => route('villas.index'),
            'active' => request()->routeIs('villas.*'),
        ]]);
    }
    $isHome = request()->routeIs('home');
@endphp

<header class="site-header {{ $isHome ? '' : 'is-scrolled !relative' }}" data-site-header data-home-header="{{ $isHome ? '1' : '0' }}">
    <div class="container-naas flex h-[84px] items-center justify-between gap-4">
        <div class="flex items-center gap-4 sm:gap-5">
            <button type="button" class="menu-toggle flex flex-col justify-center gap-[5px] text-white lg:hidden" data-nav-toggle aria-expanded="false" aria-controls="mobile-nav" aria-label="Open menu">
                <span class="block h-[2px] w-6 bg-current"></span>
                <span class="block h-[2px] w-[14px] bg-current"></span>
            </button>
            <a href="{{ route('home') }}" class="header-logo shrink-0" aria-label="NAAS Developers home" data-logo-typewriter>
                <span class="header-logo-mark" data-logo-type="NAAS"><span class="header-logo-typed">NAAS</span><span class="header-logo-caret" aria-hidden="true"></span></span>
                <span class="header-logo-sub" data-logo-type="DEVELOPERS"><span class="header-logo-typed">DEVELOPERS</span></span>
            </a>
        </div>

        <div class="flex items-center gap-4 sm:gap-6 lg:gap-8">
            <nav class="hidden items-center gap-6 lg:flex xl:gap-8" aria-label="Primary">
                @foreach ($nav as $item)
                    <a href="{{ $item['url'] }}" class="nav-link {{ ! empty($item['active']) ? 'nav-link-active' : '' }}">{{ $item['label'] }}</a>
                @endforeach
            </nav>
            <a href="tel:+{{ config('naas.whatsapp_e164') }}" class="header-phone hidden text-[14px] font-medium text-white xl:inline">{{ config('naas.phone_display') }}</a>
            <a href="{{ route('tour') }}" class="btn-primary !py-3.5 !text-[12px] sm:!px-5" data-ga-event="cta_tour" data-ga-label="header">
                Schedule A Tour
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-4 w-4" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="1"/><path d="M3 10h18M8 3v4M16 3v4"/></svg>
            </a>
        </div>
    </div>

    <div id="mobile-nav" class="hidden border-t border-ink/10 bg-white" data-nav-panel>
        <nav class="container-naas flex flex-col gap-1 py-5" aria-label="Menu">
            @foreach ($nav as $item)
                <a href="{{ $item['url'] }}" class="py-3 text-base font-medium text-ink">{{ $item['label'] }}</a>
            @endforeach
            <a href="{{ route('resources') }}" class="py-3 text-base font-medium text-ink">Resources &amp; tools</a>
            <a href="{{ route('costs.index') }}" class="py-3 text-base font-medium text-ink">Construction cost</a>
            <a href="{{ route('portal') }}" class="py-3 text-base font-medium text-ink">Client Portal</a>
            <a href="{{ \App\Support\Naas::whatsappUrl() }}" class="btn-primary mt-3" target="_blank" rel="noopener noreferrer">WhatsApp</a>
        </nav>
    </div>
</header>
