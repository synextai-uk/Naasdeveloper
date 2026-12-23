@extends('layouts.app')

@section('title', $project->seo_title ?: ($project->title.' | NAAS Developers'))
@section('meta_description', $project->seo_description ?: $project->summary)

@section('content')
<section class="hero-stage">
    <div class="absolute inset-0 -z-10 hero-atmosphere"></div>
    <div class="container-naas py-20 sm:py-28">
        <nav class="text-xs text-mist/70" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-accent">Home</a>
            <span class="mx-2">/</span>
            <a href="{{ route('projects.index') }}" class="hover:text-accent">Projects</a>
            <span class="mx-2">/</span>
            <span class="text-mist">{{ $project->title }}</span>
        </nav>
        <p class="mt-6 inline-flex rounded-sm bg-accent/20 px-2 py-1 text-xs font-semibold uppercase tracking-wider text-accent">{{ $project->typeLabel() }}</p>
        <h1 class="mt-4 heading-xl max-w-3xl text-paper">{{ $project->seoValue('h1', $project->title) }}</h1>
        <p class="mt-4 text-lg text-mist/85">{{ $project->metaLine() }}</p>
        <div class="mt-8 flex flex-wrap gap-3">
            <a href="{{ route('tour', ['type' => $project->type === 'commercial' ? 'commercial' : 'custom', 'intent' => $project->type === 'commercial' ? 'commercial_walkthrough' : 'plot_visit']) }}" class="btn-primary" data-ga-event="cta_tour" data-ga-label="project_{{ $project->slug }}">Schedule a tour</a>
            <a href="{{ \App\Support\Naas::whatsappUrl('Hi NAAS, I’m interested in a project similar to '.$project->title.'.') }}" class="btn-secondary" target="_blank" rel="noopener noreferrer">WhatsApp</a>
        </div>
    </div>
</section>

<section class="section-y bg-white">
    <div class="container-naas grid gap-12 lg:grid-cols-[1.25fr_0.75fr]">
        <div>
            @if ($project->coverUrl())
                <div class="overflow-hidden border border-ink/10">
                    <img src="{{ $project->coverUrl() }}" alt="{{ $project->title }}" class="aspect-[16/10] w-full object-cover" loading="eager">
                </div>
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

            <div class="mt-12 grid gap-4 sm:grid-cols-3">
                <div class="border border-ink/10 bg-paper p-5">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-accent-ink">Type</p>
                    <p class="mt-2 font-display text-xl font-semibold">{{ $project->typeLabel() }}</p>
                </div>
                <div class="border border-ink/10 bg-paper p-5">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-accent-ink">Location</p>
                    <p class="mt-2 font-display text-xl font-semibold">{{ $project->location }}</p>
                </div>
                <div class="border border-ink/10 bg-paper p-5">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-accent-ink">Scale</p>
                    <p class="mt-2 font-display text-xl font-semibold">{{ $project->size ?: 'Custom scope' }}</p>
                </div>
            </div>

            <h2 class="mt-12 heading-md">Project overview</h2>
            <p class="mt-4 prose-naas text-base sm:text-lg">{{ $project->summary }}</p>
            @if ($project->body)
                <div class="prose-naas mt-6 whitespace-pre-line text-base leading-relaxed">{{ $project->body }}</div>
            @endif

            @if ($project->scope_tags)
                <div class="mt-8 flex flex-wrap gap-2">
                    @foreach ($project->scope_tags as $tag)
                        <span class="border border-ink/10 px-3 py-1 text-xs font-medium uppercase tracking-wide text-ink/70">{{ $tag }}</span>
                    @endforeach
                </div>
            @endif

            <h2 class="mt-14 heading-md">Why clients choose NAAS for work like this</h2>
            <div class="mt-6 grid gap-4 sm:grid-cols-2">
                @foreach ($why as $pillar)
                    <article class="border border-ink/10 bg-paper p-5">
                        <h3 class="font-display text-lg font-bold">{{ $pillar['title'] }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-ink/70">{{ $pillar['body'] }}</p>
                    </article>
                @endforeach
            </div>

            <h2 class="mt-14 heading-md">Delivery pathway</h2>
            <ol class="mt-6 grid gap-3 sm:grid-cols-2">
                @foreach ([['Consultation & site read', 'Brief, plot and society context'], ['Design & scope', 'Layouts, specs and cost clarity'], ['Build & quality gates', 'Supervised stages + portal updates'], ['Finish & handover', 'Inspection against agreed standards']] as $i => $step)
                    <li class="flex gap-4 border border-ink/10 p-4">
                        <span class="font-display text-2xl font-bold text-accent-ink">0{{ $i + 1 }}</span>
                        <div>
                            <p class="font-semibold">{{ $step[0] }}</p>
                            <p class="mt-1 text-sm text-ink/70">{{ $step[1] }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>

            <h2 class="mt-14 heading-md">Frequently asked questions</h2>
            @include('partials.faq', ['faqs' => $faqs])
        </div>

        <aside class="space-y-6 lg:sticky lg:top-28 lg:self-start">
            <div class="border border-ink/10 bg-ink p-6 text-paper">
                <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-accent">Start a similar project</p>
                <h3 class="mt-3 font-display text-2xl font-bold">Discuss {{ $project->title }}</h3>
                <p class="mt-3 text-sm text-mist/80">Share your location, plot size and whether you need architecture, turnkey construction or finishing.</p>
                <a href="{{ route('tour', ['type' => $project->type === 'commercial' ? 'commercial' : 'custom']) }}" class="btn-primary mt-6 w-full">Schedule a tour</a>
                <a href="{{ route('contact.show', ['type' => $project->type === 'commercial' ? 'commercial' : 'custom']) }}" class="btn-secondary mt-3 w-full">Send enquiry</a>
                <a href="{{ \App\Support\Naas::whatsappUrl('Hi NAAS, I’m interested in a project similar to '.$project->title.'.') }}" class="mt-4 block text-center text-sm text-accent hover:underline" target="_blank" rel="noopener noreferrer">WhatsApp {{ config('naas.phone_display') }}</a>
            </div>

            <div class="border border-ink/10 bg-paper p-6">
                <h3 class="font-display text-lg font-bold">Project facts</h3>
                <dl class="mt-4 space-y-3 text-sm">
                    <div class="flex justify-between gap-4 border-b border-ink/10 pb-3"><dt class="text-ink/70">Developer</dt><dd class="font-medium">NAAS Developers</dd></div>
                    <div class="flex justify-between gap-4 border-b border-ink/10 pb-3"><dt class="text-ink/70">Type</dt><dd class="font-medium">{{ $project->typeLabel() }}</dd></div>
                    <div class="flex justify-between gap-4 border-b border-ink/10 pb-3"><dt class="text-ink/70">Location</dt><dd class="max-w-[60%] text-right font-medium">{{ $project->location }}</dd></div>
                    @if ($project->size)
                        <div class="flex justify-between gap-4"><dt class="text-ink/70">Size</dt><dd class="font-medium">{{ $project->size }}</dd></div>
                    @endif
                </dl>
            </div>

            <div class="border border-ink/10 bg-white p-6">
                <h3 class="font-display text-lg font-bold">Related services</h3>
                <ul class="mt-4 space-y-2 text-sm">
                    @foreach ($services as $slug => $service)
                        <li><a class="link-accent" href="{{ route('services.show', $slug) }}">{{ $service['title'] }}</a></li>
                    @endforeach
                </ul>
                <a href="{{ route('process') }}" class="link-accent mt-5 inline-flex text-sm">See 8-stage process</a>
                <a href="{{ route('portal') }}" class="link-accent mt-2 block text-sm">Client Portal</a>
            </div>
        </aside>
    </div>
</section>

@if ($related->isNotEmpty())
<section class="section-y border-t border-ink/10 bg-paper">
    <div class="container-naas">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <h2 class="heading-md">Related {{ $project->type }} projects</h2>
            <a href="{{ route('projects.index', ['type' => $project->type]) }}" class="btn-text">All {{ $project->type }} <span aria-hidden="true">→</span></a>
        </div>
        <div class="mt-8 grid gap-5 md:grid-cols-3">
            @foreach ($related as $item)
                <a href="{{ route('projects.show', $item) }}" class="group border border-ink/10 bg-white transition hover:border-accent">
                    <div class="aspect-[4/3] overflow-hidden bg-ink-soft">
                        @if ($item->coverUrl())
                            <img src="{{ $item->coverUrl() }}" alt="{{ $item->title }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-105" loading="lazy">
                        @endif
                    </div>
                    <div class="p-5">
                        <p class="text-xs font-semibold uppercase tracking-wider text-accent-ink">{{ $item->typeLabel() }}</p>
                        <h3 class="mt-2 font-display text-lg font-bold">{{ $item->title }}</h3>
                        <p class="mt-2 text-sm text-ink/70">{{ $item->metaLine() }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

<section class="section-y bg-ink text-paper">
    <div class="container-naas flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
        <div class="max-w-xl">
            <h2 class="heading-md text-paper">Ready for a home or commercial build like this?</h2>
            <p class="mt-3 text-mist/80">Book a consultation at Airport Business Centre, Top City-1 — or message us on WhatsApp.</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('tour') }}" class="btn-primary">Schedule a tour</a>
            <a href="{{ route('contact.show') }}" class="btn-secondary">Contact NAAS</a>
        </div>
    </div>
</section>
@endsection

@push('head')
@include('partials.schema-breadcrumb', [
    'items' => [
        ['name' => 'Home', 'url' => route('home')],
        ['name' => 'Projects', 'url' => route('projects.index')],
        ['name' => $project->title, 'url' => route('projects.show', $project)],
    ],
])
@include('partials.schema-faq', ['faqs' => $faqs])
@endpush
