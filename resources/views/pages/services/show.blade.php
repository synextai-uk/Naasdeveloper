@extends('layouts.app')

@section('title', $service['title'].' | NAAS Developers')
@section('meta_description', $service['excerpt'])

@section('content')
<section class="hero-stage">
    <div class="absolute inset-0 -z-10 hero-atmosphere"></div>
    <div class="container-naas py-20 sm:py-28">
        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-accent">
            <a href="{{ route('services.index') }}" class="hover:text-paper">Services</a>
            <span class="mx-2 text-mist/40">/</span>
            {{ $service['title'] }}
        </p>
        <h1 class="mt-4 heading-xl max-w-3xl text-paper">{{ $service['title'] }}</h1>
        <p class="mt-5 max-w-2xl text-mist/85">{{ $service['excerpt'] }}</p>
        <div class="mt-8">
            <a href="{{ route('contact.show', ['service' => $service['slug']]) }}" class="btn-primary">Enquire about this service</a>
        </div>
    </div>
</section>

<section class="section-y bg-white">
    <div class="container-naas grid gap-12 lg:grid-cols-[1.1fr_0.9fr]">
        <div>
            <h2 class="heading-md">Who it’s for</h2>
            <p class="mt-4 prose-naas">{{ $service['who'] }}</p>

            <h2 class="mt-12 heading-md">What’s included</h2>
            <ul class="mt-6 grid gap-3 sm:grid-cols-2">
                @foreach ($service['inclusions'] as $item)
                    <li class="flex gap-3 border border-ink/10 bg-paper px-4 py-3 text-sm">
                        <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-accent"></span>
                        {{ $item }}
                    </li>
                @endforeach
            </ul>

            <h2 class="mt-12 heading-md">FAQs</h2>
            @include('partials.faq', ['faqs' => $service['faqs']])

            @if (! empty($relatedProjects) && $relatedProjects->isNotEmpty())
                <h2 class="mt-12 heading-md">Related projects</h2>
                <div class="mt-6 grid gap-4 sm:grid-cols-3">
                    @foreach ($relatedProjects as $project)
                        <a href="{{ route('projects.show', $project) }}" class="border border-ink/10 p-4 transition hover:border-accent">
                            <p class="text-xs uppercase tracking-wide text-accent-deep">{{ $project->typeLabel() }}</p>
                            <h3 class="mt-2 font-display font-bold">{{ $project->title }}</h3>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>

        <aside class="space-y-6">
            <div class="border border-ink/10 bg-paper p-6">
                <h3 class="font-display text-lg font-bold">Next step</h3>
                <p class="mt-3 text-sm text-ink/70">Share your location and required services — we’ll outline a clear path forward.</p>
                <a href="{{ route('contact.show', ['service' => $service['slug']]) }}" class="btn-ink mt-6 w-full">Contact NAAS</a>
                <a href="{{ \App\Support\Naas::whatsappUrl('Hi NAAS, I’d like to know more about '.$service['title'].'.') }}" class="btn-ghost mt-3 w-full" target="_blank" rel="noopener noreferrer">WhatsApp</a>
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
                <a href="{{ route('process') }}" class="link-accent mt-6 inline-flex text-sm">See our process</a>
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
