@extends('layouts.app')

@section('title', 'Our Process & Client Portal | NAAS Developers Islamabad')
@section('meta_description', 'NAAS 8-step construction process from consultation to handover — plus Client Portal milestone tracking for Islamabad residential and commercial builds.')

@section('content')
<section class="hero-stage">
    <div class="absolute inset-0 -z-10 hero-atmosphere"></div>
    <div class="container-naas py-20 sm:py-28">
        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-accent">Process</p>
        <h1 class="mt-4 heading-xl max-w-3xl text-paper">{{ \App\Support\Cms::visibleHeading('From vision to home — with clarity at every stage') }}</h1>
        <p class="mt-5 max-w-2xl text-lg text-mist/85">{{ \App\Support\Cms::leadCopy($intro) }}</p>
        <div class="mt-8 flex flex-wrap gap-3">
            <a href="{{ route('tour') }}" class="btn-primary">Schedule a tour</a>
            <a href="{{ route('portal') }}" class="btn-secondary">Explore Client Portal</a>
        </div>
    </div>
</section>

<section class="section-y bg-paper">
    <div class="container-naas grid gap-6 md:grid-cols-2 lg:grid-cols-4">
        @foreach ($highlights as $item)
            <article class="border border-ink/10 bg-white p-6">
                <h2 class="font-display text-xl font-bold">{{ $item['title'] }}</h2>
                <p class="mt-3 text-sm leading-relaxed text-ink/70">{{ $item['body'] }}</p>
            </article>
        @endforeach
    </div>
</section>

<section class="section-y bg-white">
    <div class="container-naas">
        <p class="eyebrow">Eight stages</p>
        <h2 class="mt-2 heading-lg max-w-2xl">A delivery system designed for homeowners and commercial clients</h2>
        <div class="mt-10 space-y-4">
            @foreach ($steps as $step)
                <article class="grid gap-4 border border-ink/10 p-6 transition hover:border-accent/50 sm:grid-cols-[6rem_1fr] sm:gap-8 sm:p-8">
                    <p class="font-display text-3xl font-extrabold text-accent-deep">{{ $step['num'] }}</p>
                    <div>
                        <h3 class="font-display text-2xl font-bold">{{ $step['title'] }}</h3>
                        <p class="mt-3 max-w-3xl text-ink/75">{{ $step['body'] }}</p>
                        @if ($step['num'] === '05')
                            <p class="mt-4 rounded-sm bg-accent/10 px-4 py-3 text-sm text-ink/80">During construction, clients follow milestones through the <a href="{{ route('portal') }}" class="link-accent">Client Portal</a> — progress photos, stage status and payment clarity.</p>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

<section class="section-y bg-ink text-paper">
    <div class="container-naas grid gap-10 lg:grid-cols-[1fr_1fr] lg:items-center">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-accent">Client Portal</p>
            <h2 class="mt-3 heading-lg text-paper">Transparency built into the process</h2>
            <p class="mt-4 max-w-xl text-mist/85">The Remoff Client Portal gives active NAAS clients a structured view of delivery — so WhatsApp updates and site visits sit alongside a durable record of progress.</p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ config('naas.portal_url') }}" class="btn-primary" target="_blank" rel="noopener noreferrer">Login to portal</a>
                <a href="{{ route('portal') }}" class="btn-secondary">How the portal works</a>
            </div>
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
            @foreach (array_slice($portalFeatures, 0, 4) as $feature)
                <div class="border border-white/15 bg-white/5 p-5">
                    <h3 class="font-display text-lg font-bold text-accent">{{ $feature['title'] }}</h3>
                    <p class="mt-2 text-sm text-mist/80">{{ $feature['body'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="section-y bg-white">
    <div class="container-naas max-w-3xl">
        <h2 class="heading-md">Process FAQs</h2>
        @include('partials.faq', ['faqs' => $faqs])
    </div>
</section>

<section class="section-y bg-paper">
    <div class="container-naas flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="heading-md">Ready to begin?</h2>
            <p class="mt-2 text-ink/70">Book a consultation — share your plot, lifestyle needs and budget range.</p>
        </div>
        <a href="{{ route('tour') }}" class="btn-ink">Schedule a tour</a>
    </div>
</section>
@endsection

@push('head')
@include('partials.schema-faq', ['faqs' => $faqs])
@endpush
