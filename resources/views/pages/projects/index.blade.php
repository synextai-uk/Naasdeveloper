@extends('layouts.app')

@section('title', 'Selected Works | NAAS Developers Islamabad')
@section('meta_description', 'Browse NAAS Developers selected residential and commercial projects across Islamabad, Rawalpindi, TopCity-1, Bahria, DHA, Eighteen and Murree corridor.')

@section('content')
@include('partials.blueprint-filter')
<section class="hero-stage">
    <div class="absolute inset-0 -z-10 hero-atmosphere"></div>
    <div class="absolute inset-0 -z-10 hero-grid opacity-60" aria-hidden="true"></div>
    <div class="container-naas py-20 sm:py-28">
        <p class="text-[0.7rem] font-semibold uppercase tracking-[0.22em] text-accent">Portfolio</p>
        <div class="rule-accent mt-5"></div>
        <h1 class="mt-6 heading-xl text-paper">{{ \App\Support\Cms::visibleHeading('Selected Works') }}</h1>
        <p class="mt-5 max-w-xl text-base leading-relaxed text-mist/80">{{ \App\Support\Cms::leadCopy('Residential villas and commercial landmarks from the NAAS Developers portfolio — architecture, construction and finishing coordinated under one team.') }}</p>
        <div class="mt-8 flex flex-wrap gap-3">
            <a href="{{ route('tour') }}" class="btn-primary">Schedule a tour</a>
            <a href="{{ route('locations.index') }}" class="btn-secondary">Browse by location</a>
        </div>
    </div>
</section>

<section class="section-y bg-stone">
    <div class="container-naas">
        <div class="flex flex-wrap gap-0 border-b border-ink/15" role="group" aria-label="Filter projects">
            @foreach ([
                '' => 'All ('.$counts['all'].')',
                'residential' => 'Residential ('.$counts['residential'].')',
                'commercial' => 'Commercial ('.$counts['commercial'].')',
            ] as $value => $label)
                <a
                    href="{{ route('projects.index', array_filter(['type' => $value ?: null])) }}"
                    class="border-b-2 px-5 py-3 text-xs font-semibold uppercase tracking-[0.14em] transition {{ ($type ?: '') === $value ? 'border-accent text-ink' : 'border-transparent text-ink/50 hover:text-ink' }}"
                >{{ $label }}</a>
            @endforeach
        </div>

        <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($projects as $project)
                <a href="{{ route('projects.show', $project) }}" class="group block overflow-hidden border border-ink/10 bg-stone transition duration-300 hover:border-ink/25" data-ga-event="select_project" data-ga-label="{{ $project->slug }}">
                    @include('partials.project-cover', ['project' => $project, 'height' => 'h-[380px]', 'blueprint' => true])
                    <div class="p-6">
                        <p class="text-[0.65rem] font-semibold uppercase tracking-[0.16em] text-accent-deep">{{ $project->typeLabel() }}</p>
                        <h2 class="mt-2 font-display text-xl font-bold tracking-tight transition group-hover:text-accent-deep">{{ $project->title }}</h2>
                        <p class="mt-2 text-sm text-ink/60">{{ $project->metaLine() }}</p>
                        <span class="link-accent mt-4 inline-flex text-sm opacity-0 transition group-hover:opacity-100">View project</span>
                    </div>
                </a>
            @empty
                <p class="text-ink/60">No projects in this filter yet.</p>
            @endforelse
        </div>
    </div>
</section>

<section class="section-y bg-white">
    <div class="container-naas grid gap-10 lg:grid-cols-2">
        <div>
            <h2 class="heading-md">Building something similar?</h2>
            <p class="mt-3 text-ink/70">Share your society and plot size — we’ll outline architecture, turnkey or finishing options and how Client Portal tracking works on active projects.</p>
            <div class="mt-6 flex flex-wrap gap-3">
                <a href="{{ route('tour') }}" class="btn-ink">Schedule a tour</a>
                <a href="{{ route('why') }}" class="btn-secondary">Why NAAS</a>
            </div>
        </div>
        <div class="max-w-xl">
            <h2 class="heading-md">Portfolio FAQs</h2>
            @include('partials.faq', ['faqs' => \App\Support\Cms::currentFaqs(array_slice(config('naas_content.global_faqs'), 0, 5))])
        </div>
    </div>
</section>
@endsection
