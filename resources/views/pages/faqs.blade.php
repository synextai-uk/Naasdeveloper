@extends('layouts.app')

@section('title', 'FAQs | NAAS Developers Islamabad Construction')
@section('meta_description', 'Answers about NAAS Developers construction process, Client Portal, services, Islamabad coverage and how to start a residential or commercial project.')

@section('content')
<section class="hero-stage">
    <div class="absolute inset-0 -z-10 hero-atmosphere"></div>
    <div class="container-naas py-20 sm:py-28">
        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-accent">AEO · Help centre</p>
        <h1 class="mt-4 heading-xl max-w-3xl text-paper">{{ \App\Support\Cms::visibleHeading('Frequently asked questions') }}</h1>
        <p class="mt-5 max-w-2xl text-lg text-mist/85">{{ \App\Support\Cms::leadCopy('Clear answers for homeowners, investors and commercial clients researching construction in Islamabad.') }}</p>
    </div>
</section>

<section class="section-y bg-white">
    <div class="container-naas max-w-3xl">
        <h2 class="heading-md">General</h2>
        @include('partials.faq', ['faqs' => $globalFaqs])

        <h2 class="mt-16 heading-md">Process</h2>
        @include('partials.faq', ['faqs' => $processFaqs])

        <h2 class="mt-16 heading-md">Client Portal</h2>
        @include('partials.faq', ['faqs' => $portalFaqs])

        @foreach ($serviceFaqs as $group)
            <h2 class="mt-16 heading-md">
                <a href="{{ $group['url'] }}" class="hover:text-accent-ink">{{ $group['title'] }}</a>
            </h2>
            @include('partials.faq', ['faqs' => $group['faqs']])
        @endforeach

        <div class="mt-16 border border-ink/10 bg-paper p-6 sm:p-8">
            <h2 class="font-display text-2xl font-bold">Still have a question?</h2>
            <p class="mt-2 text-ink/70">Schedule a tour or message us on WhatsApp — we’ll respond with next steps for your plot or property.</p>
            <div class="mt-6 flex flex-wrap gap-3">
                <a href="{{ route('tour') }}" class="btn-primary">Schedule a tour</a>
                <a href="{{ \App\Support\Naas::whatsappUrl() }}" class="btn-secondary" target="_blank" rel="noopener noreferrer">WhatsApp</a>
            </div>
        </div>
    </div>
</section>
@endsection

@push('head')
@include('partials.schema-faq', ['faqs' => array_merge($globalFaqs, $processFaqs, $portalFaqs)])
@endpush
