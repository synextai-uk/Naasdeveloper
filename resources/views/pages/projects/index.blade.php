@extends('layouts.app')

@section('title', 'Selected Works | NAAS Developers')
@section('meta_description', 'Browse NAAS Developers selected residential and commercial projects across Islamabad, Rawalpindi, TopCity-1, Bahria, DHA and more.')

@section('content')
<section class="hero-stage">
    <div class="absolute inset-0 -z-10 hero-atmosphere"></div>
    <div class="absolute inset-0 -z-10 hero-grid opacity-60" aria-hidden="true"></div>
    <div class="container-naas py-20 sm:py-28">
        <p class="text-[0.7rem] font-semibold uppercase tracking-[0.22em] text-accent">Portfolio</p>
        <div class="rule-accent mt-5"></div>
        <h1 class="mt-6 heading-xl text-paper">Selected Works</h1>
        <p class="mt-5 max-w-xl text-base leading-relaxed text-mist/80">Residential and commercial projects from the NAAS Developers portfolio.</p>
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
                    @include('partials.project-cover', ['project' => $project, 'height' => 'h-56'])
                    <div class="p-6">
                        <p class="text-[0.65rem] font-semibold uppercase tracking-[0.16em] text-accent-deep">{{ $project->typeLabel() }}</p>
                        <h2 class="mt-2 font-display text-xl font-bold tracking-tight transition group-hover:text-accent-deep">{{ $project->title }}</h2>
                        <p class="mt-2 text-sm text-ink/60">{{ $project->metaLine() }}</p>
                    </div>
                </a>
            @empty
                <p class="text-ink/60">No projects in this filter yet.</p>
            @endforelse
        </div>
    </div>
</section>
@endsection
