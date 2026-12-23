@extends('layouts.app')

@section('title', 'House Construction Timeline Estimator | Islamabad — NAAS')
@section('meta_description', 'Estimate design-to-handover timelines for Islamabad homes. Planning sketch by scale and finish — not a contractual programme. NAAS Developers.')

@section('content')
<section class="hero-stage">
    <div class="absolute inset-0 -z-10 hero-atmosphere"></div>
    <div class="container-naas py-20 sm:py-28">
        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-accent">Tool</p>
        <h1 class="mt-4 heading-xl max-w-3xl text-paper">{{ \App\Support\Cms::visibleHeading('Timeline estimator') }}</h1>
        <p class="mt-5 max-w-2xl text-lg text-mist/85">{{ \App\Support\Cms::leadCopy('Sketch months across consultation, design, approvals, structure and finishing.') }}</p>
    </div>
</section>

<section class="section-y bg-white">
    <div class="container-naas grid gap-10 lg:grid-cols-2">
        <form class="space-y-5 border border-ink/10 bg-paper p-6 sm:p-8" data-timeline-tool>
            <div>
                <label class="label-naas" for="scale">Project scale</label>
                <select id="scale" class="input-naas" data-tl-scale>
                    <option value="1.0">Compact (5–10 Marla)</option>
                    <option value="1.25" selected>Standard (1 Kanal)</option>
                    <option value="1.55">Large (2 Kanal)</option>
                    <option value="1.9">Estate (4 Kanal)</option>
                    <option value="1.35">Commercial mid-scale</option>
                </select>
            </div>
            <div>
                <label class="label-naas" for="finish">Finish intensity</label>
                <select id="finish" class="input-naas" data-tl-finish>
                    <option value="1.0">Standard</option>
                    <option value="1.15" selected>Premium</option>
                    <option value="1.35">Luxury</option>
                </select>
            </div>
            <label class="flex items-center gap-3 text-sm">
                <input type="checkbox" data-tl-basement class="mt-0.5"> Include basement factor
            </label>
            <button type="button" class="btn-primary" data-tl-run>Estimate timeline</button>
            <p class="text-xs text-ink/70">Updated {{ $updatedAt }} · Planning only — approvals and client decisions dominate real calendars.</p>
        </form>

        <div class="border border-ink/10 p-6 sm:p-8" data-tl-out aria-live="polite">
            <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-accent-ink">Indicative total</p>
            <p class="mt-3 font-display text-4xl font-bold" data-tl-total>—</p>
            <p class="mt-2 text-sm text-ink/70">months (range shown as mid estimate)</p>
            <ul class="mt-8 space-y-3 text-sm" data-tl-breakdown></ul>
            <a href="{{ route('process') }}" class="link-accent mt-8 inline-flex text-sm">See 8-stage process</a>
        </div>
    </div>
</section>

<section class="section-y bg-paper">
    <div class="container-naas">
        <h2 class="heading-md">NAAS process stages</h2>
        <div class="mt-6 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($stages as $step)
                <div class="border border-ink/10 bg-white p-4">
                    <p class="text-xs font-bold text-accent-ink">{{ $step['num'] }}</p>
                    <p class="mt-1 font-semibold">{{ $step['title'] }}</p>
                </div>
            @endforeach
        </div>
        <div class="mt-12 max-w-3xl">
            <h2 class="heading-md">Timeline FAQs</h2>
            @include('partials.faq', ['faqs' => $faqs])
        </div>
    </div>
</section>
@endsection

@push('head')
@include('partials.schema-faq', ['faqs' => $faqs])
@endpush
