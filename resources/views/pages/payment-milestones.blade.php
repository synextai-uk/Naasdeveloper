@extends('layouts.app')

@section('title', $page['title'].' | NAAS Developers')
@section('meta_description', \Illuminate\Support\Str::limit($page['direct_answer'], 155))

@section('content')
<section class="hero-stage">
    <div class="absolute inset-0 -z-10 hero-atmosphere"></div>
    <div class="container-naas py-20 sm:py-28">
        <h1 class="heading-xl max-w-3xl text-paper">{{ \App\Support\Cms::visibleHeading($page['title']) }}</h1>
    </div>
</section>
<section class="section-y bg-white">
    <div class="container-naas max-w-3xl">
        @include('partials.seo-answer', ['answer' => $page['direct_answer'], 'updatedAt' => $updatedAt])

        @if (! empty($page['disclaimer']))
            <p class="mt-6 border border-ink/10 bg-paper px-4 py-3 text-xs text-ink/70">{{ $page['disclaimer'] }}</p>
        @endif

        @foreach ($page['sections'] ?? [] as $section)
            <h2 class="mt-12 heading-md">{{ $section['h'] }}</h2>
            <p class="mt-4 prose-naas text-base sm:text-lg">{{ $section['p'] }}</p>
        @endforeach

        @if (! empty($page['milestones']))
            <h2 class="mt-12 heading-md">Illustrative stage pattern</h2>
            <div class="mt-6 space-y-3">
                @foreach ($page['milestones'] as $m)
                    <article class="border border-ink/10 p-5">
                        <div class="flex flex-wrap items-baseline justify-between gap-2">
                            <h3 class="font-display text-lg font-bold"><span class="text-accent-ink">{{ $m['code'] }}</span> {{ $m['title'] }}</h3>
                            <p class="text-sm font-semibold">{{ $m['share'] }} <span class="font-normal text-ink/70">{{ $m['share_note'] ?? '' }}</span></p>
                        </div>
                        <p class="mt-2 text-sm text-ink/75">{{ $m['covers'] }}</p>
                        @if (! empty($m['client_check']))
                            <p class="mt-2 text-xs text-ink/70">Client check: {{ $m['client_check'] }}</p>
                        @endif
                    </article>
                @endforeach
            </div>
            @if (! empty($page['share_total']))
                <p class="mt-4 text-sm font-semibold">Total (illustrative): {{ $page['share_total'] }}</p>
            @endif
        @else
            <h2 class="mt-12 heading-md">Aligned to process stages</h2>
            <ul class="mt-6 space-y-2">
                @foreach ($steps as $step)
                    <li class="border border-ink/10 px-4 py-3 text-sm"><span class="font-semibold text-accent-ink">{{ $step['num'] }}</span> {{ $step['title'] }}</li>
                @endforeach
            </ul>
        @endif

        <h2 class="mt-12 heading-md">FAQs</h2>
        @include('partials.faq', ['faqs' => $page['faqs']])
        <a href="{{ route('portal') }}" class="btn-primary mt-10 inline-flex">Client Portal overview</a>
    </div>
</section>
@endsection

@push('head')
@include('partials.schema-faq', ['faqs' => $page['faqs']])
@endpush
