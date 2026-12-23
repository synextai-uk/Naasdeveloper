@extends('layouts.app')

@section('title', 'About NAAS Developers | Islamabad Construction Company')
@section('meta_description', 'NAAS Developers (Pvt) Ltd — Islamabad residential, commercial and turnkey construction. Leadership, values, coverage areas and Client Portal transparency. Call +92 345 2207866.')

@section('content')
<section class="hero-stage">
    <div class="absolute inset-0 -z-10 hero-atmosphere"></div>
    <div class="container-naas py-20 sm:py-28">
        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-accent">About us</p>
        <h1 class="mt-4 heading-xl max-w-3xl text-paper">{{ \App\Support\Cms::visibleHeading('Building more than residencies — we build legacies') }}</h1>
        <p class="mt-4 max-w-2xl text-lg text-mist/80">{{ \App\Support\Cms::leadCopy(config('naas.tagline').' · '.config('naas.subtitle')) }}</p>
        <div class="mt-8 flex flex-wrap gap-3">
            <a href="{{ route('tour') }}" class="btn-primary">Schedule a tour</a>
            <a href="{{ route('why') }}" class="btn-secondary">Why NAAS</a>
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
    <div class="container-naas grid gap-12 lg:grid-cols-[1.1fr_0.9fr]">
        <div class="space-y-6">
            <p class="eyebrow">Our story</p>
            <h2 class="heading-lg">Islamabad construction with international ambition</h2>
            @foreach ($paragraphs as $p)
                <p class="prose-naas text-base sm:text-lg">{{ $p }}</p>
            @endforeach
        </div>
        <div class="space-y-4">
            @foreach ($milestones as $item)
                <div class="border border-ink/10 bg-paper p-5">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-accent-ink">{{ $item['label'] }}</p>
                    <p class="mt-2 font-medium text-ink">{{ $item['text'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="section-y border-y border-ink/10 bg-paper">
    <div class="container-naas max-w-3xl">
        <p class="eyebrow">CEO’s message</p>
        <blockquote class="mt-4 font-display text-2xl font-semibold leading-snug sm:text-3xl">
            “{{ $ceo['message'] }}”
        </blockquote>
        <p class="mt-6 font-semibold">{{ $ceo['name'] }}</p>
        <p class="text-sm text-ink/70">{{ $ceo['title'] }}</p>
    </div>
</section>

<section class="section-y bg-white">
    <div class="container-naas">
        <p class="eyebrow">Values</p>
        <h2 class="mt-2 heading-lg">What we stand for</h2>
        <div class="mt-8 grid gap-4 sm:grid-cols-2">
            @foreach ($values as $value)
                <article class="border border-ink/10 p-6">
                    <h3 class="font-display text-xl font-bold">{{ $value['title'] }}</h3>
                    <p class="mt-3 text-sm leading-relaxed text-ink/70">{{ $value['body'] }}</p>
                </article>
            @endforeach
        </div>
        <ul class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($commitments as $item)
                <li class="card-tile font-medium">{{ $item }}</li>
            @endforeach
        </ul>
    </div>
</section>

<section class="section-y border-t border-ink/10 bg-paper">
    <div class="container-naas">
        <p class="eyebrow">Leadership</p>
        <h2 class="mt-2 heading-lg">The team behind delivery</h2>
        <div class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($team as $member)
                <div class="border border-ink/10 bg-white p-6">
                    <div class="mb-5 flex h-16 w-16 items-center justify-center bg-ink text-sm font-bold text-accent" aria-hidden="true">
                        {{ collect(explode(' ', $member['name']))->map(function ($w) { return mb_substr($w, 0, 1); })->take(2)->implode('') }}
                    </div>
                    <h3 class="font-display text-lg font-bold">{{ $member['name'] }}</h3>
                    <p class="mt-1 text-sm text-ink/70">{{ $member['role'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="section-y bg-white">
    <div class="container-naas">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="eyebrow">Coverage</p>
                <h2 class="mt-2 heading-lg">Where we build</h2>
            </div>
            <a href="{{ route('locations.index') }}" class="btn-text">All locations <span aria-hidden="true">→</span></a>
        </div>
        <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($coverage as $area)
                <a href="{{ route('locations.show', $area['slug']) }}" class="border border-ink/10 p-5 transition hover:border-accent">
                    <h3 class="font-display text-lg font-bold">{{ $area['name'] ?? $area['title'] ?? '' }}</h3>
                    <p class="mt-2 text-sm text-ink/70">{{ $area['blurb'] ?? $area['excerpt'] ?? '' }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section-y bg-ink text-paper">
    <div class="container-naas grid gap-8 lg:grid-cols-2">
        <div>
            <h2 class="heading-md text-paper">Visit the office</h2>
            <p class="mt-4 leading-relaxed text-mist/85">
                @foreach (config('naas.address_lines') as $line)
                    {{ $line }}<br>
                @endforeach
            </p>
            <p class="mt-4">
                <a class="text-accent hover:underline" href="tel:+{{ config('naas.whatsapp_e164') }}">{{ config('naas.phone_display') }}</a>
                <span class="text-mist/70"> · </span>
                <a class="text-accent hover:underline" href="mailto:{{ config('naas.public_email') }}">{{ config('naas.public_email') }}</a>
            </p>
            <p class="mt-4 flex flex-wrap gap-4 text-sm">
                @foreach (\App\Support\Naas::socialLinks() as $social)
                    <a class="text-accent hover:underline" href="{{ $social['url'] }}" target="_blank" rel="noopener noreferrer">{{ $social['label'] }}</a>
                @endforeach
            </p>
        </div>
        <div class="flex flex-col justify-end gap-3 sm:flex-row sm:items-end">
            <a href="{{ route('tour') }}" class="btn-primary">Schedule a tour</a>
            <a href="{{ route('contact.show') }}" class="btn-secondary">Contact</a>
        </div>
    </div>
</section>
@include('partials.cms-faqs')
@endsection
