@extends('layouts.app')

@section('title', 'Client Portal | NAAS Developers')
@section('meta_description', 'Track construction milestones with transparency — progress photos, stage updates and payment visibility via the NAAS Client Portal on Remoff.')

@section('content')
<section class="hero-stage">
    <div class="absolute inset-0 -z-10 hero-atmosphere"></div>
    <div class="container-naas py-20 sm:py-28">
        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-accent">Transparency</p>
        <h1 class="mt-4 heading-xl max-w-3xl text-paper">Client Portal</h1>
        <p class="mt-5 max-w-2xl text-mist/85">Track milestones with clarity — so the home you imagined is the home you receive.</p>
        <div class="mt-8 flex flex-wrap gap-3">
            <a href="{{ config('naas.portal_url') }}" class="btn-primary" target="_blank" rel="noopener noreferrer" data-ga-event="portal_login_click" data-ga-label="hero">Login to Client Portal</a>
            <a href="{{ route('contact.show') }}" class="btn-secondary" data-ga-event="cta_contact" data-ga-label="portal">Become a client</a>
        </div>
    </div>
</section>

<section class="section-y bg-white">
    <div class="container-naas grid gap-6 md:grid-cols-3">
        @foreach ([
            ['title' => 'Progress photos', 'body' => 'See verified updates from site so progress is easier to understand over time.'],
            ['title' => 'Stage visibility', 'body' => 'Follow named milestones — from structure through finishing — with clear communication.'],
            ['title' => 'Payment clarity', 'body' => 'Keep financial commitments aligned with agreed stages and documented changes.'],
        ] as $item)
            <div class="card-tile">
                <h2 class="font-display text-xl font-bold">{{ $item['title'] }}</h2>
                <p class="mt-3 text-sm leading-relaxed text-ink/70">{{ $item['body'] }}</p>
            </div>
        @endforeach
    </div>

    <div class="container-naas mt-14">
        <p class="eyebrow">Inside the portal</p>
        <h2 class="mt-2 heading-md">Milestone visibility at a glance</h2>
        <div class="mt-8 overflow-hidden border border-ink/10 bg-ink">
            <img src="{{ asset('images/portal-mock.svg') }}" alt="Illustrated preview of the NAAS Client Portal interface" class="w-full" loading="lazy">
        </div>
        <p class="mt-4 text-sm text-ink/60">Preview illustration — replace with live Remoff screenshots when available. Login opens the portal in a new tab.</p>
        <a href="{{ config('naas.portal_url') }}" class="btn-ink mt-6" target="_blank" rel="noopener noreferrer" data-ga-event="portal_login_click" data-ga-label="preview">Open Remoff portal</a>
    </div>
</section>
@endsection
