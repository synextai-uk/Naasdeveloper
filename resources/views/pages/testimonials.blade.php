@extends('layouts.app')

@section('title', 'Client Perspectives | NAAS Developers Islamabad')
@section('meta_description', 'How homeowners and commercial clients think about turnkey delivery, Client Portal tracking and design-first builds with NAAS Developers.')

@section('content')
<section class="hero-stage">
    <div class="absolute inset-0 -z-10 hero-atmosphere"></div>
    <div class="container-naas py-20 sm:py-28">
        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-accent">Perspectives</p>
        <h1 class="mt-4 heading-xl max-w-3xl text-paper">What clients optimize for</h1>
        <p class="mt-5 max-w-2xl text-lg text-mist/85">Illustrative composites of common briefs — labeled honestly. Ask for references on your tour.</p>
    </div>
</section>
<section class="section-y bg-white">
    <div class="container-naas grid gap-5 md:grid-cols-2">
        @foreach ($items as $item)
            <blockquote class="border border-ink/10 bg-paper p-7">
                <p class="font-display text-xl font-semibold leading-snug">“{{ $item['quote'] }}”</p>
                <footer class="mt-6 text-sm">
                    <p class="font-semibold">{{ $item['name'] }}</p>
                    <p class="text-ink/60">{{ $item['meta'] }}</p>
                    <p class="mt-2 text-xs text-ink/45">{{ $item['note'] }}</p>
                </footer>
            </blockquote>
        @endforeach
    </div>
</section>
<section class="section-y bg-paper">
    <div class="container-naas max-w-3xl">
        <h2 class="heading-md">FAQs</h2>
        @include('partials.faq', ['faqs' => $faqs])
        <a href="{{ route('tour') }}" class="btn-primary mt-8 inline-flex">Schedule a tour</a>
    </div>
</section>
@endsection

@push('head')
@include('partials.schema-faq', ['faqs' => $faqs])
@endpush
