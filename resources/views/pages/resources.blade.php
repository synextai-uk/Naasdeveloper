@extends('layouts.app')

@section('title', 'Construction Resources & Tools | NAAS Developers Islamabad')
@section('meta_description', 'Islamabad construction cost guides, calculators, comparisons, checklists and glossary — SEO/GEO/AEO resources from NAAS Developers. Updated '.$updatedAt.'.')

@section('content')
<section class="hero-stage">
    <div class="absolute inset-0 -z-10 hero-atmosphere"></div>
    <div class="container-naas py-20 sm:py-28">
        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-accent">SEO · GEO · AEO library</p>
        <h1 class="mt-4 heading-xl max-w-3xl text-paper">{{ \App\Support\Cms::visibleHeading($hub['title']) }}</h1>
        <p class="mt-5 max-w-2xl text-lg text-mist/85">{{ \App\Support\Cms::leadCopy($hub['direct_answer']) }}</p>
    </div>
</section>

<section class="section-y bg-white">
    <div class="container-naas space-y-12">
        @foreach ($hub['sections'] ?? [] as $section)
            <div class="max-w-3xl {{ $loop->first ? '' : 'mt-10' }}">
                <h2 class="heading-md">{{ $section['h'] }}</h2>
                <p class="mt-3 text-ink/75">{{ $section['p'] }}</p>
            </div>
        @endforeach

        @foreach ($hub['categories'] as $cat)
            <div class="mt-14">
                <h2 class="heading-md">{{ $cat['title'] }}</h2>
                @if (! empty($cat['intro']))
                    <p class="mt-2 max-w-2xl text-sm text-ink/65">{{ $cat['intro'] }}</p>
                @endif
                <ul class="mt-6 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($cat['links'] as $link)
                        <li>
                            <a href="{{ url($link['url']) }}" class="flex h-full flex-col border border-ink/10 px-4 py-4 text-sm transition hover:border-accent">
                                <span class="font-medium">{{ $link['label'] }}</span>
                                @if (! empty($link['note']))
                                    <span class="mt-1 text-xs text-ink/55">{{ $link['note'] }}</span>
                                @endif
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endforeach
    </div>
</section>
@include('partials.cms-faqs')
@endsection
