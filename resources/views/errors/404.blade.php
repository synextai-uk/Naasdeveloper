@extends('layouts.app')

@section('title', 'Page not found | NAAS Developers')
@section('meta_description', 'This NAAS Developers page is missing. Browse services, projects, cost guides or contact the Islamabad office.')
@section('robots', 'noindex,follow')

@section('content')
<section class="hero-stage">
    <div class="absolute inset-0 -z-10 hero-atmosphere"></div>
    <div class="container-naas py-20 sm:py-28">
        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-accent">Error 404</p>
        <h1 class="mt-4 heading-xl max-w-3xl text-paper">This page is not on the site</h1>
        <p class="mt-5 max-w-2xl text-lg text-mist/85">The link may be outdated, or the page may have moved. Use the sitemap, or go straight to services, projects and Islamabad cost guides.</p>
        <div class="mt-8 flex flex-wrap gap-3">
            <a href="{{ route('home') }}" class="btn-primary">Back to home</a>
            <a href="{{ route('sitemap.page') }}" class="btn-secondary">Open sitemap</a>
        </div>
    </div>
</section>

<section class="section-y bg-white">
    <div class="container-naas">
        <h2 class="heading-md">Popular pages</h2>
        <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ([
                ['Services', route('services.index'), 'Architecture, construction, finishing and renovation.'],
                ['Projects', route('projects.index'), 'Selected residential and commercial works.'],
                ['Construction cost', route('costs.index'), 'Indicative 2026 Islamabad planning ranges.'],
                ['Cost calculator', route('tools.cost'), 'Screen a house budget before a consultation.'],
                ['FAQs', route('faqs'), 'Process, portal, coverage and how to start.'],
                ['Contact', route('contact.show'), 'Call, WhatsApp or send a project enquiry.'],
            ] as [$label, $url, $copy])
                <a href="{{ $url }}" class="border border-ink/10 bg-paper p-6 transition hover:border-accent">
                    <p class="font-display text-xl font-semibold text-ink">{{ $label }}</p>
                    <p class="mt-2 text-sm text-ink/70">{{ $copy }}</p>
                </a>
            @endforeach
        </div>
        <div class="mt-10 flex flex-wrap gap-3">
            <a href="{{ route('tour') }}" class="btn-primary">Schedule a tour</a>
            <a href="{{ \App\Support\Naas::whatsappUrl() }}" class="btn-secondary" target="_blank" rel="noopener noreferrer">WhatsApp</a>
        </div>
    </div>
</section>
@endsection
