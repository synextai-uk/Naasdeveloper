@extends('layouts.app')

@section('title', 'Construction Guides | Islamabad Building Advice — NAAS')
@section('meta_description', 'Expert guides on turnkey homes, grey structure vs finishing, Client Portal tracking, renovation and commercial construction in Islamabad from NAAS Developers.')

@section('content')
<section class="hero-stage">
    <div class="absolute inset-0 -z-10 hero-atmosphere"></div>
    <div class="container-naas py-20 sm:py-28">
        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-accent">SEO · AEO guides</p>
        <h1 class="mt-4 heading-xl max-w-3xl text-paper">{{ \App\Support\Cms::visibleHeading('Construction guides') }}</h1>
        <p class="mt-5 max-w-2xl text-lg text-mist/85">{{ \App\Support\Cms::leadCopy('Practical answers for clients researching how to build, finish or remodel in Islamabad — written for search, AI answers and real decisions.') }}</p>
    </div>
</section>

<section class="section-y bg-white">
    <div class="container-naas grid gap-5 md:grid-cols-2">
        @foreach ($guides as $slug => $guide)
            <a href="{{ route('guides.show', $slug) }}" class="border border-ink/10 p-7 transition hover:border-accent">
                <h2 class="font-display text-2xl font-bold">{{ $guide['title'] }}</h2>
                <p class="mt-3 text-sm leading-relaxed text-ink/70">{{ $guide['excerpt'] }}</p>
                <span class="link-accent mt-6 inline-flex text-sm">Read guide</span>
            </a>
        @endforeach
    </div>
</section>
@include('partials.cms-faqs')
@endsection
