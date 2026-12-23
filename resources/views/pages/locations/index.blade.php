@extends('layouts.app')

@section('title', 'Construction Locations | Islamabad & Rawalpindi — NAAS')
@section('meta_description', 'NAAS Developers builds across Top City-1, Bahria Enclave, Bahria Town, Eighteen, DHA Islamabad, Faisal Town, Blue Area and Murree Expressway. Local construction expertise.')

@section('content')
<section class="hero-stage">
    <div class="absolute inset-0 -z-10 hero-atmosphere"></div>
    <div class="container-naas py-20 sm:py-28">
        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-accent">GEO · Coverage</p>
        <h1 class="mt-4 heading-xl max-w-3xl text-paper">{{ \App\Support\Cms::visibleHeading('Where we build') }}</h1>
        <p class="mt-5 max-w-2xl text-lg text-mist/85">{{ \App\Support\Cms::leadCopy('Society-aware residential and commercial construction across Islamabad and Rawalpindi — from airport-corridor Top City to estate plots and commercial cores.') }}</p>
    </div>
</section>

<section class="section-y bg-white">
    <div class="container-naas grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($areas as $area)
            <a href="{{ route('locations.show', $area['slug']) }}" class="group border border-ink/10 p-7 transition hover:border-accent">
                <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-accent-ink">Location</p>
                <h2 class="mt-3 font-display text-2xl font-bold group-hover:text-accent-ink">{{ $area['name'] }}</h2>
                <p class="mt-3 text-sm leading-relaxed text-ink/70">{{ $area['blurb'] }}</p>
                <span class="link-accent mt-6 inline-flex text-sm">Explore area</span>
            </a>
        @endforeach
    </div>
</section>

<section class="section-y bg-paper">
    <div class="container-naas max-w-3xl">
        <h2 class="heading-md">Location FAQs</h2>
        @include('partials.faq', ['faqs' => $faqs])
        <div class="mt-10 flex flex-wrap gap-3">
            <a href="{{ route('tour') }}" class="btn-primary">Schedule a tour</a>
            <a href="{{ route('contact.show') }}" class="btn-secondary">Enquire</a>
        </div>
    </div>
</section>
@endsection

@push('head')
@include('partials.schema-faq', ['faqs' => $faqs])
@endpush
