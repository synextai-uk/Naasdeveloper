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
            <a href="{{ config('naas.portal_url') }}" class="btn-primary" target="_blank" rel="noopener noreferrer">Login to Client Portal</a>
            <a href="{{ route('contact.show') }}" class="btn-secondary">Become a client</a>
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
    <div class="container-naas mt-12 max-w-2xl">
        <div class="border border-dashed border-ink/20 bg-paper p-8 text-center">
            <p class="text-sm text-ink/60">Portal screenshots will appear here when provided. Login opens Remoff in a new tab.</p>
            <a href="{{ config('naas.portal_url') }}" class="btn-ink mt-6" target="_blank" rel="noopener noreferrer">Open Remoff</a>
        </div>
    </div>
</section>
@endsection
