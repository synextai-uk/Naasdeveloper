@extends('layouts.app')

@section('title', 'NAAS Developers | Luxury Construction in Islamabad')
@section('meta_description', 'Islamabad residential & commercial construction — architecture, turnkey build, premium finishing. Luxury. Precision. Permanence.')

@section('content')
{{-- 1. Hero — one composition: brand, headline, support, CTAs, full-bleed atmosphere --}}
<section class="hero-stage min-h-[100svh]">
    <div class="absolute inset-0 -z-10 hero-atmosphere"></div>
    <div class="absolute inset-0 -z-10 hero-grid" aria-hidden="true"></div>
    <div class="absolute inset-0 -z-10 hero-plane" aria-hidden="true"></div>
    <div class="container-naas flex min-h-[100svh] flex-col justify-end pb-16 pt-28 sm:pb-24 sm:pt-32">
        <div class="max-w-3xl">
            <p class="fade-up font-display text-sm font-semibold uppercase tracking-[0.28em] text-accent">NAAS Developers</p>
            <div class="rule-accent line-grow mt-6"></div>
            <h1 class="fade-up-slow mt-7 heading-xl text-paper">{{ config('naas.home_headline') }}</h1>
            <p class="fade-up-slow mt-6 max-w-lg text-base leading-relaxed text-mist/85 sm:text-lg">{{ config('naas.home_support') }}</p>
            <div class="fade-up-slow mt-10 flex flex-wrap gap-3">
                <a href="{{ route('contact.show') }}" class="btn-primary" data-ga-event="cta_contact" data-ga-label="home_hero">Discuss your project</a>
                <a href="{{ route('projects.index') }}" class="btn-secondary" data-ga-event="cta_projects" data-ga-label="home_hero">View projects</a>
                <a href="{{ \App\Support\Naas::whatsappUrl('Hi NAAS Developers, I’d like to discuss a project in Islamabad.') }}" class="btn-secondary" target="_blank" rel="noopener noreferrer" data-ga-event="whatsapp_click" data-ga-label="home_hero">WhatsApp</a>
            </div>
        </div>
        <p class="mt-16 hidden text-[0.65rem] uppercase tracking-[0.28em] text-mist/40 sm:block">{{ config('naas.tagline') }}</p>
    </div>
</section>

{{-- 2. Dual path — interaction panels, not generic cards --}}
<section class="border-b border-ink/10 bg-stone">
    <div class="container-wide grid md:grid-cols-2">
        <a href="{{ route('contact.show', ['type' => 'villa']) }}" class="path-panel reveal border-b md:border-b-0 md:border-r border-ink/10">
            <p class="eyebrow">Path one</p>
            <h2 class="mt-4 heading-md">Ready-made designer villas</h2>
            <p class="mt-4 max-w-md text-sm leading-relaxed text-ink/65">Evaluate a completed home with modern layouts and premium finishes — when inventory is available.</p>
            <span class="link-accent mt-8">Enquire about villas</span>
        </a>
        <a href="{{ route('contact.show', ['type' => 'custom']) }}" class="path-panel reveal reveal-delay-1">
            <p class="eyebrow">Path two</p>
            <h2 class="mt-4 heading-md">Custom / turnkey build</h2>
            <p class="mt-4 max-w-md text-sm leading-relaxed text-ink/65">From plot to keys — architecture, construction and finishing under one coordinated team.</p>
            <span class="link-accent mt-8">Start a custom project</span>
        </a>
    </div>
</section>

{{-- 3. Selected works — editorial media tiles --}}
<section id="selected-works" class="section-y surface-stone">
    <div class="container-naas">
        <div class="reveal flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <p class="eyebrow">Selected works</p>
                <h2 class="mt-3 heading-lg">Featured projects</h2>
            </div>
            <p class="max-w-sm text-sm leading-relaxed text-ink/60">Residential and commercial proof from Islamabad — each build shaped around permanence.</p>
        </div>

        <div class="mt-12 grid gap-4 md:grid-cols-12 md:gap-5">
            @foreach ($featured as $i => $project)
                <a
                    href="{{ route('projects.show', $project) }}"
                    class="project-tile media-frame reveal {{ $i === 0 ? 'md:col-span-7 min-h-[360px] sm:min-h-[420px]' : ($i === 1 ? 'md:col-span-5 min-h-[320px] reveal-delay-1' : 'md:col-span-12 min-h-[280px] sm:min-h-[340px] reveal-delay-2') }}"
                    data-ga-event="select_project"
                    data-ga-label="{{ $project->slug }}"
                >
                    @if ($project->coverUrl())
                        <img src="{{ $project->coverUrl() }}" alt="{{ $project->title }}" class="absolute inset-0 h-full w-full object-cover" loading="lazy">
                    @else
                        <div class="absolute inset-0" style="background: linear-gradient(145deg, #0c1f2e 0%, #134650 48%, #061018 100%);"></div>
                        <img src="{{ asset('images/project-placeholder.svg') }}" alt="" class="absolute inset-0 h-full w-full object-cover opacity-35" loading="lazy">
                    @endif
                    <div class="project-tile-meta">
                        <p class="text-[0.65rem] font-semibold uppercase tracking-[0.18em] text-accent">{{ $project->typeLabel() }}</p>
                        <h3 class="mt-2 font-display text-2xl font-bold tracking-tight sm:text-3xl">{{ $project->title }}</h3>
                        <p class="mt-2 text-sm text-mist/75">{{ $project->metaLine() }}</p>
                    </div>
                </a>
            @endforeach
        </div>

        <div class="reveal mt-10">
            <a href="{{ route('projects.index') }}" class="btn-ghost">See all projects</a>
        </div>
    </div>
</section>

{{-- 4. Services — editorial rows --}}
<section class="section-y border-y border-ink/10 bg-white">
    <div class="container-naas">
        <div class="reveal max-w-2xl">
            <p class="eyebrow">Under one roof</p>
            <h2 class="mt-3 heading-lg">Complete construction solutions</h2>
            <p class="mt-5 prose-naas">{{ config('naas.services_intro') }}</p>
        </div>
        <div class="mt-4">
            @foreach ($services as $slug => $service)
                <a href="{{ route('services.show', $slug) }}" class="service-row reveal">
                    <div>
                        <h3 class="font-display text-xl font-bold tracking-tight sm:text-2xl">{{ $service['title'] }}</h3>
                        <p class="mt-2 max-w-xl text-sm leading-relaxed text-ink/65">{{ $service['excerpt'] }}</p>
                    </div>
                    <span class="link-accent shrink-0 text-sm">Learn more</span>
                </a>
            @endforeach
        </div>
        <div class="reveal mt-10">
            <a href="{{ route('services.index') }}" class="btn-ghost">All services</a>
        </div>
    </div>
</section>

{{-- 5. Commitment + portal --}}
<section class="section-y relative overflow-hidden bg-ink text-paper">
    <div class="absolute inset-0 hero-atmosphere opacity-80" aria-hidden="true"></div>
    <div class="container-naas relative grid gap-14 lg:grid-cols-[1.1fr_0.9fr] lg:gap-20">
        <div class="reveal">
            <p class="text-[0.7rem] font-semibold uppercase tracking-[0.22em] text-accent">Our commitment</p>
            <h2 class="mt-4 heading-lg text-paper">Clarity at every stage</h2>
            <ul class="mt-10 space-y-5">
                @foreach ($commitments as $item)
                    <li class="flex gap-4 text-mist/90">
                        <span class="mt-2 h-px w-8 shrink-0 bg-accent"></span>
                        <span class="text-base leading-relaxed">{{ $item }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
        <div class="reveal reveal-delay-1 border border-white/10 bg-white/[0.03] p-8 backdrop-blur-sm sm:p-10">
            <h3 class="font-display text-2xl font-bold tracking-tight">Client Portal</h3>
            <p class="mt-5 text-sm leading-relaxed text-mist/80">An exclusive online Client Portal keeps every milestone visible — so the home you imagined is the home you receive.</p>
            <div class="mt-10 flex flex-wrap gap-3">
                <a href="{{ config('naas.portal_url') }}" class="btn-primary" target="_blank" rel="noopener noreferrer" data-ga-event="portal_login_click" data-ga-label="home">Login to Remoff</a>
                <a href="{{ route('portal') }}" class="btn-secondary">Learn more</a>
            </div>
        </div>
    </div>
</section>

{{-- 6. Process rail --}}
<section class="section-y bg-stone">
    <div class="container-naas">
        <div class="reveal flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="eyebrow">From vision to home</p>
                <h2 class="mt-3 heading-lg">Our process</h2>
            </div>
            <a href="{{ route('process') }}" class="link-accent">Full 8-step process</a>
        </div>
        <ol class="process-rail reveal mt-12">
            @foreach ($steps as $step)
                <li>
                    <p class="font-display text-sm font-bold text-accent-deep">{{ $step['num'] }}</p>
                    <h3 class="mt-3 font-display text-lg font-bold">{{ $step['title'] }}</h3>
                    <p class="mt-3 text-sm leading-relaxed text-ink/60">{{ $step['body'] }}</p>
                </li>
            @endforeach
        </ol>
    </div>
</section>

{{-- 7. CEO quote --}}
<section class="section-y border-y border-ink/10 bg-white">
    <div class="container-naas max-w-3xl reveal">
        <p class="quote-mark" aria-hidden="true">“</p>
        <blockquote class="mt-2 font-display text-[clamp(1.5rem,3.5vw,2.35rem)] font-semibold leading-[1.25] tracking-[-0.02em] text-ink">
            {{ config('naas.ceo.message') }}
        </blockquote>
        <div class="rule-accent mt-8"></div>
        <p class="mt-6 text-sm font-semibold text-ink">{{ config('naas.ceo.name') }}</p>
        <p class="text-sm text-ink/55">{{ config('naas.ceo.title') }}</p>
        <a href="{{ route('about') }}" class="link-accent mt-8">About NAAS</a>
    </div>
</section>

{{-- 8. Insights --}}
<section class="section-y bg-stone">
    <div class="container-naas">
        <div class="reveal flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="eyebrow">Insights</p>
                <h2 class="mt-3 heading-lg">Planning with clarity</h2>
            </div>
            <a href="{{ route('insights.index') }}" class="link-accent">All insights</a>
        </div>
        <div class="mt-4">
            @forelse ($insights as $i => $post)
                <article class="insight-row reveal @if($i === 1) reveal-delay-1 @elseif($i === 2) reveal-delay-2 @endif">
                    <div class="grid gap-4 md:grid-cols-[7rem_1fr_auto] md:items-baseline md:gap-8">
                        <p class="text-[0.65rem] font-semibold uppercase tracking-[0.16em] text-accent-deep">{{ $post->category ?: 'Insight' }}</p>
                        <div>
                            <h3 class="font-display text-xl font-bold leading-snug tracking-tight sm:text-2xl">
                                <a href="{{ route('insights.show', $post) }}" class="transition hover:text-accent-deep">{{ $post->title }}</a>
                            </h3>
                            <p class="mt-3 max-w-2xl text-sm leading-relaxed text-ink/65">{{ $post->excerpt }}</p>
                        </div>
                        <a href="{{ route('insights.show', $post) }}" class="link-accent text-sm md:justify-self-end">Read</a>
                    </div>
                </article>
            @empty
                <p class="prose-naas mt-8">Insights are coming soon. Talk through your brief with our team in the meantime.</p>
            @endforelse
        </div>
    </div>
</section>

{{-- 9. Contact band --}}
<section class="section-y relative overflow-hidden bg-ink text-paper">
    <div class="absolute inset-0 hero-atmosphere opacity-70" aria-hidden="true"></div>
    <div class="container-naas relative grid gap-10 lg:grid-cols-[1.2fr_1fr] lg:items-end">
        <div class="reveal">
            <p class="eyebrow !text-accent">Next step</p>
            <h2 class="mt-4 heading-lg text-paper">Plan your next build</h2>
            <p class="mt-5 max-w-xl text-base leading-relaxed text-mist/80">Share your plot, location and required services — we’ll respond with a focused next step.</p>
            <p class="mt-8 text-sm text-mist/55">{{ config('naas.address') }}</p>
            <p class="mt-2 text-sm"><a class="text-accent transition hover:text-paper" href="tel:+{{ config('naas.whatsapp_e164') }}">{{ config('naas.phone_display') }}</a></p>
        </div>
        <div class="reveal reveal-delay-1 flex flex-wrap gap-3 lg:justify-end">
            <a href="{{ route('contact.show') }}" class="btn-primary" data-ga-event="cta_contact" data-ga-label="home_footer">Contact form</a>
            <a href="{{ \App\Support\Naas::whatsappUrl('Hi NAAS Developers, I’d like to discuss a project in Islamabad.') }}" class="btn-secondary" target="_blank" rel="noopener noreferrer" data-ga-event="whatsapp_click" data-ga-label="home_footer">WhatsApp</a>
        </div>
    </div>
</section>
@endsection
