@extends('layouts.app')

@section('title', 'NAAS Developers | Luxury Construction in Islamabad')
@section('meta_description', 'Exclusive residences and turnkey construction in Islamabad — architecture, premium finishing, and lasting craftsmanship by NAAS Developers.')

@section('content')
{{-- 1. HERO — Doma Home-02 --}}
<section class="doma-hero">
    <div class="doma-hero-bg" style="background-image: url('{{ asset('images/doma/background_01.jpg') }}')"></div>
    <img class="doma-hero-logo-mark fade-up" src="{{ asset('images/logo-naas.jpg') }}" alt="" aria-hidden="true">
    <img class="doma-hero-logo-mark-mobile fade-up" src="{{ asset('images/logo-naas.jpg') }}" alt="" aria-hidden="true">
    <img class="doma-hero-building fade-up" src="{{ asset('images/doma/hero_building.png') }}" alt="NAAS residence">
    <img class="doma-hero-building-mobile" src="{{ asset('images/doma/hero_responsive.png') }}" alt="NAAS residence">

    <div class="doma-hero-copy">
        <div class="doma-hero-copy-top fade-up">
            <h1 class="doma-hero-title">Exclusive Residences<br>Framed By Nature</h1>
            <p class="doma-hero-location">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-4 w-4 shrink-0" aria-hidden="true"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5A2.5 2.5 0 1 1 12 6a2.5 2.5 0 0 1 0 5.5z"/></svg>
                {{ config('naas.address_lines')[2] ?? 'Top City-1' }}, Islamabad, Pakistan
            </p>
        </div>
        <div class="doma-hero-copy-bottom fade-up">
            <p class="doma-hero-lead">Premium class apartments in a premium location with unmatched amenities.</p>
        </div>
    </div>
</section>

{{-- 2. INTRO + STATS — headline right, 4 counters in a row --}}
<section class="bg-ink text-white">
    <div class="container-naas py-16 lg:py-20">
        <div class="reveal grid gap-10 lg:grid-cols-2 lg:items-start">
            <div class="hidden lg:block" aria-hidden="true"></div>
            <div>
                <h2 class="doma-thought-title">Thoughtfully designed apartments combining modern architecture, green spaces, and contemporary comfort.</h2>
            </div>
        </div>
        <div class="reveal mt-14 grid grid-cols-2 gap-x-8 gap-y-12 lg:grid-cols-4 lg:gap-x-10">
            <div class="stat-block">
                <div class="stat-top">
                    <span class="stat-prefix">from</span>
                    <span class="stat-value"><span data-counter="1240" data-counter-format="comma">0</span></span>
                    <span class="stat-suffix">sq ft</span>
                </div>
                <p class="stat-label">Property Size</p>
            </div>
            <div class="stat-block">
                <div class="stat-top">
                    <span class="stat-prefix">from</span>
                    <span class="stat-value"><span data-counter="10.2" data-counter-format="decimal">0</span></span>
                    <span class="stat-suffix">sq ft</span>
                </div>
                <p class="stat-label">Ceiling Height</p>
            </div>
            <div class="stat-block">
                <div class="stat-top">
                    <span class="stat-prefix">from</span>
                    <span class="stat-value"><span data-counter="260" data-counter-format="comma">0</span></span>
                    <span class="stat-suffix">sq ft</span>
                </div>
                <p class="stat-label">Area of Terraces</p>
            </div>
            <div class="stat-block">
                <div class="stat-top">
                    <span class="stat-prefix">from</span>
                    <span class="stat-value"><span data-counter="480" data-counter-format="comma">0</span></span>
                    <span class="stat-suffix">sq ft</span>
                </div>
                <p class="stat-label">Area of Private Gardens</p>
            </div>
        </div>
    </div>
</section>

{{-- 3. PLACES — image LEFT, content RIGHT (matches reference) --}}
<section class="bg-ink text-white">
    <div class="grid lg:grid-cols-2">
        <div class="relative min-h-[420px] lg:min-h-[760px]">
            <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('{{ asset('images/doma/places_left.jpg') }}')"></div>
        </div>
        <div class="flex flex-col justify-center px-5 py-14 sm:px-10 lg:px-14 lg:py-16">
            <div class="reveal max-w-lg">
                <p class="eyebrow eyebrow-line">Residential Apartments</p>
                <h2 class="mt-5 font-display text-[clamp(1.85rem,3vw,2.5rem)] font-normal leading-[1.2] text-white">Creating exceptional places to call home</h2>
                <p class="mt-5 text-[15px] leading-relaxed text-white/70">A refined combination of structure, surface, and finish creates a building designed for longevity, comfort, and visual consistency.</p>
                <a href="{{ route('about') }}" class="btn-text mt-8" aria-label="Learn more">
                    <span class="sr-only">Learn more</span>
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 40 12" fill="none" class="h-3 w-10 text-accent" aria-hidden="true"><path d="M0 6h38M32 1l7 5-7 5" stroke="currentColor" stroke-width="1.5"/></svg>
                </a>

                <div class="agent-card mt-12">
                    <img src="{{ asset('images/doma/agent.jpg') }}" alt="{{ config('naas.ceo.name') }}" class="agent-photo" width="90" height="127" loading="lazy">
                    <div>
                        <p class="font-display text-[22px] text-ink">{{ config('naas.ceo.name') }}</p>
                        <p class="mt-1 text-[11px] font-semibold uppercase tracking-[0.18em] text-accent">Sales Agent</p>
                        <p class="mt-3 text-sm text-ink/70">
                            <a class="hover:text-accent" href="tel:+{{ config('naas.whatsapp_e164') }}">{{ config('naas.phone_display') }}</a>
                        </p>
                        <p class="mt-1 text-sm text-ink/70">
                            <a class="hover:text-accent" href="mailto:{{ config('naas.lead_notification_email') }}">{{ config('naas.lead_notification_email') }}</a>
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
                <a href="{{ route('contact.show') }}" class="btn-primary">Schedule A Tour</a>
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
                    <p class="mt-3 text-sm leading-relaxed text-ink/65">{{ $item['body'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- 6. SLIDING PROPERTY TYPE CARDS --}}
<section class="sliding-cards" data-sliding-cards>
    @foreach ([
        ['label' => 'Duplexes', 'img' => 'banner_1.jpg', 'area' => '1100 - 1600 sf', 'price' => '$480.000', 'cta' => route('contact.show', ['type' => 'villa'])],
        ['label' => 'Apartments', 'img' => 'banner_2.jpg', 'area' => '1100 - 1600 sf', 'price' => '$480.000', 'cta' => route('contact.show', ['type' => 'custom']), 'active' => true],
        ['label' => 'Penthouses', 'img' => 'banner_3.jpg', 'area' => '1100 - 1600 sf', 'price' => '$480.000', 'cta' => route('contact.show', ['type' => 'commercial'])],
    ] as $i => $type)
        <article class="sliding-card {{ ! empty($type['active']) ? 'is-active' : '' }}" data-sliding-card style="background-image: url('{{ asset('images/doma/'.$type['img']) }}')">
            <button type="button" class="sliding-card-title" data-sliding-trigger>{{ $type['label'] }}</button>
            <div class="sliding-card-body">
                <div class="sliding-card-meta">
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-white/70">Area of apartments</p>
                        <p class="mt-2 font-ui text-xl font-medium text-white sm:text-2xl">{{ $type['area'] }}</p>
                    </div>
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-white/70">Starting from</p>
                        <p class="mt-2 font-ui text-xl font-medium text-white sm:text-2xl">{{ $type['price'] }}</p>
                    </div>
                </div>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('projects.index') }}" class="btn-secondary">Download</a>
                    <a href="{{ $type['cta'] }}" class="btn-primary">Availability</a>
                </div>
            </div>
        </article>
    @endforeach
</section>

{{-- 7. FEATURED RESIDENCES --}}
<section class="section-y bg-ink text-white">
    <div class="container-naas">
        <div class="reveal">
            <h2 class="font-display text-[clamp(1.5rem,2.5vw,2.5rem)] font-normal leading-snug text-white max-w-xl">Explore our latest vision of modern residential living</h2>
        </div>
        <div class="mt-12 grid gap-8 md:grid-cols-3">
            @php
                $fallbackProjects = [
                    ['title' => 'The Vista', 'beds' => '1', 'baths' => '1', 'sqft' => '1,920', 'img' => 'floor_1.jpg', 'tag' => '1 Bedroom'],
                    ['title' => 'The Horizon', 'beds' => '2', 'baths' => '2', 'sqft' => '1,920', 'img' => 'floor_2.jpg', 'tag' => '2 Bedroom'],
                    ['title' => 'The Panorama', 'beds' => '3', 'baths' => '2.5', 'sqft' => '1,920', 'img' => 'floor_3.jpg', 'tag' => '3 Bedroom'],
                ];
            @endphp
            @foreach ($fallbackProjects as $i => $card)
                @php $project = $featured[$i] ?? null; @endphp
                <article class="featured-card reveal">
                    <a href="{{ $project ? route('projects.show', $project) : route('projects.index') }}" class="group block" data-ga-event="select_project" data-ga-label="{{ $project->slug ?? $card['title'] }}">
                        <div class="relative aspect-square overflow-hidden bg-ink-soft">
                            <img
                                src="{{ $project && $project->coverUrl() ? $project->coverUrl() : asset('images/doma/'.$card['img']) }}"
                                alt="{{ $project->title ?? $card['title'] }}"
                                class="h-full w-full object-cover transition duration-700 group-hover:scale-105"
                                loading="lazy"
                            >
                        </div>
                        <p class="mt-5 text-[11px] font-semibold uppercase tracking-[0.18em] text-accent">{{ $card['tag'] }}</p>
                        <h3 class="mt-2 font-display text-[28px] text-white">{{ $project->title ?? $card['title'] }}</h3>
                        <p class="mt-2 text-sm text-white/70">Starting from $425,000</p>
                        <p class="mt-4 flex flex-wrap gap-4 text-sm text-white/60">
                            <span>{{ $card['sqft'] }} sqft</span>
                            <span>{{ $card['beds'] }} bds</span>
                            <span>{{ $card['baths'] }} ba</span>
                        </p>
                        <span class="btn-text mt-5 !normal-case tracking-normal">Check Availability <span aria-hidden="true">→</span></span>
                    </a>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- 8. AMENITIES — full-bleed stacked moving cards --}}
<section class="bg-ink">
    @foreach ([
        ['title' => 'Social Spaces', 'sub' => 'Residents Lounge', 'img' => 'amenity_1.jpg'],
        ['title' => 'Skyline Leisure', 'sub' => 'Rooftop Infinity Pool', 'img' => 'amenity_2.jpg'],
        ['title' => 'Active Living', 'sub' => 'Fitness Club', 'img' => 'amenity_3.jpg'],
        ['title' => 'Open Green Spaces', 'sub' => 'Landscaped Central Gardens', 'img' => 'amenity_4.jpg'],
    ] as $amenity)
        <article class="moving-card" style="background-image: url('{{ asset('images/doma/'.$amenity['img']) }}')">
            <div class="moving-card-label">
                <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-accent">{{ $amenity['title'] }}</p>
                <h3 class="mt-2 font-display text-[clamp(1.75rem,3vw,2.25rem)] text-white">{{ $amenity['sub'] }}</h3>
            </div>
        </article>
    @endforeach
</section>

{{-- 9. LOCATION / MAP --}}
<section class="doma-map">
    <div class="doma-map-bg" style="background-image: url('{{ asset('images/doma/map_bg.jpg') }}')"></div>
    <div class="container-naas relative z-10 py-16 lg:py-20">
        <div class="reveal grid gap-6 sm:grid-cols-3">
            <div class="map-stat">
                <p class="stat-value !text-4xl"><span data-counter="10">0</span></p>
                <p class="mt-2 text-sm text-white/80">minute walk</p>
                <p class="mt-3 text-[11px] font-semibold uppercase tracking-[0.16em] text-accent">Central Community Park</p>
            </div>
            <div class="map-stat">
                <p class="stat-value !text-4xl"><span data-counter="5">0</span></p>
                <p class="mt-2 text-sm text-white/80">minute walk</p>
                <p class="mt-3 text-[11px] font-semibold uppercase tracking-[0.16em] text-accent">Children's Playground</p>
            </div>
            <div class="map-stat">
                <p class="stat-value !text-4xl"><span data-counter="15">0</span></p>
                <p class="mt-2 text-sm text-white/80">minute drive</p>
                <p class="mt-3 text-[11px] font-semibold uppercase tracking-[0.16em] text-accent">Islamabad Hub</p>
            </div>
        </div>
    </div>
</section>

{{-- 10. PROCESS STEPS --}}
<section class="section-y bg-cream">
    <div class="container-naas">
        <div class="reveal mx-auto max-w-2xl text-center lg:max-w-[670px]">
            <h2 class="font-display text-[clamp(1.85rem,3vw,2.5rem)] font-normal leading-[1.2] text-ink">Expert guidance and support from first inquiry to your new home</h2>
        </div>
        <div class="mt-14 grid gap-6 md:grid-cols-3">
            @foreach ([
                ['step' => '01', 'title' => 'Discover', 'body' => 'Explore available residences, compare floor plans, and find the home that matches your lifestyle and aspirations.'],
                ['step' => '02', 'title' => 'Reserve', 'body' => 'Secure your preferred residence with transparent milestones and dedicated guidance through every decision.'],
                ['step' => '03', 'title' => 'Move In', 'body' => 'Finishing, inspection, and keys — delivered to the standard we promised, with clarity at every stage.'],
            ] as $step)
                <article class="step-card reveal text-left">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-accent">Step {{ $step['step'] }}</p>
                    <h3 class="mt-4 font-display text-[28px] text-ink">{{ $step['title'] }}</h3>
                    <p class="mt-3 text-sm leading-relaxed text-muted">{{ $step['body'] }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- 11. CTA BAND --}}
<section class="doma-cta">
    <div class="doma-cta-bg" style="background-image: url('{{ asset('images/doma/cta_bg.jpg') }}')"></div>
    <div class="doma-cta-overlay"></div>
    <div class="container-narrow relative z-10 py-20 text-center lg:py-24">
        <div class="reveal">
            <h2 class="font-display text-[clamp(1.85rem,3vw,2.5rem)] font-normal leading-[1.2] text-white">Find the perfect apartment for your lifestyle</h2>
            <div class="mt-10 flex flex-wrap justify-center gap-3">
                <a href="{{ route('contact.show') }}" class="btn-primary" data-ga-event="cta_contact" data-ga-label="home_cta">Schedule A Tour</a>
                <a href="{{ \App\Support\Naas::whatsappUrl('Hi NAAS, I’d like to request a callback.') }}" class="btn-secondary" target="_blank" rel="noopener noreferrer">Request A Callback</a>
            </div>
        </div>
    </div>
</section>

{{-- 12. IMAGE STRIP — large stacked images --}}
<section class="bg-cream">
    <div class="image-stack">
        @foreach (['grid_1.jpg','grid_2.jpg','grid_3.jpg','grid_4.jpg','grid_5.jpg'] as $img)
            <div class="image-stack-item">
                <img src="{{ asset('images/doma/'.$img) }}" alt="" loading="lazy">
            </div>
        @endforeach
    </div>
</section>
@endsection
