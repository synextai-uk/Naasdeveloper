@extends('layouts.app')

@section('title', 'NAAS Developers | Luxury Construction in Islamabad')
@section('meta_description', 'Exclusive residences and turnkey construction in Islamabad — architecture, premium finishing, and lasting craftsmanship by NAAS Developers.')

@section('content')
{{-- 1. HERO — Doma Home-02 style --}}
<section class="doma-hero">
    <div class="doma-hero-bg" style="background-image: url('{{ asset('images/doma/hero-building.jpg') }}')"></div>
    <div class="doma-hero-overlay"></div>
    <p class="doma-hero-mark fade-up" aria-hidden="true">naas</p>

    <div class="container-naas relative z-10 w-full pb-16 pt-36 sm:pb-20 sm:pt-44">
        <div class="fade-up ml-auto max-w-xl text-right">
            <h1 class="heading-xl text-white">Exclusive Residences Framed By Craft</h1>
            <p class="mt-5 inline-flex items-center justify-end gap-2 text-sm text-white/90">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-4 w-4 text-accent" aria-hidden="true"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5A2.5 2.5 0 1 1 12 6a2.5 2.5 0 0 1 0 5.5z"/></svg>
                {{ config('naas.address_lines')[2] ?? 'Top City-1' }}, Islamabad, Pakistan
            </p>
        </div>
    </div>
</section>

{{-- 2. INTRO + STATS --}}
<section class="bg-ink text-white">
    <div class="container-naas section-y">
        <div class="reveal grid gap-10 lg:grid-cols-[1.1fr_0.9fr] lg:items-end">
            <div>
                <p class="eyebrow eyebrow-line text-accent">Premium Construction</p>
                <h2 class="mt-5 heading-md text-white">Premium class homes in a premium location with unmatched finishing.</h2>
                <p class="mt-4 text-[15px] leading-relaxed text-white/70">Thoughtfully designed residences combining modern architecture, refined materials, and contemporary comfort.</p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('contact.show') }}" class="btn-primary" data-ga-event="cta_contact" data-ga-label="home_intro">Schedule A Tour</a>
                    <a href="{{ route('projects.index') }}" class="btn-secondary" data-ga-event="cta_projects" data-ga-label="home_intro">View Projects</a>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-8">
                <div class="stat-block">
                    <p class="text-sm text-white/60">from</p>
                    <p class="stat-value"><span data-counter="12">0</span></p>
                    <p class="stat-label">Selected Works</p>
                </div>
                <div class="stat-block">
                    <p class="text-sm text-white/60">from</p>
                    <p class="stat-value"><span data-counter="8">0</span></p>
                    <p class="stat-label">Process Stages</p>
                </div>
                <div class="stat-block">
                    <p class="text-sm text-white/60">up to</p>
                    <p class="stat-value"><span data-counter="4">0</span></p>
                    <p class="stat-label">Kanal Estates</p>
                </div>
                <div class="stat-block">
                    <p class="text-sm text-white/60">across</p>
                    <p class="stat-value"><span data-counter="6">0</span></p>
                    <p class="stat-label">Islamabad Societies</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 3. PLACES TO CALL HOME + AGENT --}}
<section class="bg-ink text-white">
    <div class="container-naas pb-16 lg:pb-24">
        <div class="reveal grid gap-12 lg:grid-cols-[1fr_1.05fr] lg:items-center">
            <div>
                <p class="eyebrow eyebrow-line">Residential &amp; Commercial</p>
                <h2 class="mt-5 heading-lg text-white">Creating exceptional places to call home</h2>
                <p class="mt-5 text-[15px] leading-relaxed text-white/70">A refined combination of structure, surface, and finish creates buildings designed for longevity, comfort, and visual consistency.</p>
                <a href="{{ route('about') }}" class="btn-text mt-8">Learn more <span aria-hidden="true">→</span></a>

                <div class="agent-card mt-12 !bg-white/5">
                    <img src="{{ asset('images/doma/agent.jpg') }}" alt="{{ config('naas.ceo.name') }}" class="h-24 w-24 object-cover" loading="lazy">
                    <div>
                        <p class="font-display text-xl text-white">{{ config('naas.ceo.name') }}</p>
                        <p class="mt-1 text-[11px] font-semibold uppercase tracking-[0.18em] text-accent">{{ config('naas.ceo.title') }}</p>
                        <p class="mt-3 text-sm text-white/70">
                            <a class="hover:text-accent" href="tel:+{{ config('naas.whatsapp_e164') }}">{{ config('naas.phone_display') }}</a>
                            · <a class="hover:text-accent" href="mailto:{{ config('naas.lead_notification_email') }}">{{ config('naas.lead_notification_email') }}</a>
                        </p>
                    </div>
                </div>
            </div>
            <div class="reveal relative min-h-[420px] overflow-hidden">
                <img src="{{ asset('images/doma/residence.jpg') }}" alt="NAAS residence" class="absolute inset-0 h-full w-full object-cover" loading="lazy">
            </div>
        </div>
    </div>
</section>

{{-- 4. ROOM TABS + IMAGE --}}
<section class="section-y bg-cream" data-room-tabs>
    <div class="container-naas">
        <div class="reveal flex flex-wrap gap-6 border-b border-ink/10 pb-1">
            @foreach (['Living Room', 'Bedroom', 'Bathroom', 'Kitchen', 'Exterior'] as $i => $room)
                <button type="button" class="room-tab {{ $i === 0 ? 'is-active' : '' }}" data-room-tab="{{ $i }}">{{ $room }}</button>
            @endforeach
        </div>
        <div class="reveal mt-10 grid gap-10 lg:grid-cols-2 lg:items-center">
            <div class="relative min-h-[360px] overflow-hidden bg-ink">
                @php
                    $roomImages = [
                        asset('images/doma/living.jpg'),
                        asset('images/doma/interior-dark.jpg'),
                        asset('images/doma/kitchen.jpg'),
                        asset('images/doma/kitchen.jpg'),
                        asset('images/doma/villa.jpg'),
                    ];
                @endphp
                @foreach ($roomImages as $i => $src)
                    <img src="{{ $src }}" alt="" class="absolute inset-0 h-full w-full object-cover transition duration-500 {{ $i === 0 ? 'opacity-100' : 'opacity-0' }}" data-room-panel="{{ $i }}" loading="lazy">
                @endforeach
            </div>
            <div>
                <p class="eyebrow eyebrow-line">Refined Details</p>
                <h3 class="mt-4 heading-md text-ink" data-room-title>Premium Glazing &amp; Light</h3>
                <p class="mt-4 prose-naas !text-ink/70" data-room-copy>High-performance finishes improve comfort and natural illumination across living spaces shaped by NAAS.</p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('services.show', 'interior-finishing') }}" class="btn-ink">Interior &amp; Finishing</a>
                    <a href="{{ route('contact.show') }}" class="btn-ghost">Discuss finishes</a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 5. MATERIAL INTEGRITY --}}
<section class="section-y bg-cream">
    <div class="container-naas">
        <div class="reveal max-w-2xl">
            <p class="eyebrow eyebrow-line">Craft &amp; Performance</p>
            <h2 class="mt-4 heading-lg text-ink">A building shaped by material integrity</h2>
            <p class="mt-5 prose-naas !text-ink/70">A refined combination of structure, surface, and finish creates a home designed for longevity, comfort, and visual consistency.</p>
        </div>

        <div class="reveal mt-12 grid gap-8 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ([
                ['title' => 'Acoustic Comfort', 'body' => 'Advanced sound insulation helps reduce outside noise and enhance everyday comfort and privacy.'],
                ['title' => 'Sustainable Materials', 'body' => 'Responsibly selected materials chosen for durability, efficiency, and lasting performance.'],
                ['title' => 'Smart Home Ready', 'body' => 'Ready for the integration of advanced security, comfort, and energy management systems.'],
                ['title' => 'Energy Efficient Build', 'body' => 'High-performance building systems designed to reduce energy consumption and operating costs.'],
            ] as $item)
                <div>
                    <h3 class="text-[12px] font-bold uppercase tracking-[0.16em] text-ink">{{ $item['title'] }}</h3>
                    <p class="mt-3 text-sm leading-relaxed text-ink/65">{{ $item['body'] }}</p>
                </div>
            @endforeach
        </div>

        <div class="reveal mt-14 grid grid-cols-2 gap-8 border-t border-ink/10 pt-10 md:grid-cols-3">
            <div class="stat-block stat-block-dark">
                <p class="stat-value text-ink"><span data-counter="40">0</span>%</p>
                <p class="stat-label">Noise Reduction Focus</p>
            </div>
            <div class="stat-block stat-block-dark">
                <p class="stat-value text-ink"><span data-counter="35">0</span>%</p>
                <p class="stat-label">Better Insulation Path</p>
            </div>
            <div class="stat-block stat-block-dark col-span-2 md:col-span-1">
                <p class="stat-value text-ink"><span data-counter="100">0</span>%</p>
                <p class="stat-label">Dedicated Supervision</p>
            </div>
        </div>
    </div>
</section>

{{-- 6. PROPERTY TYPE BANNERS --}}
@foreach ([
    ['label' => 'Designer Villas', 'img' => 'villa.jpg', 'area' => 'Ready-made & custom villas', 'price' => 'Enquire for availability', 'cta' => route('contact.show', ['type' => 'villa'])],
    ['label' => 'Custom Residences', 'img' => 'interior-dark.jpg', 'area' => '1–4 Kanal turnkey homes', 'price' => 'Planned around your lifestyle', 'cta' => route('contact.show', ['type' => 'custom'])],
    ['label' => 'Commercial Works', 'img' => 'living.jpg', 'area' => 'Towers, arcades & hubs', 'price' => 'Discuss a commercial brief', 'cta' => route('contact.show', ['type' => 'commercial'])],
] as $type)
<section class="type-banner">
    <img src="{{ asset('images/doma/'.$type['img']) }}" alt="{{ $type['label'] }}" loading="lazy">
    <div class="absolute inset-0 bg-ink/45"></div>
    <div class="type-banner-content reveal">
        <h2 class="font-ui text-[clamp(2rem,6vw,4rem)] font-bold uppercase tracking-[0.08em] text-white">{{ $type['label'] }}</h2>
        <p class="mt-4 text-sm text-white/85">{{ $type['area'] }}</p>
        <p class="mt-2 font-display text-2xl text-white">{{ $type['price'] }}</p>
        <a href="{{ $type['cta'] }}" class="btn-primary mt-8">Check Availability</a>
    </div>
</section>
@endforeach

{{-- 7. FEATURED RESIDENCES --}}
<section class="section-y bg-white">
    <div class="container-naas">
        <div class="reveal flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <h2 class="heading-md max-w-xl text-ink">Explore our latest vision of modern residential living</h2>
            <a href="{{ route('projects.index') }}" class="btn-text">All projects <span aria-hidden="true">→</span></a>
        </div>
        <div class="mt-12 grid gap-6 md:grid-cols-3">
            @foreach ($featured as $i => $project)
                <a href="{{ route('projects.show', $project) }}" class="group reveal block" data-ga-event="select_project" data-ga-label="{{ $project->slug }}">
                    <div class="relative aspect-[4/5] overflow-hidden bg-ink">
                        @if ($project->coverUrl())
                            <img src="{{ $project->coverUrl() }}" alt="{{ $project->title }}" class="h-full w-full object-cover transition duration-700 group-hover:scale-105" loading="lazy">
                        @else
                            <img src="{{ asset('images/doma/'.(['residence.jpg','villa.jpg','living.jpg'][$i % 3])) }}" alt="{{ $project->title }}" class="h-full w-full object-cover transition duration-700 group-hover:scale-105" loading="lazy">
                        @endif
                    </div>
                    <h3 class="mt-5 font-display text-2xl text-ink">{{ $project->title }}</h3>
                    <p class="mt-2 text-sm text-muted">{{ $project->metaLine() }}</p>
                    <p class="mt-3 text-[12px] font-semibold uppercase tracking-[0.14em] text-accent">View case study</p>
                </a>
            @endforeach
        </div>
    </div>
</section>

{{-- 8. AMENITIES / LIFESTYLE --}}
<section class="bg-white pb-4">
    <div class="container-naas grid gap-4 md:grid-cols-2">
        @foreach ([
            ['title' => 'Social Spaces', 'sub' => 'Residents Lounge', 'img' => 'amenity.jpg'],
            ['title' => 'Skyline Leisure', 'sub' => 'Rooftop Presence', 'img' => 'pool.jpg'],
            ['title' => 'Active Living', 'sub' => 'Wellness Focus', 'img' => 'garden.jpg'],
            ['title' => 'Open Green Spaces', 'sub' => 'Landscaped Gardens', 'img' => 'residence.jpg'],
        ] as $amenity)
            <article class="amenity-tile reveal">
                <img src="{{ asset('images/doma/'.$amenity['img']) }}" alt="{{ $amenity['title'] }}" loading="lazy">
                <div class="amenity-tile-label">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-accent">{{ $amenity['title'] }}</p>
                    <h3 class="mt-2 font-display text-3xl text-white">{{ $amenity['sub'] }}</h3>
                </div>
            </article>
        @endforeach
    </div>
</section>

{{-- 9. PROCESS STEPS --}}
<section class="section-y bg-cream">
    <div class="container-naas">
        <div class="reveal max-w-2xl">
            <p class="eyebrow eyebrow-line">From Vision to Home</p>
            <h2 class="mt-4 heading-lg text-ink">Expert guidance from first enquiry to handover</h2>
        </div>
        <div class="mt-12 grid gap-5 md:grid-cols-3">
            @foreach ([
                ['step' => '01', 'title' => 'Discover', 'body' => 'Explore available directions — villa inventory or custom turnkey — and find the path that matches your lifestyle.'],
                ['step' => '02', 'title' => 'Plan & Build', 'body' => 'Architecture, scope, and construction under dedicated supervision with transparent milestones in the Client Portal.'],
                ['step' => '03', 'title' => 'Handover', 'body' => 'Finishing, inspection, and keys — delivered to the standard we promised, with clarity at every stage.'],
            ] as $step)
                <article class="step-card reveal">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-accent">Step {{ $step['step'] }}</p>
                    <h3 class="mt-4 font-display text-2xl text-ink">{{ $step['title'] }}</h3>
                    <p class="mt-3 text-sm leading-relaxed text-muted">{{ $step['body'] }}</p>
                </article>
            @endforeach
        </div>
        <div class="reveal mt-10 flex flex-wrap gap-3">
            <a href="{{ route('contact.show') }}" class="btn-primary">Schedule a Tour</a>
            <a href="{{ \App\Support\Naas::whatsappUrl('Hi NAAS, I’d like to request a callback.') }}" class="btn-ghost" target="_blank" rel="noopener noreferrer">Request a Callback</a>
        </div>
    </div>
</section>
@endsection
