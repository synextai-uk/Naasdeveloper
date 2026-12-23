@extends('layouts.app')

@section('title', 'Why NAAS Developers | Islamabad Luxury Construction')
@section('meta_description', 'Why clients choose NAAS Developers — coordinated architecture, construction and finishing, Client Portal transparency, and Islamabad society expertise. Call +92 345 2207866.')

@section('content')
<section class="hero-stage">
    <div class="absolute inset-0 -z-10 hero-atmosphere"></div>
    <div class="container-naas py-20 sm:py-28">
        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-accent">Why NAAS</p>
        <h1 class="mt-4 heading-xl max-w-3xl text-paper">{{ \App\Support\Cms::visibleHeading('Luxury. Precision. Permanence.') }}</h1>
        <p class="mt-5 max-w-2xl text-lg text-mist/85">{{ \App\Support\Cms::leadCopy(config('naas.closing_sub')) }}</p>
        <div class="mt-8 flex flex-wrap gap-3">
            <a href="{{ route('tour') }}" class="btn-primary">Schedule a tour</a>
            <a href="{{ route('projects.index') }}" class="btn-secondary">View projects</a>
        </div>
    </div>
</section>

<section class="border-b border-ink/10 bg-paper">
    <div class="container-naas grid gap-8 py-12 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ($stats as $stat)
            <div>
                <p class="font-display text-3xl font-semibold text-ink">{{ $stat['value'] }} <span class="text-lg text-accent-ink">{{ $stat['suffix'] }}</span></p>
                <p class="mt-2 text-sm text-ink/70">{{ $stat['label'] }}</p>
            </div>
        @endforeach
    </div>
</section>

<section class="section-y bg-white">
    <div class="container-naas">
        <p class="eyebrow">Differentiators</p>
        <h2 class="mt-2 heading-lg max-w-2xl">What sets NAAS apart in Islamabad construction</h2>
        <div class="mt-10 grid gap-5 md:grid-cols-2">
            @foreach ($pillars as $pillar)
                <article class="border border-ink/10 p-7">
                    <h3 class="font-display text-2xl font-bold">{{ $pillar['title'] }}</h3>
                    <p class="mt-3 leading-relaxed text-ink/70">{{ $pillar['body'] }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>

<section class="section-y bg-paper">
    <div class="container-naas">
        <p class="eyebrow">Commitments</p>
        <h2 class="mt-2 heading-md">How we work on every engagement</h2>
        <ul class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($commitments as $item)
                <li class="card-tile font-medium">{{ $item }}</li>
            @endforeach
        </ul>
    </div>
</section>

<section class="section-y bg-white">
    <div class="container-naas">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="eyebrow">GEO</p>
                <h2 class="mt-2 heading-md">Local society expertise</h2>
            </div>
            <a href="{{ route('locations.index') }}" class="btn-text">All locations →</a>
        </div>
        <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($coverage as $area)
                <a href="{{ route('locations.show', $area['slug']) }}" class="border border-ink/10 p-5 transition hover:border-accent">
                    <h3 class="font-display text-lg font-bold">{{ $area['name'] }}</h3>
                    <p class="mt-2 text-sm text-ink/70">{{ $area['blurb'] }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section-y bg-ink text-paper">
    <div class="container-naas grid gap-8 lg:grid-cols-2 lg:items-center">
        <div>
            <h2 class="heading-md text-paper">Portal-backed delivery</h2>
            <p class="mt-4 text-mist/85">Active clients follow milestones through the Remoff Client Portal — progress photos, stage status and payment clarity alongside WhatsApp and site visits.</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('portal') }}" class="btn-primary">Explore Client Portal</a>
            <a href="{{ route('process') }}" class="btn-secondary">Our process</a>
        </div>
    </div>
</section>

<section class="section-y bg-white">
    <div class="container-naas max-w-3xl">
        <h2 class="heading-md">Common questions</h2>
        @include('partials.faq', ['faqs' => array_slice($faqs, 0, 6)])
        <p class="mt-6"><a href="{{ route('faqs') }}" class="link-accent">View all FAQs</a></p>
    </div>
</section>
@endsection

@push('head')
@include('partials.schema-faq', ['faqs' => array_slice($faqs, 0, 6)])
@endpush
