@extends('layouts.app')

@section('title', 'Construction Resources & Tools | NAAS Developers Islamabad')
@section('meta_description', 'Islamabad construction cost guides, calculators, comparisons, checklists and glossary — SEO/GEO/AEO resources from NAAS Developers. Updated '.$updatedAt.'.')

@section('content')
<section class="hero-stage">
    <div class="absolute inset-0 -z-10 hero-atmosphere"></div>
    <div class="container-naas py-20 sm:py-28">
        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-accent">SEO · GEO · AEO library</p>
        <h1 class="mt-4 heading-xl max-w-3xl text-paper">{{ $hub['title'] }}</h1>
        <p class="mt-5 max-w-2xl text-lg text-mist/85">{{ $hub['direct_answer'] }}</p>
    </div>
</section>

<section class="section-y bg-white">
    <div class="container-naas space-y-12">
        @foreach ($hub['categories'] as $cat)
            <div>
                <h2 class="heading-md">{{ $cat['title'] }}</h2>
                <ul class="mt-6 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($cat['links'] as $link)
                        <li>
                            <a href="{{ url($link['url']) }}" class="flex h-full border border-ink/10 px-4 py-4 text-sm font-medium transition hover:border-accent">{{ $link['label'] }}</a>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endforeach
    </div>
</section>
@endsection
