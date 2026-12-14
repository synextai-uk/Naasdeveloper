@extends('layouts.app')

@section('title', 'NAAS Developers | Luxury Construction in Islamabad')
@section('meta_description', 'Islamabad residential & commercial construction — architecture, turnkey build, premium finishing. Luxury. Precision. Permanence.')

@section('content')
{{-- 1. Hero --}}
<section class="hero-stage">
    <div class="absolute inset-0 -z-10 hero-atmosphere"></div>
    <div class="container-naas flex min-h-[88vh] flex-col justify-end pb-16 pt-24 sm:pb-20 sm:pt-28">
        <div class="fade-up max-w-3xl">
            <p class="font-display text-sm font-semibold uppercase tracking-[0.22em] text-accent">NAAS Developers</p>
            <h1 class="mt-5 heading-xl text-paper">{{ config('naas.home_headline') }}</h1>
            <p class="mt-5 max-w-xl text-base text-mist/90 sm:text-lg">{{ config('naas.home_support') }}</p>
            <p class="mt-3 text-sm text-mist/70">{{ config('naas.tagline') }}</p>
            <div class="mt-10 flex flex-wrap gap-3">
                <a href="{{ route('contact.show') }}" class="btn-primary" data-ga-event="cta_contact" data-ga-label="home_hero">Discuss your project</a>
                <a href="{{ route('projects.index') }}" class="btn-secondary" data-ga-event="cta_projects" data-ga-label="home_hero">View projects</a>
                <a href="{{ \App\Support\Naas::whatsappUrl('Hi NAAS Developers, I’d like to discuss a project in Islamabad.') }}" class="btn-secondary" target="_blank" rel="noopener noreferrer" data-ga-event="whatsapp_click" data-ga-label="home_hero">WhatsApp</a>
            </div>
        </div>
    </div>
</section>

{{-- 2. Dual path --}}
<section class="section-y border-b border-ink/10 bg-white">
    <div class="container-naas grid gap-6 md:grid-cols-2">
        <div class="card-tile">
            <p class="eyebrow">Path one</p>
            <h2 class="mt-3 heading-md">Ready-made designer villas</h2>
            <p class="mt-3 prose-naas">Evaluate a completed home with modern layouts and premium finishes — move-in readiness when inventory is available.</p>
            <a href="{{ route('contact.show', ['type' => 'villa']) }}" class="link-accent mt-6 inline-flex">Enquire about villas</a>
        </div>
        <div class="card-tile">
            <p class="eyebrow">Path two</p>
            <h2 class="mt-3 heading-md">Custom / turnkey build</h2>
            <p class="mt-3 prose-naas">From plot to keys — architecture, construction and finishing under one coordinated team.</p>
            <a href="{{ route('contact.show', ['type' => 'custom']) }}" class="link-accent mt-6 inline-flex">Start a custom project</a>
        </div>
    </div>
</section>

{{-- 3. Selected works --}}
<section id="selected-works" class="section-y bg-paper">
    <div class="container-naas">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="eyebrow">Selected works</p>
                <h2 class="mt-2 heading-lg">Featured projects</h2>
            </div>
            <p class="max-w-md text-sm text-ink/65">From the NAAS Developers portfolio — photography can be replaced in admin anytime.</p>
        </div>
        <div class="mt-10 grid gap-5 md:grid-cols-3">
            @foreach ($featured as $project)
                <article class="overflow-hidden border border-ink/10 bg-white">
                    @include('partials.project-cover', ['project' => $project])
                    <div class="p-5">
                        <h3 class="font-display text-xl font-bold">{{ $project->title }}</h3>
                        <p class="mt-2 text-sm text-ink/65">{{ $project->metaLine() }}</p>
                        <a href="{{ route('projects.show', $project) }}" class="link-accent mt-4 inline-flex text-sm" data-ga-event="select_project" data-ga-label="{{ $project->slug }}">View project</a>
                    </div>
                </article>
            @endforeach
        </div>
        <div class="mt-8">
            <a href="{{ route('projects.index') }}" class="btn-ghost">See all projects</a>
        </div>
    </div>
</section>

{{-- 4. Services --}}
<section class="section-y border-y border-ink/10 bg-white">
    <div class="container-naas">
        <p class="eyebrow">Under one roof</p>
        <h2 class="mt-2 heading-lg">Complete construction solutions</h2>
        <p class="mt-4 prose-naas">{{ config('naas.services_intro') }}</p>
        <div class="mt-10 grid gap-4 sm:grid-cols-2">
            @foreach ($services as $slug => $service)
                <a href="{{ route('services.show', $slug) }}" class="card-tile block hover:border-accent">
                    <h3 class="font-display text-xl font-bold">{{ $service['title'] }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-ink/70">{{ $service['excerpt'] }}</p>
                    <span class="link-accent mt-4 inline-flex text-sm">Learn more</span>
                </a>
            @endforeach
        </div>
        <div class="mt-8">
            <a href="{{ route('services.index') }}" class="btn-ghost">All services</a>
        </div>
    </div>
</section>

{{-- 5. Commitment + portal --}}
<section class="section-y bg-ink text-paper">
    <div class="container-naas grid gap-12 lg:grid-cols-2">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-accent">Our commitment</p>
            <h2 class="mt-3 heading-lg text-paper">Clarity at every stage</h2>
            <ul class="mt-8 space-y-4">
                @foreach ($commitments as $item)
                    <li class="flex gap-3 text-mist/90">
                        <span class="mt-1 h-2 w-2 shrink-0 rounded-full bg-accent"></span>
                        <span>{{ $item }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
        <div class="border border-white/10 bg-ink-soft p-8">
            <h3 class="font-display text-2xl font-bold">Client Portal</h3>
            <p class="mt-4 text-sm leading-relaxed text-mist/85">An exclusive online Client Portal keeps every milestone visible — so the home you imagined is the home you receive.</p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ config('naas.portal_url') }}" class="btn-primary" target="_blank" rel="noopener noreferrer">Login to Remoff</a>
                <a href="{{ route('portal') }}" class="btn-secondary">Learn more</a>
            </div>
        </div>
    </div>
</section>

{{-- 6. Process strip --}}
<section class="section-y bg-paper">
    <div class="container-naas">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="eyebrow">From vision to home</p>
                <h2 class="mt-2 heading-lg">Our process</h2>
            </div>
            <a href="{{ route('process') }}" class="link-accent">Full 8-step process</a>
        </div>
        <ol class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($steps as $step)
                <li class="border border-ink/10 bg-white p-5">
                    <p class="font-display text-sm font-bold text-accent-deep">{{ $step['num'] }}</p>
                    <h3 class="mt-2 font-display text-lg font-bold">{{ $step['title'] }}</h3>
                    <p class="mt-2 text-sm text-ink/65">{{ $step['body'] }}</p>
                </li>
            @endforeach
        </ol>
    </div>
</section>

{{-- 7. CEO quote --}}
<section class="section-y border-y border-ink/10 bg-white">
    <div class="container-naas max-w-3xl">
        <blockquote class="font-display text-2xl font-semibold leading-snug text-ink sm:text-3xl">
            “{{ config('naas.ceo.message') }}”
        </blockquote>
        <p class="mt-6 text-sm font-semibold text-ink">{{ config('naas.ceo.name') }}</p>
        <p class="text-sm text-ink/60">{{ config('naas.ceo.title') }}</p>
        <a href="{{ route('about') }}" class="link-accent mt-6 inline-flex">About NAAS</a>
    </div>
</section>

{{-- 8. Insights teaser --}}
<section class="section-y bg-paper">
    <div class="container-naas">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="eyebrow">Insights</p>
                <h2 class="mt-2 heading-lg">Planning with clarity</h2>
            </div>
            <a href="{{ route('insights.index') }}" class="link-accent">All insights</a>
        </div>
        <div class="mt-10 grid gap-6 md:grid-cols-3">
            @forelse ($insights as $post)
                <article class="border border-ink/10 bg-white p-6">
                    @if ($post->category)
                        <p class="text-xs font-semibold uppercase tracking-wider text-accent-deep">{{ $post->category }}</p>
                    @endif
                    <h3 class="mt-3 font-display text-lg font-bold leading-snug">
                        <a href="{{ route('insights.show', $post) }}" class="hover:text-accent-deep">{{ $post->title }}</a>
                    </h3>
                    <p class="mt-3 text-sm leading-relaxed text-ink/70">{{ $post->excerpt }}</p>
                </article>
            @empty
                <p class="prose-naas md:col-span-3">Insights are coming soon. Talk through your brief with our team in the meantime.</p>
            @endforelse
        </div>
    </div>
</section>

{{-- 9. Contact band --}}
<section class="section-y bg-ink text-paper">
    <div class="container-naas grid gap-8 lg:grid-cols-[1.2fr_1fr] lg:items-center">
        <div>
            <h2 class="heading-lg text-paper">Plan your next build</h2>
            <p class="mt-4 max-w-xl text-mist/85">Share your plot, location and required services — we’ll respond with a focused next step.</p>
            <p class="mt-6 text-sm text-mist/70">{{ config('naas.address') }}</p>
            <p class="mt-2 text-sm"><a class="text-accent hover:underline" href="tel:+{{ config('naas.whatsapp_e164') }}">{{ config('naas.phone_display') }}</a></p>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('contact.show') }}" class="btn-primary">Contact form</a>
            <a href="{{ \App\Support\Naas::whatsappUrl('Hi NAAS Developers, I’d like to discuss a project in Islamabad.') }}" class="btn-secondary" target="_blank" rel="noopener noreferrer">WhatsApp</a>
        </div>
    </div>
</section>
@endsection
