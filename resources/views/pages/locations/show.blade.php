@extends('layouts.app')

@section('title', 'Construction in '.$area['name'].' | NAAS Developers')
@section('meta_description', 'Custom homes and commercial construction in '.$area['name'].'. '.$area['blurb'].' Call NAAS +92 345 2207866.')

@section('content')
<section class="hero-stage">
    <div class="absolute inset-0 -z-10 hero-atmosphere"></div>
    <div class="container-naas py-20 sm:py-28">
        <nav class="text-xs text-mist/70" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-accent">Home</a>
            <span class="mx-2">/</span>
            <a href="{{ route('locations.index') }}" class="hover:text-accent">Locations</a>
            <span class="mx-2">/</span>
            <span class="text-mist">{{ $area['name'] }}</span>
        </nav>
        <h1 class="mt-6 heading-xl max-w-3xl text-paper">{{ $area['h1'] ?? \App\Support\Cms::visibleHeading('Construction in '.$area['name']) }}</h1>
        <p class="mt-5 max-w-2xl text-lg text-mist/85">{{ $area['opening'] ?? $area['blurb'] }}</p>
        <div class="mt-8 flex flex-wrap gap-3">
            <a href="{{ route('tour', ['intent' => 'plot_visit']) }}" class="btn-primary">Schedule a site visit</a>
            <a href="{{ route('contact.show') }}" class="btn-secondary">Enquire about {{ $area['name'] }}</a>
        </div>
    </div>
</section>

<section class="section-y bg-white">
    <div class="container-naas grid gap-12 lg:grid-cols-[1.15fr_0.85fr]">
        <div>
            @if (! empty($area['direct_answer']))
                @include('partials.seo-answer', ['answer' => $area['direct_answer'], 'updatedAt' => $updatedAt ?? null])
            @endif

            <h2 class="mt-12 heading-md">What NAAS delivers here</h2>
            <p class="mt-4 prose-naas text-base sm:text-lg">
                {{ $area['body'] ?? ('In '.$area['name'].', we coordinate architecture & planning, complete construction, interior finishing and renovation so society rules, lifestyle briefs and commercial operations stay aligned from drawings to handover.') }}
            </p>

            @if (! empty($area['cost_note']))
                <div class="mt-8 border border-ink/10 bg-paper p-5 text-sm text-ink/80">
                    <p class="font-semibold text-ink">Cost planning note</p>
                    <p class="mt-2">{{ $area['cost_note'] }}</p>
                    <a href="{{ route('costs.index') }}" class="link-accent mt-3 inline-flex text-sm">Open Islamabad cost hub</a>
                </div>
            @endif

            @if (! empty($area['decision_questions']))
                <h2 class="mt-12 heading-md">Questions to decide before drawings</h2>
                <ul class="mt-4 space-y-2">
                    @foreach ($area['decision_questions'] as $q)
                        <li class="border border-ink/10 px-4 py-3 text-sm">{{ $q }}</li>
                    @endforeach
                </ul>
            @endif

            @if (! empty($area['local_factors']))
                <h2 class="mt-12 heading-md">Local factors</h2>
                <ul class="mt-4 space-y-3">
                    @foreach ($area['local_factors'] as $factor)
                        <li class="border border-ink/10 p-4">
                            @if (is_array($factor))
                                <p class="text-sm font-semibold text-ink">{{ $factor['title'] ?? '' }}</p>
                                @if (! empty($factor['detail']))
                                    <p class="mt-2 text-sm leading-relaxed text-ink/70">{{ $factor['detail'] }}</p>
                                @endif
                            @else
                                <p class="text-xs font-medium uppercase tracking-wide">{{ $factor }}</p>
                            @endif
                        </li>
                    @endforeach
                </ul>
            @endif

            <h2 class="mt-12 heading-md">Services for this area</h2>
            <ul class="mt-6 grid gap-3 sm:grid-cols-2">
                @foreach ($services as $slug => $service)
                    <li>
                        <a href="{{ route('services.show', $slug) }}" class="flex h-full border border-ink/10 bg-paper px-4 py-4 text-sm font-medium transition hover:border-accent">
                            {{ $service['title'] }}
                        </a>
                    </li>
                @endforeach
            </ul>

            @if ($projects->isNotEmpty())
                <h2 class="mt-12 heading-md">Related projects</h2>
                <div class="mt-6 grid gap-4 sm:grid-cols-2">
                    @foreach ($projects as $project)
                        <a href="{{ route('projects.show', $project) }}" class="border border-ink/10 transition hover:border-accent">
                            @if ($project->coverUrl())
                                <img src="{{ $project->coverUrl() }}" alt="{{ $project->title }}" class="aspect-[16/10] w-full object-cover" loading="lazy">
                            @endif
                            <div class="p-4">
                                <h3 class="font-display text-lg font-bold">{{ $project->title }}</h3>
                                <p class="mt-1 text-sm text-ink/70">{{ $project->metaLine() }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif

            <h2 class="mt-12 heading-md">FAQs · {{ $area['name'] }}</h2>
            @include('partials.faq', ['faqs' => $faqs])
        </div>

        <aside class="space-y-4 lg:sticky lg:top-28 lg:self-start">
            <div class="border border-ink/10 bg-paper p-6">
                <h2 class="font-display text-xl font-bold">Start in {{ $area['name'] }}</h2>
                <p class="mt-3 text-sm text-ink/70">Share plot size, facing and priorities — we’ll outline the right service mix.</p>
                <a href="{{ route('tour') }}" class="btn-primary mt-6 w-full justify-center">Schedule a tour</a>
                <a href="{{ \App\Support\Naas::whatsappUrl('Hi NAAS, I’m planning a project in '.$area['name'].'.') }}" class="btn-secondary mt-3 w-full justify-center" target="_blank" rel="noopener noreferrer">WhatsApp</a>
            </div>
            <div class="border border-ink/10 p-6">
                <h3 class="font-display text-lg font-bold">Other areas</h3>
                <ul class="mt-4 space-y-2">
                    @foreach ($areas as $other)
                        @if ($other['slug'] !== $area['slug'])
                            <li>
                                <a href="{{ route('locations.show', $other['slug']) }}" class="text-sm text-ink/75 hover:text-accent-ink">{{ $other['name'] }}</a>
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
@include('partials.schema-faq', ['faqs' => $faqs])
@include('partials.schema-breadcrumb', [
    'items' => [
        ['name' => 'Home', 'url' => route('home')],
        ['name' => 'Locations', 'url' => route('locations.index')],
        ['name' => $area['name'], 'url' => route('locations.show', $area['slug'])],
    ],
])
@endpush
