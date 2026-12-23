@extends('layouts.app')

@section('title', $service['title'].' in Islamabad | NAAS Developers')
@section('meta_description', $service['excerpt'].' NAAS Developers — call +92 345 2207866.')

@section('content')
<section class="hero-stage">
    <div class="absolute inset-0 -z-10 hero-atmosphere"></div>
    <div class="container-naas py-20 sm:py-28">
        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-accent">
            <a href="{{ route('services.index') }}" class="hover:text-paper">Services</a>
            <span class="mx-2 text-mist/70">/</span>
            {{ $service['title'] }}
        </p>
        <h1 class="mt-4 heading-xl max-w-3xl text-paper">{{ $service['h1'] ?? \App\Support\Cms::visibleHeading($service['title']) }}</h1>
        <p class="mt-5 max-w-2xl text-lg text-mist/85">{{ $service['excerpt'] }}</p>
        <div class="mt-8 flex flex-wrap gap-3">
            <a href="{{ route('tour', ['service' => $service['slug']]) }}" class="btn-primary">Schedule a tour</a>
            <a href="{{ route('contact.show', ['service' => $service['slug']]) }}" class="btn-secondary">Enquire</a>
        </div>
    </div>
</section>

<section class="border-b border-ink/10 bg-paper">
    <div class="container-naas grid gap-6 py-10 sm:grid-cols-2 lg:grid-cols-4">
        @foreach (($service['outcomes'] ?? ['Clarity before build', 'Documented scope', 'Dedicated supervision', 'Portal-ready milestones']) as $outcome)
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-accent-ink">Outcome</p>
                <p class="mt-2 font-display text-lg font-semibold text-ink">{{ $outcome }}</p>
            </div>
        @endforeach
    </div>
</section>

<section class="section-y bg-white">
    <div class="container-naas grid gap-12 lg:grid-cols-[1.15fr_0.85fr]">
        <div>
            @if (! empty($service['cover_path']))
                <img src="{{ str_starts_with($service['cover_path'], 'images/') ? asset($service['cover_path']) : asset('storage/'.$service['cover_path']) }}" alt="{{ $service['h1'] ?? $service['title'] }} by NAAS Developers" class="mb-10 aspect-[16/9] w-full object-cover">
            @endif
            @if (! empty($service['body']))
                <div class="prose-naas mb-10 whitespace-pre-line text-base leading-relaxed">{{ $service['body'] }}</div>
            @endif
            <h2 class="heading-md">Who it’s for</h2>
            <p class="mt-4 prose-naas text-base sm:text-lg">{{ $service['who'] }}</p>

            <h2 class="mt-12 heading-md">What’s included</h2>
            <ul class="mt-6 grid gap-3 sm:grid-cols-2">
                @foreach ($service['inclusions'] as $item)
                    <li class="flex gap-3 border border-ink/10 bg-paper px-4 py-3 text-sm">
                        <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-accent"></span>
                        {{ $item }}
                    </li>
                @endforeach
            </ul>

            @if (! empty($service['process_fit']))
                <div class="mt-10 border border-accent/30 bg-accent/10 p-6">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-accent-ink">Fits our process</p>
                    <p class="mt-2 font-display text-xl font-semibold text-ink">{{ $service['process_fit'] }}</p>
                    <a href="{{ route('process') }}" class="link-accent mt-4 inline-flex text-sm">View full 8-stage process</a>
                </div>
            @endif

            <h2 class="mt-12 heading-md">How engagement typically works</h2>
            <div class="mt-6 space-y-4">
                @foreach ([
                    ['Brief', 'We capture location, plot or property condition, budget band and priorities.'],
                    ['Scope', 'Inclusions, exclusions and estimated costs are documented before work expands.'],
                    ['Execute', 'Dedicated supervision and quality checks keep delivery aligned to the brief.'],
                    ['Visible progress', 'Active clients follow milestones through the Client Portal.'],
                ] as $i => $row)
                    <div class="grid gap-2 border-b border-ink/10 pb-4 sm:grid-cols-[8rem_1fr]">
                        <p class="text-sm font-semibold text-accent-ink">0{{ $i + 1 }} · {{ $row[0] }}</p>
                        <p class="text-sm text-ink/75">{{ $row[1] }}</p>
                    </div>
                @endforeach
            </div>

            <h2 class="mt-12 heading-md">FAQs</h2>
            @include('partials.faq', ['faqs' => $service['faqs']])

            @if (! empty($relatedProjects) && $relatedProjects->isNotEmpty())
                <h2 class="mt-12 heading-md">Related projects</h2>
                <div class="mt-6 grid gap-4 sm:grid-cols-3">
                    @foreach ($relatedProjects as $project)
                        <a href="{{ route('projects.show', $project) }}" class="border border-ink/10 transition hover:border-accent">
                            @if ($project->coverUrl())
                                <img src="{{ $project->coverUrl() }}" alt="{{ $project->title }}" class="aspect-[4/3] w-full object-cover" loading="lazy">
                            @endif
                            <div class="p-4">
                                <p class="text-xs uppercase tracking-wide text-accent-ink">{{ $project->typeLabel() }}</p>
                                <h3 class="mt-2 font-display font-bold">{{ $project->title }}</h3>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>

        <aside class="space-y-6 lg:sticky lg:top-28 lg:self-start">
            <div class="border border-ink/10 bg-ink p-6 text-paper">
                <h3 class="font-display text-xl font-bold">Enquire about {{ $service['title'] }}</h3>
                <p class="mt-3 text-sm text-mist/80">Tell us your society, plot size and timeline — we’ll outline the right starting point.</p>
                <a href="{{ route('tour', ['service' => $service['slug']]) }}" class="btn-primary mt-6 w-full">Schedule a tour</a>
                <a href="{{ route('contact.show', ['service' => $service['slug']]) }}" class="btn-secondary mt-3 w-full">Contact form</a>
                <a href="{{ \App\Support\Naas::whatsappUrl('Hi NAAS, I’d like to know more about '.$service['title'].'.') }}" class="mt-4 block text-center text-sm text-accent hover:underline" target="_blank" rel="noopener noreferrer">WhatsApp</a>
            </div>
            <div class="border border-ink/10 bg-white p-6">
                <h3 class="font-display text-lg font-bold">Other services</h3>
                <ul class="mt-4 space-y-2 text-sm">
                    @foreach ($services as $slug => $other)
                        @if ($slug !== $service['slug'])
                            <li><a class="link-accent" href="{{ route('services.show', $slug) }}">{{ $other['title'] }}</a></li>
                        @endif
                    @endforeach
                </ul>
                <a href="{{ route('faqs') }}" class="link-accent mt-6 inline-flex text-sm">Browse all FAQs</a>
            </div>
        </aside>
    </div>
</section>
@endsection

@push('head')
@include('partials.schema-breadcrumb', [
    'items' => [
        ['name' => 'Home', 'url' => route('home')],
        ['name' => 'Services', 'url' => route('services.index')],
        ['name' => $service['title'], 'url' => route('services.show', $service['slug'])],
    ],
])
@include('partials.schema-faq', ['faqs' => $service['faqs'] ?? []])
@endpush
