@extends('layouts.app')

@section('title', 'Designer Villas | NAAS Developers')
@section('meta_description', 'Ready-made designer villas by NAAS Developers in Islamabad — modern layouts and premium finishes when inventory is available.')

@section('content')
<section class="hero-stage">
    <div class="absolute inset-0 -z-10 hero-atmosphere"></div>
    <div class="container-naas py-20 sm:py-28">
        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-accent">Inventory</p>
        <h1 class="heading-xl text-paper">{{ \App\Support\Cms::visibleHeading('Designer Villas') }}</h1>
        <p class="mt-4 max-w-xl text-mist/85">{{ \App\Support\Cms::leadCopy('Evaluate a completed home with modern layouts and premium finishes — move-in readiness when inventory is published.') }}</p>
    </div>
</section>
<section class="section-y bg-white">
    <div class="container-naas grid gap-5 md:grid-cols-3">
        @foreach ($villas as $villa)
            <a href="{{ route('villas.show', $villa) }}" class="group overflow-hidden border border-ink/10 bg-paper transition hover:border-accent">
                <div class="relative h-44 bg-ink-soft">
                    @if ($villa->cover_path)
                        <img src="{{ asset('storage/'.$villa->cover_path) }}" alt="{{ $villa->title }}" class="absolute inset-0 h-full w-full object-cover" loading="lazy">
                    @else
                        <img src="{{ asset('images/project-placeholder.svg') }}" alt="" class="absolute inset-0 h-full w-full object-cover opacity-40">
                    @endif
                    <span class="absolute bottom-4 left-4 rounded-sm bg-accent/20 px-2 py-1 text-xs font-semibold uppercase tracking-wider text-accent">{{ str_replace('_', ' ', $villa->status) }}</span>
                </div>
                <div class="bg-white p-5">
                    <h2 class="font-display text-xl font-bold group-hover:text-accent-deep">{{ $villa->title }}</h2>
                    <p class="mt-2 text-sm text-ink/65">{{ collect([$villa->plot_size, $villa->location])->filter()->implode(' · ') }}</p>
                    @if ($villa->price_note)
                        <p class="mt-2 text-xs text-ink/50">{{ $villa->price_note }}</p>
                    @endif
                </div>
            </a>
        @endforeach
    </div>
</section>
@include('partials.cms-faqs')
@endsection
