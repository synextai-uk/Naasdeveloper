@extends('layouts.app')

@section('title', 'Construction Services | Architecture, Build & Finishing — NAAS')
@section('meta_description', 'Complete construction solutions under one roof — architecture & planning, grey structure, interior finishing, renovation & remodeling in Islamabad. Client Portal tracking.')

@section('content')
<section class="hero-stage">
    <div class="absolute inset-0 -z-10 hero-atmosphere"></div>
    <div class="container-naas py-20 sm:py-28">
        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-accent">Services</p>
        <h1 class="mt-4 heading-xl max-w-3xl text-paper">{{ \App\Support\Cms::visibleHeading('Complete construction solutions. Under one roof.') }}</h1>
        <p class="mt-5 max-w-2xl text-mist/85">{{ \App\Support\Cms::leadCopy(config('naas.services_intro')) }}</p>
        <div class="mt-8 flex flex-wrap gap-3">
            <a href="{{ route('tour') }}" class="btn-primary">Schedule a tour</a>
            <a href="{{ route('process') }}" class="btn-secondary">See our process</a>
        </div>
    </div>
</section>

<section class="section-y bg-white">
    <div class="container-naas grid gap-5 md:grid-cols-2">
        @foreach ($services as $slug => $service)
            <a href="{{ route('services.show', $slug) }}" class="card-tile group block">
                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-accent-ink">0{{ $loop->iteration }}</p>
                <h2 class="mt-3 font-display text-2xl font-bold group-hover:text-accent-ink">{{ $service['title'] }}</h2>
                <p class="mt-3 text-sm leading-relaxed text-ink/70">{{ $service['excerpt'] }}</p>
                <ul class="mt-5 space-y-1.5 text-sm text-ink/70">
                    @foreach (array_slice($service['inclusions'] ?? [], 0, 3) as $item)
                        <li class="flex gap-2"><span class="text-accent-ink">·</span> {{ $item }}</li>
                    @endforeach
                </ul>
                <span class="link-accent mt-6 inline-flex text-sm">View service details</span>
            </a>
        @endforeach
    </div>
</section>

<section class="section-y bg-paper">
    <div class="container-naas grid gap-10 lg:grid-cols-2 lg:items-center">
        <div>
            <p class="eyebrow">Integrated delivery</p>
            <h2 class="mt-2 heading-md">One team from concept to keys</h2>
            <p class="mt-4 text-ink/75">Engage a single service or a turnkey package. Architecture, grey structure, finishing and renovation stay coordinated — with Client Portal milestones during construction.</p>
            <ul class="mt-6 grid gap-3 sm:grid-cols-2">
                @foreach (config('naas.commitments') as $item)
                    <li class="border border-ink/10 bg-white px-4 py-3 text-sm font-medium">{{ $item }}</li>
                @endforeach
            </ul>
        </div>
        <div class="border border-ink/10 bg-white p-8">
            <h3 class="font-display text-xl font-bold">Not sure where to start?</h3>
            <p class="mt-3 text-sm text-ink/70">Book a consultation — we’ll map your plot or property to the right service mix.</p>
            <div class="mt-6 flex flex-wrap gap-3">
                <a href="{{ route('tour') }}" class="btn-ink">Schedule a tour</a>
                <a href="{{ route('faqs') }}" class="btn-secondary">Read FAQs</a>
            </div>
        </div>
    </div>
</section>

<section class="section-y bg-white">
    <div class="container-naas">
        <h2 class="heading-md">Service FAQs</h2>
        <div class="mt-4 max-w-3xl">
            @include('partials.faq', ['faqs' => \App\Support\Cms::currentFaqs(array_slice(config('naas_content.global_faqs'), 0, 5))])
        </div>
    </div>
</section>
@endsection

@push('head')
@include('partials.schema-faq', ['faqs' => array_slice(config('naas_content.global_faqs'), 0, 5)])
@endpush
