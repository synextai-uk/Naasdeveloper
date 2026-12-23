@extends('layouts.app')

@push('head')
    <link rel="preload" as="image" type="image/avif" media="(max-width: 1023px)" imagesrcset="{{ asset('images/doma/hero-mobile-480.avif') }} 480w, {{ asset('images/doma/hero-mobile-722.avif') }} 722w, {{ asset('images/doma/hero-mobile-780.avif') }} 780w" imagesizes="100vw" fetchpriority="high">
@endpush

@section('title', 'NAAS Developers | Luxury Construction in Islamabad')
@section('meta_description', 'NAAS Developers (Pvt) Ltd — residential, commercial and turnkey construction in Islamabad. Architecture, grey structure, premium finishing. Call/WhatsApp +92 345 2207866.')

@section('content')
{{-- 1. HERO — Doma Home-02 --}}
<section class="doma-hero" data-hero-build>
    <div class="doma-hero-bg" style="background-image: url('{{ asset('images/doma/background_01.jpg') }}')"></div>
    <div class="doma-hero-overlay" aria-hidden="true"></div>
    <div class="hero-blueprint-grid" aria-hidden="true"></div>
    <div class="hero-build">
        <picture>
            <source media="(min-width: 1024px)" srcset="{{ asset('images/doma/hero_building.png') }}">
            <img class="hero-build-img" src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///ywAAAAAAQABAAACAUwAOw==" alt="NAAS residential towers above a commercial podium" width="1920" height="1581" fetchpriority="high">
        </picture>
        <svg class="hero-build-lines" viewBox="0 0 1920 1581" preserveAspectRatio="none" aria-hidden="true">
            <g class="hero-dim">
                <path pathLength="1" d="M470 1172 V12 M456 1172 H484 M456 12 H484"/>
                @for ($y = 1172 - 64; $y > 20; $y -= 64)
                    <path pathLength="1" d="M462 {{ $y }} H478" style="animation-delay: {{ number_format(0.35 + ((1172 - $y) / 1160) * 2.15, 2) }}s"/>
                @endfor
            </g>
            <g class="hero-floors">
                @for ($i = 0; $i < 9; $i++)
                    <path pathLength="1" d="M620 {{ 980 - ($i * 78) }} H1188" style="animation-delay: {{ number_format(0.7 + ($i * 0.18), 2) }}s"/>
                @endfor
            </g>
            <g class="hero-crane">
                <path pathLength="1" d="M1548 1000 V380 M1580 1000 V380"/>
                <path pathLength="1" d="M1548 1000 L1580 960 L1548 920 L1580 880 L1548 840 L1580 800 L1548 760 L1580 720 L1548 680 L1580 640 L1548 600 L1580 560 L1548 520 L1580 480 L1548 440 L1580 400"/>
                <path pathLength="1" d="M1310 380 H1860 M1310 402 H1860"/>
                <path pathLength="1" d="M1310 402 L1330 380 L1350 402 L1370 380 L1390 402 L1410 380 L1430 402 L1450 380 L1470 402 L1490 380 L1510 402 L1530 380 L1548 402"/>
                <path pathLength="1" d="M1564 318 L1310 380 M1564 318 L1860 380 M1548 380 L1564 318 L1580 380"/>
                <rect x="1800" y="402" width="60" height="36" class="hero-crane-solid"/>
                <g class="hero-crane-trolley">
                    <g class="hero-crane-hook">
                        <line x1="1345" y1="402" x2="1345" y2="450"/>
                        <path d="M1345 450 v12 a8 8 0 1 0 8 8"/>
                        <path d="M1345 450 L1305 476 M1345 450 L1385 476"/>
                        <rect x="1295" y="476" width="100" height="12" class="hero-crane-solid"/>
                    </g>
                </g>
            </g>
        </svg>
        <div class="hero-level" data-hero-level aria-hidden="true">
            <span class="hero-level-tag">Build <span data-hero-pct>100</span>%</span>
        </div>
        <p class="hero-callout hero-callout-res" aria-hidden="true"><span>Residential</span> Towers and homes</p>
        <p class="hero-callout hero-callout-com" aria-hidden="true"><span>Commercial</span> Podium, lobby and frontage</p>
    </div>
    <div class="hero-build-hud" aria-hidden="true">
        <p class="hero-build-kicker">NAAS construction</p>
        <p class="hero-build-stage" data-hero-stage>Residential &amp; commercial</p>
        <p class="hero-build-scope" data-hero-scope>Homes and commercial buildings, built to occupy</p>
        <div class="hero-build-meter"><span data-hero-meter></span></div>
        <div class="hero-build-modes">
            <span data-hero-mode="commercial">Commercial</span>
            <span data-hero-mode="residential">Residential</span>
        </div>
    </div>
    <div class="hero-build-mobile">
        <div class="hero-build-hud hero-build-hud-mobile" aria-hidden="true">
            <p class="hero-build-kicker">NAAS construction</p>
            <p class="hero-build-stage" data-hero-stage>Residential &amp; commercial</p>
            <p class="hero-build-scope" data-hero-scope>Homes and commercial buildings, built to occupy</p>
            <div class="hero-build-meter"><span data-hero-meter></span></div>
            <div class="hero-build-modes">
                <span data-hero-mode="commercial">Commercial</span>
                <span data-hero-mode="residential">Residential</span>
            </div>
        </div>
        <div class="hero-mobile-frame">
            <picture>
                <source media="(max-width: 1023px)" type="image/avif" srcset="{{ asset('images/doma/hero-mobile-480.avif') }} 480w, {{ asset('images/doma/hero-mobile-722.avif') }} 722w, {{ asset('images/doma/hero-mobile-780.avif') }} 780w" sizes="100vw">
                <source media="(max-width: 1023px)" type="image/webp" srcset="{{ asset('images/doma/hero-mobile-480.webp') }} 480w, {{ asset('images/doma/hero-mobile-722.webp') }} 722w, {{ asset('images/doma/hero-mobile-780.webp') }} 780w" sizes="100vw">
                <source media="(max-width: 1023px)" srcset="{{ asset('images/doma/hero_responsive.png') }}">
                <img class="doma-hero-building-mobile hero-build-rise" src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///ywAAAAAAQABAAACAUwAOw==" alt="NAAS residential towers above a commercial podium" width="780" height="1217" fetchpriority="high">
            </picture>
            <div class="hero-level hero-level-mobile" data-hero-level aria-hidden="true">
                <span class="hero-level-tag">Build <span data-hero-pct>100</span>%</span>
            </div>
            <p class="hero-callout hero-callout-res" aria-hidden="true"><span>Residential</span> Towers</p>
            <p class="hero-callout hero-callout-com" aria-hidden="true"><span>Commercial</span> Podium</p>
        </div>
    </div>

    <div class="doma-hero-copy">
        <div class="doma-hero-copy-top fade-up">
            <h1 class="doma-hero-title">{!! nl2br(e(str_replace(' — ', "\n", $page?->field('hero_title', config('naas.home_headline')) ?? config('naas.home_headline')))) !!}</h1>
            <p class="doma-hero-location">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-4 w-4 shrink-0" aria-hidden="true"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5A2.5 2.5 0 1 1 12 6a2.5 2.5 0 0 1 0 5.5z"/></svg>
                {{ config('naas.address_lines')[2] ?? 'Top City-1' }}, Islamabad, Pakistan
            </p>
        </div>
        <div class="doma-hero-copy-bottom fade-up">
            <p class="doma-hero-lead">Luxury Construction in Islamabad — architecture, construction and premium finishing under one roof.</p>
        </div>
    </div>
</section>

{{-- 2. INTRO + STATS — headline right, 4 counters in a row --}}
<section class="bg-ink text-white">
    <div class="container-naas py-16 lg:py-20">
        <div class="reveal grid gap-10 lg:grid-cols-2 lg:items-start">
            <div class="hidden lg:block" aria-hidden="true"></div>
            <div>
                <h2 class="doma-thought-title">Thoughtfully designed homes and commercial spaces — architecture, construction and finishing coordinated under one Islamabad team.</h2>
            </div>
        </div>
        <div class="reveal mt-14 grid grid-cols-2 gap-x-8 gap-y-12 lg:grid-cols-4 lg:gap-x-10">
            <div class="stat-block">
                <div class="stat-top">
                    <span class="stat-prefix">from</span>
                    <span class="stat-value"><span data-counter="1">0</span></span>
                    <span class="stat-suffix">Kanal</span>
                </div>
                <p class="stat-label">Residential Plots</p>
            </div>
            <div class="stat-block">
                <div class="stat-top">
                    <span class="stat-prefix">up to</span>
                    <span class="stat-value"><span data-counter="4">0</span></span>
                    <span class="stat-suffix">Kanal</span>
                </div>
                <p class="stat-label">Estate Residences</p>
            </div>
            <div class="stat-block">
                <div class="stat-top">
                    <span class="stat-value"><span data-counter="8">0</span></span>
                    <span class="stat-suffix">stages</span>
                </div>
                <p class="stat-label">Defined Process</p>
            </div>
            <div class="stat-block">
                <div class="stat-top">
                    <span class="stat-value"><span data-counter="4">0</span></span>
                    <span class="stat-suffix">services</span>
                </div>
                <p class="stat-label">Integrated Delivery</p>
            </div>
        </div>
    </div>
</section>

{{-- 2b. FROM PLOT TO KEYS — scroll-built residential + commercial elevation --}}
@include('partials.home.build-story')

{{-- 3. PLACES — image LEFT, content RIGHT (matches reference) --}}
<section class="bg-ink text-white">
    <div class="grid lg:grid-cols-2">
        <div class="relative min-h-[420px] lg:min-h-[760px]">
            <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('{{ asset('images/doma/places_left.jpg') }}')"></div>
        </div>
        <div class="flex flex-col justify-center px-5 py-14 sm:px-10 lg:px-14 lg:py-16">
            <div class="reveal max-w-lg">
                <p class="eyebrow eyebrow-line">{{ config('naas.tagline') }}</p>
                <h2 class="mt-5 font-display text-[clamp(1.85rem,3vw,2.5rem)] font-normal leading-[1.2] text-white">Creating exceptional places to call home</h2>
                <p class="mt-5 text-[15px] leading-relaxed text-white/70">From ready-made designer villas to custom homes and commercial spaces — architectural planning, grey structure and premium finishing under one roof in Islamabad.</p>
                <a href="{{ route('about') }}" class="btn-text mt-8">
                    About NAAS Developers
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 40 12" fill="none" class="h-3 w-10 text-accent" aria-hidden="true"><path d="M0 6h38M32 1l7 5-7 5" stroke="currentColor" stroke-width="1.5"/></svg>
                </a>

                <div class="agent-card mt-12">
                    <img src="{{ asset('images/doma/agent.jpg') }}" alt="{{ config('naas.ceo.name') }}" class="agent-photo" width="90" height="127" loading="lazy">
                    <div>
                        <p class="font-display text-[22px] text-ink">{{ config('naas.ceo.name') }}</p>
                        <p class="mt-1 text-[11px] font-semibold uppercase tracking-[0.18em] text-accent-ink">{{ config('naas.ceo.title') }}</p>
                        <p class="mt-3 text-sm text-ink/70">
                            <a class="hover:text-accent-ink" href="tel:+{{ config('naas.whatsapp_e164') }}">{{ config('naas.phone_display') }}</a>
                        </p>
                        <p class="mt-1 text-sm text-ink/70">
                            <a class="hover:text-accent-ink" href="mailto:{{ config('naas.public_email') }}">{{ config('naas.public_email') }}</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 4. ROOM TABS — full-bleed image + overlay copy --}}
<section class="doma-room-tabs bg-ink" data-room-tabs>
    <div class="doma-room-media">
        @php
            $roomImages = [
                asset('images/doma/tab_1.jpg'),
                asset('images/doma/tab_4.jpg'),
                asset('images/doma/tab_bath.jpg'),
                asset('images/doma/tab_kitchen.jpg'),
                asset('images/doma/tab_balcony.jpg'),
            ];
        @endphp
        @foreach ($roomImages as $i => $src)
            <img src="{{ $src }}" alt="" class="doma-room-img {{ $i === 0 ? 'is-active' : '' }}" data-room-panel="{{ $i }}" loading="lazy">
        @endforeach
        <div class="doma-room-shade"></div>
    </div>
    <div class="container-naas relative z-10 py-10 lg:py-14">
        <div class="reveal flex flex-wrap gap-6 border-b border-white/20 pb-1 sm:gap-8">
            @foreach (['Living Room', 'Bedroom', 'Bathroom', 'Kitchen', 'Balcony'] as $i => $room)
                <button type="button" class="room-tab room-tab-light {{ $i === 0 ? 'is-active' : '' }}" data-room-tab="{{ $i }}">{{ $room }}</button>
            @endforeach
        </div>
        <div class="reveal mt-10 max-w-md">
            <p class="eyebrow eyebrow-line">Refined Details</p>
            <h3 class="mt-4 font-display text-[clamp(1.5rem,2.5vw,2rem)] text-white" data-room-title>Premium Glazing</h3>
            <p class="mt-4 text-[15px] leading-relaxed text-white/75" data-room-copy>High-performance glass improves efficiency and natural illumination.</p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('tour') }}" class="btn-primary">Schedule A Tour</a>
                <a href="{{ route('projects.index') }}" class="btn-secondary">Download</a>
            </div>
        </div>
    </div>
</section>

{{-- 5. MATERIAL INTEGRITY --}}
<section class="overflow-hidden bg-cream">
    <div class="container-naas section-y">
        <div class="reveal grid items-center gap-10 lg:grid-cols-2 lg:gap-16">
            <div class="integrity-panel" style="background-image: linear-gradient(160deg, rgba(16, 50, 45, 0.72), rgba(16, 50, 45, 0.5)), url('{{ asset('images/doma/places_img.jpg') }}')">
                <div class="integrity-stats">
                    <div class="text-center">
                        <p class="stat-value !text-[clamp(2.5rem,4vw,3.25rem)]"><span data-counter="65">0</span>%</p>
                        <p class="mt-3 text-[11px] font-semibold uppercase tracking-[0.16em] text-white/80">Noise Reduction</p>
                    </div>
                    <div class="text-center">
                        <p class="stat-value !text-[clamp(2.5rem,4vw,3.25rem)]"><span data-counter="30">0</span>%</p>
                        <p class="mt-3 text-[11px] font-semibold uppercase tracking-[0.16em] text-white/80">Better Insulation</p>
                    </div>
                    <div class="text-center">
                        <p class="stat-value !text-[clamp(2.5rem,4vw,3.25rem)]"><span data-counter="75">0</span>%</p>
                        <p class="mt-3 text-[11px] font-semibold uppercase tracking-[0.16em] text-white/80">More Daylight</p>
                    </div>
                </div>
            </div>
            <div>
                <p class="eyebrow eyebrow-line">Building Design</p>
                <h2 class="mt-4 font-display text-[clamp(1.85rem,3vw,2.5rem)] font-normal leading-[1.2] text-ink">A building shaped by material integrity</h2>
                <p class="mt-5 max-w-md text-[15px] leading-relaxed text-ink/70">A refined combination of structure, surface, and finish creates a building designed for longevity, comfort, and visual consistency.</p>
            </div>
        </div>

        <div class="reveal mt-16 grid gap-10 sm:grid-cols-2 lg:grid-cols-4 lg:gap-8">
            @foreach ([
                ['title' => 'Acoustic Comfort', 'body' => 'Advanced sound insulation helps reduce outside noise and enhance everyday comfort and privacy.'],
                ['title' => 'Sustainable Materials', 'body' => 'Responsibly sourced materials selected for durability, efficiency, and environmental performance.'],
                ['title' => 'Smart Home Ready', 'body' => 'Ready for the integration of advanced security, comfort, and energy management systems.'],
                ['title' => 'Energy Efficient Construction', 'body' => 'High-performance building systems designed to reduce energy consumption and operating costs.'],
            ] as $item)
                <div>
                    <h3 class="text-[12px] font-bold uppercase tracking-[0.16em] text-ink">{{ $item['title'] }}</h3>
                    <p class="mt-3 text-sm leading-relaxed text-ink/70">{{ $item['body'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- 6. SLIDING SERVICE / SCOPE CARDS --}}
<section class="sliding-cards" data-sliding-cards>
    @foreach ([
        ['label' => 'Custom Homes', 'img' => 'banner_1.jpg', 'scope' => '1–4 Kanal plots', 'focus' => 'Design to handover', 'cta' => route('contact.show', ['type' => 'custom'])],
        ['label' => 'Commercial', 'img' => 'banner_2.jpg', 'scope' => 'Towers & arcades', 'focus' => 'TopCity · Bahria · Blue Area', 'cta' => route('contact.show', ['type' => 'commercial']), 'active' => true],
        ['label' => 'Turnkey', 'img' => 'banner_3.jpg', 'scope' => 'Grey to finish', 'focus' => 'One coordinated team', 'cta' => route('services.show', 'complete-construction')],
    ] as $i => $type)
        <article class="sliding-card {{ ! empty($type['active']) ? 'is-active' : '' }}" data-sliding-card style="background-image: url('{{ asset('images/doma/'.$type['img']) }}')">
            <button type="button" class="sliding-card-title" data-sliding-trigger>{{ $type['label'] }}</button>
            <div class="sliding-card-body">
                <div class="sliding-card-meta">
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-white/70">Typical scope</p>
                        <p class="mt-2 font-ui text-xl font-medium text-white sm:text-2xl">{{ $type['scope'] }}</p>
                    </div>
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-white/70">Delivery</p>
                        <p class="mt-2 font-ui text-xl font-medium text-white sm:text-2xl">{{ $type['focus'] }}</p>
                    </div>
                </div>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('projects.index') }}" class="btn-secondary">View projects</a>
                    <a href="{{ $type['cta'] }}" class="btn-primary">Enquire</a>
                </div>
            </div>
        </article>
    @endforeach
</section>

{{-- 7. FEATURED PROJECTS (from NAAS portfolio) --}}
@include('partials.blueprint-filter')
<section class="section-y bg-ink text-white">
    <div class="container-naas">
        <div class="reveal flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <h2 class="font-display text-[clamp(1.5rem,2.5vw,2.5rem)] font-normal leading-snug text-white max-w-xl">Selected works from the NAAS Developers portfolio</h2>
            <a href="{{ route('projects.index') }}" class="btn-text shrink-0">All projects <span aria-hidden="true">→</span></a>
        </div>
        <div class="mt-12 grid gap-8 md:grid-cols-3">
            @php
                $fallbackCards = [
                    ['title' => 'Hadi Tower', 'tag' => 'Commercial', 'meta' => 'TopCity-1, Islamabad (near IIAP)', 'img' => 'floor_1.jpg', 'slug' => 'hadi-tower'],
                    ['title' => 'Bahria Enclave Residence', 'tag' => 'Residential · 2 Kanal', 'meta' => 'Bahria Enclave, Islamabad', 'img' => 'floor_2.jpg', 'slug' => 'bahria-enclave-residence'],
                    ['title' => 'Eighteen Estate Residence', 'tag' => 'Residential · 4 Kanal', 'meta' => 'Eighteen, Islamabad', 'img' => 'floor_3.jpg', 'slug' => 'eighteen-estate-residence'],
                ];
            @endphp
            @foreach ($fallbackCards as $i => $card)
                @php $project = $featured[$i] ?? null; @endphp
                <article class="featured-card reveal">
                    <a href="{{ $project ? route('projects.show', $project) : route('projects.show', $card['slug']) }}" class="group block" data-ga-event="select_project" data-ga-label="{{ $project->slug ?? $card['slug'] }}">
                        @php $coverSrc = $project && $project->coverUrl() ? $project->coverUrl() : asset('images/doma/'.$card['img']); @endphp
                        <div class="blueprint-media relative aspect-square overflow-hidden bg-ink-soft" data-blueprint-media>
                            <img
                                src="{{ $coverSrc }}"
                                alt="{{ $project->title ?? $card['title'] }}"
                                class="h-full w-full object-cover"
                                loading="lazy"
                            >
                            <div class="blueprint-layer" aria-hidden="true">
                                <img src="{{ $coverSrc }}" alt="" loading="lazy">
                            </div>
                            <span class="blueprint-tag blueprint-tag-draw" aria-hidden="true">Drawing</span>
                            <span class="blueprint-tag blueprint-tag-built" aria-hidden="true">Built</span>
                        </div>
                        <p class="mt-5 text-[11px] font-semibold uppercase tracking-[0.18em] text-accent">
                            {{ $project ? $project->typeLabel() : explode(' · ', $card['tag'])[0] }}
                            @if ($project?->size || str_contains($card['tag'], 'Kanal'))
                                · {{ $project->size ?? trim(explode('·', $card['tag'])[1] ?? '') }}
                            @endif
                        </p>
                        <h3 class="mt-2 font-display text-[28px] text-white">{{ $project->title ?? $card['title'] }}</h3>
                        <p class="mt-2 text-sm text-white/70">{{ $project ? $project->metaLine() : $card['meta'] }}</p>
                        <span class="btn-text mt-5 !normal-case tracking-normal">View project <span aria-hidden="true">→</span></span>
                    </a>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- 8. AMENITIES — full-bleed stacked moving cards --}}
<section class="bg-ink">
    @foreach ([
        ['title' => 'Architecture', 'sub' => 'Planning & 3D visualization', 'img' => 'amenity_1.jpg', 'icon' => 'plan'],
        ['title' => 'Construction', 'sub' => 'Grey structure to MEP', 'img' => 'amenity_2.jpg', 'icon' => 'crane'],
        ['title' => 'Finishing', 'sub' => 'Interiors built to spec', 'img' => 'amenity_3.jpg', 'icon' => 'tiles'],
        ['title' => 'Client Portal', 'sub' => 'Milestones you can track', 'img' => 'amenity_4.jpg', 'icon' => 'portal'],
    ] as $amenity)
        <article class="moving-card" style="background-image: url('{{ asset('images/doma/'.$amenity['img']) }}')">
            <div class="moving-card-label reveal">
                @include('partials.home.trade-icon', ['icon' => $amenity['icon']])
                <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-accent">{{ $amenity['title'] }}</p>
                <h3 class="mt-2 font-display text-[clamp(1.75rem,3vw,2.25rem)] text-white">{{ $amenity['sub'] }}</h3>
            </div>
        </article>
    @endforeach
</section>

{{-- 9. LOCATION / MAP — office context --}}
<section class="doma-map">
    <div class="doma-map-bg" style="background-image: url('{{ asset('images/doma/map_bg.jpg') }}')"></div>
    <svg class="map-rings reveal" viewBox="0 0 600 600" aria-hidden="true">
        <circle cx="300" cy="300" r="90" pathLength="1"/>
        <circle cx="300" cy="300" r="170" pathLength="1"/>
        <circle cx="300" cy="300" r="250" pathLength="1"/>
        <path d="M300 30 V570 M30 300 H570" pathLength="1"/>
        <circle class="map-pulse" cx="300" cy="300" r="10"/>
        <circle class="map-pin" cx="300" cy="300" r="6"/>
    </svg>
    <div class="container-naas relative z-10 py-16 lg:py-20">
        <div class="reveal mb-10 max-w-xl">
            <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-white">Our office</p>
            <p class="mt-3 text-sm leading-relaxed text-white/80">{{ config('naas.address') }}</p>
        </div>
        <div class="reveal grid gap-6 sm:grid-cols-3">
            <div class="map-stat">
                <p class="stat-value !text-4xl">IIAP</p>
                <p class="mt-2 text-sm text-white/80">nearby</p>
                <p class="mt-3 text-[11px] font-semibold uppercase tracking-[0.16em] text-white">Islamabad Airport</p>
            </div>
            <div class="map-stat">
                <p class="stat-value !text-4xl">Top City</p>
                <p class="mt-2 text-sm text-white/80">Kunwar Block</p>
                <p class="mt-3 text-[11px] font-semibold uppercase tracking-[0.16em] text-white">Airport Business Centre</p>
            </div>
            <div class="map-stat">
                <p class="stat-value !text-4xl">ISB</p>
                <p class="mt-2 text-sm text-white/80">&amp; Rawalpindi</p>
                <p class="mt-3 text-[11px] font-semibold uppercase tracking-[0.16em] text-white">Project Coverage</p>
            </div>
        </div>
    </div>
</section>

{{-- 10. PROCESS STEPS --}}
<section class="section-y bg-cream">
    <div class="container-naas">
        <div class="reveal mx-auto max-w-2xl text-center lg:max-w-[670px]">
            <h2 class="font-display text-[clamp(1.85rem,3vw,2.5rem)] font-normal leading-[1.2] text-ink">{{ config('naas.process_intro') }}</h2>
        </div>
        <div class="schedule-strip reveal mt-12" aria-hidden="true">
            @foreach (config('naas.process_steps') as $i => $s)
                <div class="schedule-cell" style="--i: {{ $i }}">
                    <span class="schedule-num">{{ $s['num'] }}</span>
                    <span class="schedule-bar"><span></span></span>
                </div>
            @endforeach
        </div>
        <div class="mt-8 grid gap-6 md:grid-cols-3">
            @foreach ([
                ['step' => '01', 'title' => 'Consultation', 'body' => 'We understand your requirements, lifestyle, preferences, budget and project objectives.'],
                ['step' => '02', 'title' => 'Design & Scope', 'body' => 'Layouts, specifications, estimated costs and the execution plan are established before construction.'],
                ['step' => '03', 'title' => 'Build & Handover', 'body' => 'Supervised construction, quality control, finishing and final inspection — then keys in your hand.'],
            ] as $step)
                <article class="step-card reveal text-left">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-accent-ink">Step {{ $step['step'] }}</p>
                    <h3 class="mt-4 font-display text-[28px] text-ink">{{ $step['title'] }}</h3>
                    <p class="mt-3 text-sm leading-relaxed text-muted">{{ $step['body'] }}</p>
                </article>
            @endforeach
        </div>
        <div class="mt-10 text-center">
            <a href="{{ route('process') }}" class="btn-text">Full 8-stage process <span aria-hidden="true">→</span></a>
        </div>
    </div>
</section>

@if (! empty($insights) && $insights->isNotEmpty())
<section class="section-y bg-paper">
    <div class="container-naas">
        <div class="reveal flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="eyebrow">Insights</p>
                <h2 class="mt-2 heading-lg">Planning with clarity</h2>
            </div>
            <a href="{{ route('insights.index') }}" class="btn-text shrink-0">All insights <span aria-hidden="true">→</span></a>
        </div>
        <div class="mt-10 grid gap-6 md:grid-cols-3">
            @foreach ($insights as $insight)
                <article class="flex flex-col border border-ink/10 bg-white p-6">
                    @if ($insight->category)
                        <p class="text-xs font-semibold uppercase tracking-wider text-accent-ink">{{ $insight->category }}</p>
                    @endif
                    <h3 class="mt-3 font-display text-xl font-bold leading-snug">
                        <a href="{{ route('insights.show', $insight) }}" class="hover:text-accent-ink">{{ $insight->title }}</a>
                    </h3>
                    <p class="mt-3 flex-1 text-sm leading-relaxed text-ink/70">{{ $insight->excerpt }}</p>
                    <a href="{{ route('insights.show', $insight) }}" class="link-accent mt-5 text-sm">Read</a>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endif

@include('partials.cms-faqs')

{{-- 11. CTA BAND --}}
<section class="doma-cta">
    <div class="doma-cta-bg" style="background-image: url('{{ asset('images/doma/cta_bg.jpg') }}')"></div>
    <div class="doma-cta-overlay"></div>
    <div class="container-narrow relative z-10 py-20 text-center lg:py-24">
        <div class="reveal cta-crane-wrap">
            <svg class="cta-crane" viewBox="0 0 120 150" aria-hidden="true">
                <line x1="60" y1="0" x2="60" y2="96" class="cta-crane-cable"/>
                <g class="cta-crane-hook">
                    <path d="M60 96 v10 a7 7 0 1 0 7 7"/>
                    <path d="M60 96 L34 128 M60 96 L86 128"/>
                    <rect x="28" y="128" width="64" height="14" rx="1"/>
                </g>
            </svg>
            <h2 class="font-display text-[clamp(1.85rem,3vw,2.5rem)] font-normal leading-[1.2] text-white">Plan your next home or commercial build with NAAS</h2>
            <p class="mx-auto mt-4 max-w-lg text-sm text-white/75">Call or WhatsApp {{ config('naas.phone_display') }} · {{ config('naas.public_email') }}</p>
            <div class="mt-10 flex flex-wrap justify-center gap-3">
                <a href="{{ route('tour') }}" class="btn-primary" data-ga-event="cta_tour" data-ga-label="home_cta">Schedule a tour</a>
                <a href="{{ route('tools.cost') }}" class="btn-secondary">Cost calculator</a>
                <a href="{{ route('resources') }}" class="btn-secondary">Resources hub</a>
            </div>
        </div>
    </div>
</section>

@endsection
