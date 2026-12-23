@extends('layouts.app')

@section('title', 'Client Portal | Track Construction Milestones — NAAS Developers')
@section('meta_description', 'NAAS Client Portal on Remoff — progress photos, stage visibility and payment clarity for Islamabad construction clients. Login or become a client.')

@section('content')
<section class="hero-stage">
    <div class="absolute inset-0 -z-10 hero-atmosphere"></div>
    <div class="container-naas py-20 sm:py-28">
        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-accent">Transparency</p>
        <h1 class="mt-4 heading-xl max-w-3xl text-paper">{{ \App\Support\Cms::visibleHeading('Client Portal') }}</h1>
        <p class="mt-5 max-w-2xl text-lg text-mist/85">{{ \App\Support\Cms::leadCopy('Track milestones with clarity — so the home or commercial space you imagined is what you receive.') }}</p>
        <div class="mt-8 flex flex-wrap gap-3">
            <a href="{{ config('naas.portal_url') }}" class="btn-primary" target="_blank" rel="noopener noreferrer" data-ga-event="portal_login_click" data-ga-label="hero">Login to Client Portal</a>
            <a href="{{ route('tour') }}" class="btn-secondary">Become a client</a>
        </div>
    </div>
</section>

<section class="section-y bg-white">
    <div class="container-naas">
        <p class="eyebrow">What you can follow</p>
        <h2 class="mt-2 heading-lg">Built for clients who want fewer surprises</h2>
        <div class="mt-10 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($features as $item)
                <article class="border border-ink/10 bg-paper p-6">
                    <h3 class="font-display text-xl font-bold">{{ $item['title'] }}</h3>
                    <p class="mt-3 text-sm leading-relaxed text-ink/70">{{ $item['body'] }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>

<section class="section-y bg-paper">
    <div class="container-naas grid gap-10 lg:grid-cols-2 lg:items-center">
        <div>
            <p class="eyebrow">How access works</p>
            <h2 class="mt-2 heading-md">Three steps to portal visibility</h2>
            <div class="mt-8 space-y-5">
                @foreach ($steps as $step)
                    <div class="flex gap-4 border-b border-ink/10 pb-5">
                        <span class="font-display text-2xl font-bold text-accent-ink">{{ $step['num'] }}</span>
                        <div>
                            <h3 class="font-semibold">{{ $step['title'] }}</h3>
                            <p class="mt-1 text-sm text-ink/70">{{ $step['body'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        <div class="overflow-hidden border border-ink/10 bg-ink">
            <img src="{{ asset('images/portal-mock.svg') }}" alt="Illustrated preview of the NAAS Client Portal interface" class="w-full" loading="lazy">
            <div class="p-6">
                <a href="{{ config('naas.portal_url') }}" class="btn-primary" target="_blank" rel="noopener noreferrer">Open Remoff portal</a>
                <p class="mt-3 text-xs text-mist/70">Portal opens in a new tab. Credentials are issued to active clients after engagement.</p>
            </div>
        </div>
    </div>
</section>

<section class="section-y bg-white">
    <div class="container-naas max-w-3xl">
        <h2 class="heading-md">Portal FAQs</h2>
        @include('partials.faq', ['faqs' => $faqs])
    </div>
</section>

<section class="section-y bg-ink text-paper">
    <div class="container-naas flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="heading-md text-paper">Want portal-backed delivery on your next build?</h2>
            <p class="mt-2 text-mist/80">Schedule a tour or start an enquiry — we’ll explain how milestones work for your project type.</p>
        </div>
        <a href="{{ route('tour') }}" class="btn-primary">Schedule a tour</a>
    </div>
</section>
@endsection

@push('head')
@include('partials.schema-faq', ['faqs' => $faqs])
@endpush
