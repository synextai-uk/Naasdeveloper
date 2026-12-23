@extends('layouts.app')

@section('title', 'Plot Size Converter — Marla, Kanal, Sq Ft | NAAS')
@section('meta_description', 'Convert Marla, Kanal, square yards and square feet for Islamabad plot planning. Common 25 sq yd Marla convention.')

@section('content')
<section class="hero-stage">
    <div class="absolute inset-0 -z-10 hero-atmosphere"></div>
    <div class="container-naas py-20 sm:py-28">
        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-accent">Tool</p>
        <h1 class="mt-4 heading-xl max-w-3xl text-paper">{{ \App\Support\Cms::visibleHeading('Plot size converter') }}</h1>
        <p class="mt-5 max-w-2xl text-lg text-mist/85">{{ \App\Support\Cms::leadCopy('Uses the common Islamabad planning convention: 1 Marla = 25 sq yd (225 sq ft). Plot area ≠ covered area.') }}</p>
    </div>
</section>

<section class="section-y bg-white">
    <div class="container-naas grid gap-10 lg:grid-cols-2">
        <form class="space-y-4 border border-ink/10 bg-paper p-6 sm:p-8" data-plot-converter>
            <div>
                <label class="label-naas" for="unit">Input unit</label>
                <select id="unit" class="input-naas" data-plot-unit>
                    <option value="marla">Marla</option>
                    <option value="kanal">Kanal</option>
                    <option value="sqyd">Square yards</option>
                    <option value="sqft">Square feet</option>
                </select>
            </div>
            <div>
                <label class="label-naas" for="amount">Value</label>
                <input id="amount" type="number" min="0" step="0.01" value="1" class="input-naas" data-plot-amount>
            </div>
            <button type="button" class="btn-primary" data-plot-run>Convert</button>
        </form>
        <div class="border border-ink/10 p-6 sm:p-8" data-plot-out aria-live="polite">
            <dl class="space-y-4 text-sm">
                <div class="flex justify-between border-b border-ink/10 pb-3"><dt>Marla</dt><dd class="font-semibold" data-out-marla>—</dd></div>
                <div class="flex justify-between border-b border-ink/10 pb-3"><dt>Kanal</dt><dd class="font-semibold" data-out-kanal>—</dd></div>
                <div class="flex justify-between border-b border-ink/10 pb-3"><dt>Square yards</dt><dd class="font-semibold" data-out-sqyd>—</dd></div>
                <div class="flex justify-between"><dt>Square feet (plot)</dt><dd class="font-semibold" data-out-sqft>—</dd></div>
            </dl>
            <p class="mt-6 text-xs text-ink/55">Updated {{ $updatedAt }}. Confirm deed definitions if your society uses a different Marla.</p>
        </div>
    </div>
</section>

<section class="section-y bg-paper">
    <div class="container-naas max-w-3xl">
        <h2 class="heading-md">Converter FAQs</h2>
        @include('partials.faq', ['faqs' => $faqs])
        <a href="{{ route('tools.cost') }}" class="btn-ink mt-8 inline-flex">Open cost calculator</a>
    </div>
</section>
@endsection

@push('head')
@include('partials.schema-faq', ['faqs' => $faqs])
@endpush
