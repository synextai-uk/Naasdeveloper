@extends('layouts.app')

@section('title', $project->seo_title ?: ($project->title.' | NAAS Developers'))
@section('meta_description', $project->seo_description ?: $project->summary)

@section('content')
<section class="hero-stage">
    <div class="absolute inset-0 -z-10 hero-atmosphere"></div>
    <div class="container-naas py-20 sm:py-28">
        <nav class="text-xs text-mist/70" aria-label="Breadcrumb">
            <a href="{{ route('projects.index') }}" class="hover:text-accent">Projects</a>
            <span class="mx-2">/</span>
            <span class="text-mist">{{ $project->title }}</span>
        </nav>
        <p class="mt-6 inline-flex rounded-sm bg-accent/20 px-2 py-1 text-xs font-semibold uppercase tracking-wider text-accent">{{ $project->typeLabel() }}</p>
        <h1 class="mt-4 heading-xl max-w-3xl text-paper">{{ $project->title }}</h1>
        <p class="mt-4 text-mist/85">{{ $project->metaLine() }}</p>
    </div>
</section>

<section class="section-y bg-white">
    <div class="container-naas grid gap-12 lg:grid-cols-[1.2fr_0.8fr]">
        <div>
            @if ($project->coverUrl())
                <img src="{{ $project->coverUrl() }}" alt="{{ $project->title }}" class="w-full border border-ink/10 object-cover" loading="lazy">
            @elseif ($project->is_placeholder_media)
                <div class="relative flex min-h-56 items-end border border-ink/10 bg-ink-soft p-6">
                    <img src="{{ asset('images/project-placeholder.svg') }}" alt="" class="absolute inset-0 h-full w-full object-cover opacity-50">
                    <p class="relative z-10 text-sm text-mist/85">Photography placeholder — upload cover &amp; gallery in admin</p>
                </div>
            @endif

            @if ($project->images->isNotEmpty())
                <div class="mt-4 grid gap-3 sm:grid-cols-2">
                    @foreach ($project->images as $image)
                        <img src="{{ asset('storage/'.$image->path) }}" alt="{{ $image->alt ?: $project->title }}" class="aspect-[4/3] w-full border border-ink/10 object-cover" loading="lazy">
                    @endforeach
                </div>
            @endif

            <h2 class="mt-10 heading-md">Overview</h2>
            <p class="mt-4 prose-naas">{{ $project->summary }}</p>
            @if ($project->body)
                <div class="prose-naas mt-6 whitespace-pre-line">{{ $project->body }}</div>
            @endif

            @if ($project->scope_tags)
                <div class="mt-8 flex flex-wrap gap-2">
                    @foreach ($project->scope_tags as $tag)
                        <span class="rounded-sm border border-ink/10 px-3 py-1 text-xs font-medium uppercase tracking-wide text-ink/70">{{ $tag }}</span>
                    @endforeach
                </div>
            @endif
        </div>

        <aside class="space-y-6">
            <div class="border border-ink/10 bg-paper p-6">
                <h3 class="font-display text-lg font-bold">Project facts</h3>
                <dl class="mt-4 space-y-3 text-sm">
                    <div class="flex justify-between gap-4"><dt class="text-ink/55">Type</dt><dd class="font-medium">{{ $project->typeLabel() }}</dd></div>
                    <div class="flex justify-between gap-4"><dt class="text-ink/55">Location</dt><dd class="font-medium text-right">{{ $project->location }}</dd></div>
                    @if ($project->size)
                        <div class="flex justify-between gap-4"><dt class="text-ink/55">Size</dt><dd class="font-medium">{{ $project->size }}</dd></div>
                    @endif
                </dl>
                <a href="{{ route('contact.show', ['type' => $project->type === 'commercial' ? 'commercial' : 'custom']) }}" class="btn-ink mt-6 w-full" data-ga-event="cta_contact" data-ga-label="project_similar">Start a similar project</a>
                <a href="{{ \App\Support\Naas::whatsappUrl('Hi NAAS, I’m interested in a project similar to '.$project->title.'.') }}" class="btn-ghost mt-3 w-full" target="_blank" rel="noopener noreferrer" data-ga-event="whatsapp_click" data-ga-label="project_{{ $project->slug }}">WhatsApp</a>
            </div>

            <div class="border border-ink/10 bg-white p-6">
                <h3 class="font-display text-lg font-bold">How we can help</h3>
                <ul class="mt-4 space-y-2 text-sm">
                    @foreach ($services as $slug => $service)
                        <li><a class="link-accent" href="{{ route('services.show', $slug) }}">{{ $service['title'] }}</a></li>
                    @endforeach
                </ul>
            </div>
        </aside>
    </div>
</section>

@if ($related->isNotEmpty())
<section class="section-y border-t border-ink/10 bg-paper">
    <div class="container-naas">
        <h2 class="heading-md">Related projects</h2>
        <div class="mt-8 grid gap-5 md:grid-cols-3">
            @foreach ($related as $item)
                <a href="{{ route('projects.show', $item) }}" class="border border-ink/10 bg-white p-5 transition hover:border-accent">
                    <p class="text-xs font-semibold uppercase tracking-wider text-accent-deep">{{ $item->typeLabel() }}</p>
                    <h3 class="mt-2 font-display text-lg font-bold">{{ $item->title }}</h3>
                    <p class="mt-2 text-sm text-ink/65">{{ $item->metaLine() }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection

@push('head')
@include('partials.schema-breadcrumb', [
    'items' => [
        ['name' => 'Home', 'url' => route('home')],
        ['name' => 'Projects', 'url' => route('projects.index')],
        ['name' => $project->title, 'url' => route('projects.show', $project)],
    ],
])
@endpush
