@extends('layouts.app')

@section('title', 'Construction Glossary — Islamabad Building Terms | NAAS')
@section('meta_description', 'Definitions of grey structure, turnkey, covered area, Marla, Kanal, MEP, setbacks and more for Islamabad homeowners.')

@section('content')
<section class="hero-stage">
    <div class="absolute inset-0 -z-10 hero-atmosphere"></div>
    <div class="container-naas py-20 sm:py-28">
        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-accent">Reference</p>
        <h1 class="mt-4 heading-xl max-w-3xl text-paper">{{ \App\Support\Cms::visibleHeading('Construction glossary') }}</h1>
        <p class="mt-5 max-w-2xl text-lg text-mist/85">{{ \App\Support\Cms::leadCopy('Islamabad construction terms explained for homeowners and commercial clients.') }}</p>
    </div>
</section>
<section class="section-y bg-white">
    <div class="container-naas max-w-3xl">
        @include('partials.seo-answer', [
            'answer' => config('naas_seo.glossary_page.direct_answer', $directAnswer),
            'updatedAt' => $updatedAt,
        ])
        <div class="mt-10 space-y-4">
            @foreach ($terms as $term)
                <article id="{{ $term['slug'] ?? \Illuminate\Support\Str::slug($term['term']) }}" class="border border-ink/10 p-5">
                    <h2 class="font-display text-xl font-bold">{{ $term['term'] }}</h2>
                    <p class="mt-2 text-sm leading-relaxed text-ink/75">{{ $term['definition'] }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>
@include('partials.cms-faqs')
@endsection
