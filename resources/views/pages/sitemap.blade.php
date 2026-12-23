@extends('layouts.app')

@section('title', 'Sitemap | NAAS Developers Islamabad')
@section('meta_description', 'Browse every public NAAS Developers page: services, projects, locations, construction cost guides, tools, FAQs and contact.')

@section('content')
<section class="hero-stage">
    <div class="absolute inset-0 -z-10 hero-atmosphere"></div>
    <div class="container-naas py-20 sm:py-28">
        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-accent">Site index</p>
        <h1 class="mt-4 heading-xl max-w-3xl text-paper">Sitemap</h1>
        <p class="mt-5 max-w-2xl text-lg text-mist/85">Every public page on naasdeveloperspk.com, grouped for people, search engines and answer engines.</p>
    </div>
</section>

<section class="section-y bg-white">
    <div class="container-naas">
        <nav class="mb-10 text-sm text-ink/70" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-accent-ink">Home</a>
            <span class="px-2">/</span>
            <span class="text-ink">Sitemap</span>
        </nav>

        <div class="grid gap-10 md:grid-cols-2 xl:grid-cols-3">
            @foreach ($groups as $group => $links)
                <div>
                    <h2 class="font-display text-xl font-semibold text-ink">{{ $group }}</h2>
                    <ul class="mt-4 space-y-2 text-sm">
                        @foreach ($links as $link)
                            <li>
                                <a href="{{ $link['loc'] }}" class="text-ink/75 hover:text-accent-ink">{{ $link['label'] }}</a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </div>

        <div class="mt-14 border border-ink/10 bg-paper p-6 sm:p-8">
            <h2 class="font-display text-2xl font-semibold text-ink">Machine-readable files</h2>
            <ul class="mt-4 space-y-2 text-sm text-ink/75">
                <li><a class="hover:text-accent-ink" href="{{ url('/sitemap.xml') }}">sitemap.xml</a></li>
                <li><a class="hover:text-accent-ink" href="{{ url('/llms.txt') }}">llms.txt</a></li>
                <li><a class="hover:text-accent-ink" href="{{ url('/llms-full.txt') }}">llms-full.txt</a></li>
                <li><a class="hover:text-accent-ink" href="{{ url('/robots.txt') }}">robots.txt</a></li>
            </ul>
        </div>
    </div>
</section>

@include('partials.schema-breadcrumb', [
    'items' => [
        ['name' => 'Home', 'url' => route('home')],
        ['name' => 'Sitemap', 'url' => route('sitemap.page')],
    ],
])
@endsection
