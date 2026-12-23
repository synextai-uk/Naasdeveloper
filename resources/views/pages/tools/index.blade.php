@extends('layouts.app')

@section('title', 'Construction Planning Tools | NAAS Developers')
@section('meta_description', 'Free Islamabad construction tools — cost calculator, timeline estimator and plot size converter. Indicative 2026 planning ranges.')

@section('content')
<section class="hero-stage">
    <div class="absolute inset-0 -z-10 hero-atmosphere"></div>
    <div class="container-naas py-20 sm:py-28">
        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-accent">Interactive tools</p>
        <h1 class="mt-4 heading-xl max-w-3xl text-paper">{{ \App\Support\Cms::visibleHeading('Plan before you pour') }}</h1>
        <p class="mt-5 max-w-2xl text-lg text-mist/85">{{ \App\Support\Cms::leadCopy('Calculators built for homeowners and commercial clients researching Islamabad builds — dated indicative ranges, not contracts.') }}</p>
    </div>
</section>
<section class="section-y bg-white">
    <div class="container-naas grid gap-5 md:grid-cols-3">
        @foreach ([
            ['title' => 'Cost calculator', 'body' => 'Estimate grey structure and turnkey bands from covered area and finish tier.', 'url' => route('tools.cost')],
            ['title' => 'Timeline estimator', 'body' => 'Sketch design-to-handover durations by scale and finish intensity.', 'url' => route('tools.timeline')],
            ['title' => 'Plot size converter', 'body' => 'Convert Marla, Kanal, sq yd and sq ft for consistent comparisons.', 'url' => route('tools.plot')],
        ] as $tool)
            <a href="{{ $tool['url'] }}" class="border border-ink/10 p-7 transition hover:border-accent">
                <h2 class="font-display text-2xl font-bold">{{ $tool['title'] }}</h2>
                <p class="mt-3 text-sm text-ink/70">{{ $tool['body'] }}</p>
                <span class="link-accent mt-6 inline-flex text-sm">Open tool</span>
            </a>
        @endforeach
    </div>
    <div class="container-naas mt-10">
        <a href="{{ route('costs.index') }}" class="btn-secondary">Read cost guides</a>
    </div>
</section>
@include('partials.cms-faqs')
@endsection
