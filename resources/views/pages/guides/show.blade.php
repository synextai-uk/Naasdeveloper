@extends('layouts.app')

@section('title', $guide['title'].' | NAAS Developers')
@section('meta_description', $guide['meta'])

@section('content')
<section class="hero-stage">
    <div class="absolute inset-0 -z-10 hero-atmosphere"></div>
    <div class="container-naas py-20 sm:py-28">
        <nav class="text-xs text-mist/70" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-accent">Home</a>
            <span class="mx-2">/</span>
            <a href="{{ route('guides.index') }}" class="hover:text-accent">Guides</a>
            <span class="mx-2">/</span>
            <span class="text-mist">{{ $guide['title'] }}</span>
        </nav>
        <h1 class="mt-6 heading-xl max-w-3xl text-paper">{{ $guide['h1'] ?? \App\Support\Cms::visibleHeading($guide['title']) }}</h1>
        <p class="mt-5 max-w-2xl text-lg text-mist/85">{{ $guide['opening'] ?? $guide['excerpt'] }}</p>
    </div>
</section>

<section class="section-y bg-white">
    <div class="container-naas grid gap-12 lg:grid-cols-[1.2fr_0.8fr]">
        <article>
            @foreach ($guide['sections'] as $section)
                <h2 class="{{ $loop->first ? '' : 'mt-12 ' }}heading-md">{{ $section['h'] }}</h2>
                <p class="mt-4 prose-naas text-base sm:text-lg">{{ $section['p'] }}</p>
            @endforeach

            <h2 class="mt-14 heading-md">FAQs</h2>
            @include('partials.faq', ['faqs' => $guide['faqs']])
        </article>

        <aside class="space-y-4 lg:sticky lg:top-28 lg:self-start">
            <div class="border border-ink/10 bg-paper p-6">
                <h2 class="font-display text-xl font-bold">Talk to NAAS</h2>
                <p class="mt-3 text-sm text-ink/70">Ready to apply this to your plot or property?</p>
                <a href="{{ route('tour') }}" class="btn-primary mt-6 w-full justify-center">Schedule a tour</a>
                <a href="{{ route('contact.show') }}" class="btn-secondary mt-3 w-full justify-center">Enquire</a>
            </div>
            <div class="border border-ink/10 p-6">
                <h3 class="font-display text-lg font-bold">More guides</h3>
                <ul class="mt-4 space-y-2">
                    @foreach ($guides as $slug => $other)
                        @if ($slug !== $guide['slug'])
                            <li>
                                <a href="{{ route('guides.show', $slug) }}" class="text-sm text-ink/75 hover:text-accent-ink">{{ $other['title'] }}</a>
                            </li>
                        @endif
                    @endforeach
                </ul>
            </div>
        </aside>
    </div>
</section>
@endsection

@push('head')
@include('partials.schema-faq', ['faqs' => $guide['faqs']])
@php
$guideSchema = [
    '@context' => 'https://schema.org',
    '@type' => 'Article',
    'headline' => $guide['title'],
    'description' => $guide['meta'],
    'author' => ['@type' => 'Organization', 'name' => 'NAAS Developers'],
    'publisher' => ['@type' => 'Organization', 'name' => 'NAAS Developers', 'url' => config('app.url')],
    'mainEntityOfPage' => route('guides.show', $guide['slug']),
];
@endphp
<script type="application/ld+json">{!! json_encode($guideSchema, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) !!}</script>
@endpush
