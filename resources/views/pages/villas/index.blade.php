@extends('layouts.app')

@section('title', 'Designer Villas | NAAS Developers')
@section('meta_description', 'Ready-made designer villas by NAAS Developers in Islamabad.')

@section('content')
<section class="hero-stage">
    <div class="absolute inset-0 -z-10 hero-atmosphere"></div>
    <div class="container-naas py-20 sm:py-28">
        <h1 class="heading-xl text-paper">Designer Villas</h1>
        <p class="mt-4 max-w-xl text-mist/85">Move-in ready homes when inventory is published.</p>
    </div>
</section>
<section class="section-y bg-white">
    <div class="container-naas grid gap-5 md:grid-cols-3">
        @foreach ($villas as $villa)
            <a href="{{ route('villas.show', $villa) }}" class="card-tile block">
                <h2 class="font-display text-xl font-bold">{{ $villa->title }}</h2>
                <p class="mt-2 text-sm text-ink/65">{{ collect([$villa->plot_size, $villa->location])->filter()->implode(' · ') }}</p>
                <p class="mt-3 text-xs uppercase tracking-wide text-accent-deep">{{ $villa->status }}</p>
            </a>
        @endforeach
    </div>
</section>
@endsection
