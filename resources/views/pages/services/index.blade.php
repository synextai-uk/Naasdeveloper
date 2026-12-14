@extends('layouts.app')

@section('title', 'Construction Services | NAAS Developers')
@section('meta_description', 'Complete construction solutions under one roof — architecture & planning, complete construction, interior finishing, renovation & remodeling in Islamabad.')

@section('content')
<section class="hero-stage">
    <div class="absolute inset-0 -z-10 hero-atmosphere"></div>
    <div class="container-naas py-20 sm:py-28">
        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-accent">Services</p>
        <h1 class="mt-4 heading-xl max-w-3xl text-paper">Complete construction solutions. Under one roof.</h1>
        <p class="mt-5 max-w-2xl text-mist/85">{{ config('naas.services_intro') }}</p>
    </div>
</section>

<section class="section-y bg-white">
    <div class="container-naas grid gap-5 md:grid-cols-2">
        @foreach ($services as $slug => $service)
            <a href="{{ route('services.show', $slug) }}" class="card-tile group block">
                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-accent-deep">0{{ $loop->iteration }}</p>
                <h2 class="mt-3 font-display text-2xl font-bold group-hover:text-accent-deep">{{ $service['title'] }}</h2>
                <p class="mt-3 text-sm leading-relaxed text-ink/70">{{ $service['excerpt'] }}</p>
                <span class="link-accent mt-6 inline-flex text-sm">View service</span>
            </a>
        @endforeach
    </div>
    <div class="container-naas mt-12">
        <a href="{{ route('contact.show') }}" class="btn-ink">Discuss your project</a>
    </div>
</section>
@endsection
