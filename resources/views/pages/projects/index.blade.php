@extends('layouts.app')

@section('title', 'Selected Works | NAAS Developers')
@section('meta_description', 'Browse NAAS Developers selected residential and commercial projects across Islamabad, Rawalpindi, TopCity-1, Bahria, DHA and more.')

@section('content')
<section class="hero-stage">
    <div class="absolute inset-0 -z-10 hero-atmosphere"></div>
    <div class="container-naas py-20 sm:py-28">
        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-accent">Portfolio</p>
        <h1 class="mt-4 heading-xl text-paper">Selected Works</h1>
        <p class="mt-4 max-w-2xl text-mist/85">Residential and commercial projects from the NAAS Developers portfolio.</p>
    </div>
</section>

<section class="section-y bg-white">
    <div class="container-naas">
        <div class="flex flex-wrap gap-2" role="group" aria-label="Filter projects">
            @foreach ([
                '' => 'All ('.$counts['all'].')',
                'residential' => 'Residential ('.$counts['residential'].')',
                'commercial' => 'Commercial ('.$counts['commercial'].')',
            ] as $value => $label)
                <a
                    href="{{ route('projects.index', array_filter(['type' => $value ?: null])) }}"
                    class="rounded-sm border px-4 py-2 text-sm font-medium transition {{ ($type ?: '') === $value ? 'border-accent bg-accent/15 text-ink' : 'border-ink/15 text-ink/70 hover:border-accent' }}"
                >{{ $label }}</a>
            @endforeach
        </div>

        <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($projects as $project)
                <a href="{{ route('projects.show', $project) }}" class="group overflow-hidden border border-ink/10 bg-paper transition hover:border-accent">
                    <div class="flex h-44 items-end bg-ink-soft p-5">
                        <span class="rounded-sm bg-accent/20 px-2 py-1 text-xs font-semibold uppercase tracking-wider text-accent">{{ $project->typeLabel() }}</span>
                    </div>
                    <div class="bg-white p-5">
                        <h2 class="font-display text-xl font-bold group-hover:text-accent-deep">{{ $project->title }}</h2>
                        <p class="mt-2 text-sm text-ink/65">{{ $project->metaLine() }}</p>
                    </div>
                </a>
            @empty
                <p class="text-ink/60">No projects in this filter yet.</p>
            @endforelse
        </div>
    </div>
</section>
@endsection
