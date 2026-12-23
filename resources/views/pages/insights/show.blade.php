@extends('layouts.app')

@section('title', $post->seo_title ?: ($post->title.' | NAAS Developers Insights'))
@section('meta_description', $post->seo_description ?: $post->excerpt)
@section('og_type', 'article')

@section('content')
<article>
    <section class="hero-stage">
        <div class="absolute inset-0 -z-10 hero-atmosphere"></div>
        <div class="container-naas py-20 sm:py-28">
            <nav class="text-xs text-mist/70" aria-label="Breadcrumb">
                <a href="{{ route('insights.index') }}" class="hover:text-accent">Insights</a>
                <span class="mx-2">/</span>
                <span class="text-mist">{{ \Illuminate\Support\Str::limit($post->title, 48) }}</span>
            </nav>
            @if ($post->category)
                <p class="mt-6 inline-flex rounded-sm bg-accent/20 px-2 py-1 text-xs font-semibold uppercase tracking-wider text-accent">{{ $post->category }}</p>
            @endif
            <h1 class="mt-4 heading-xl max-w-3xl text-paper">{{ $post->seoValue('h1', $post->title) }}</h1>
            @if ($post->seoValue('h1', $post->title) !== $post->title)
                <p class="mt-3 text-sm text-mist/75">{{ $post->title }}</p>
            @endif
            <p class="mt-5 max-w-2xl text-mist/85">{{ $post->excerpt }}</p>
            @if ($post->published_at)
                <p class="mt-4 text-xs text-mist/60"><time datetime="{{ $post->published_at->toIso8601String() }}">{{ $post->published_at->format('j F Y') }}</time></p>
            @endif
        </div>
    </section>

    <section class="section-y bg-white">
        <div class="container-naas grid gap-12 lg:grid-cols-[minmax(0,1fr)_280px]">
            <div class="max-w-2xl space-y-5">
                @foreach ($post->bodyParagraphs() as $paragraph)
                    <p class="prose-naas whitespace-pre-line">{{ $paragraph }}</p>
                @endforeach

                @php($postFaqs = $post->faqPairs())
                @if (! empty($postFaqs))
                    <div class="mt-10">
                        <h2 class="heading-md">FAQs</h2>
                        @include('partials.faq', ['faqs' => $postFaqs])
                    </div>
                @endif

                <div class="mt-10 border-t border-ink/10 pt-8">
                    <p class="font-display text-lg font-bold">Discuss your project</p>
                    <p class="mt-2 text-sm text-ink/70">Share your location and required services — we’ll respond with a focused next step.</p>
                    <div class="mt-5 flex flex-wrap gap-3">
                        <a href="{{ route('contact.show') }}" class="btn-ink">Contact form</a>
                        <a href="{{ \App\Support\Naas::whatsappUrl('Hi NAAS, I read “'.$post->title.'” and would like to discuss a project.') }}" class="btn-ghost" target="_blank" rel="noopener noreferrer">WhatsApp</a>
                    </div>
                </div>
            </div>

            <aside class="space-y-6">
                @if ($relatedService && $relatedServiceSlug)
                    <div class="border border-ink/10 bg-paper p-5">
                        <p class="text-xs font-semibold uppercase tracking-wider text-ink/50">Related service</p>
                        <a href="{{ route('services.show', $relatedServiceSlug) }}" class="mt-2 block font-display text-lg font-bold hover:text-accent-deep">{{ $relatedService['title'] ?? $relatedService['nav'] }}</a>
                        <p class="mt-2 text-sm text-ink/65">{{ $relatedService['excerpt'] ?? '' }}</p>
                    </div>
                @endif

                @if ($relatedProject)
                    <div class="border border-ink/10 bg-paper p-5">
                        <p class="text-xs font-semibold uppercase tracking-wider text-ink/50">Related project</p>
                        <a href="{{ route('projects.show', $relatedProject) }}" class="mt-2 block font-display text-lg font-bold hover:text-accent-deep">{{ $relatedProject->title }}</a>
                        <p class="mt-2 text-sm text-ink/65">{{ $relatedProject->location }}{{ $relatedProject->size ? ' · '.$relatedProject->size : '' }}</p>
                    </div>
                @endif

                <div class="border border-ink/10 bg-paper p-5">
                    <p class="text-xs font-semibold uppercase tracking-wider text-ink/50">More insights</p>
                    <ul class="mt-3 space-y-3">
                        @foreach ($more as $item)
                            <li>
                                <a href="{{ route('insights.show', $item) }}" class="text-sm font-medium leading-snug hover:text-accent-deep">{{ $item->title }}</a>
                            </li>
                        @endforeach
                    </ul>
                    <a href="{{ route('insights.index') }}" class="link-accent mt-4 inline-flex text-sm">All insights</a>
                </div>
            </aside>
        </div>
    </section>
</article>
@endsection

@push('head')
@if ($post->published_at)
<meta property="article:published_time" content="{{ $post->published_at->toIso8601String() }}">
@endif
@include('partials.schema-breadcrumb', [
    'items' => [
        ['name' => 'Home', 'url' => route('home')],
        ['name' => 'Insights', 'url' => route('insights.index')],
        ['name' => $post->title, 'url' => route('insights.show', $post)],
    ],
])
@include('partials.schema-article', ['post' => $post])
@if ($post->faqPairs() !== [])
@include('partials.schema-faq', ['faqs' => $post->faqPairs()])
@endif
@endpush
