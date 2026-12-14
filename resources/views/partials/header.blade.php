@php
    $nav = [
        ['label' => 'Projects', 'url' => route('projects.index'), 'active' => request()->routeIs('projects.*')],
        ['label' => 'Services', 'url' => route('services.index'), 'active' => request()->routeIs('services.*')],
        ['label' => 'Process', 'url' => route('process'), 'active' => request()->routeIs('process')],
        ['label' => 'Insights', 'url' => route('insights.index'), 'active' => request()->routeIs('insights.*')],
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
@endphp

<header class="site-header" data-site-header>
    <div class="container-naas flex h-[4.25rem] items-center justify-between gap-4">
        <a href="{{ route('home') }}" class="font-display text-lg font-extrabold tracking-[-0.03em] text-ink sm:text-xl">
            NAAS <span class="text-accent-deep">Developers</span>
        </a>

        <nav class="hidden items-center gap-8 lg:flex" aria-label="Primary">
            @foreach ($nav as $item)
                <a href="{{ $item['url'] }}" class="nav-link {{ ! empty($item['active']) ? 'nav-link-active' : '' }}">{{ $item['label'] }}</a>
            @endforeach
        </nav>

        <div class="hidden items-center gap-5 lg:flex">
            <a href="{{ route('portal') }}" class="nav-link {{ request()->routeIs('portal') ? 'nav-link-active' : '' }}">Portal</a>
            <a href="{{ \App\Support\Naas::whatsappUrl('Hi NAAS Developers, I’d like to discuss a project in Islamabad.') }}" class="btn-primary !px-4 !py-2.5 !text-[0.65rem]" target="_blank" rel="noopener noreferrer" data-ga-event="whatsapp_click" data-ga-label="header">WhatsApp</a>
        </div>

        <button type="button" class="btn-ghost !px-3 !py-2 lg:hidden" data-nav-toggle aria-expanded="false" aria-controls="mobile-nav">
            Menu
        </button>
    </div>

    <div id="mobile-nav" class="hidden border-t border-ink/10 bg-paper/95 backdrop-blur-xl lg:hidden" data-nav-panel>
        <nav class="container-naas flex flex-col gap-0.5 py-5" aria-label="Mobile">
            @foreach ($nav as $item)
                <a href="{{ $item['url'] }}" class="px-1 py-3 text-sm font-medium uppercase tracking-[0.12em] text-ink/80">{{ $item['label'] }}</a>
            @endforeach
            <a href="{{ route('portal') }}" class="px-1 py-3 text-sm font-medium uppercase tracking-[0.12em] text-ink/80">Client Portal</a>
            <a href="{{ \App\Support\Naas::whatsappUrl('Hi NAAS Developers, I’d like to discuss a project in Islamabad.') }}" class="btn-primary mt-3" target="_blank" rel="noopener noreferrer">WhatsApp</a>
        </nav>
    </div>
</header>
