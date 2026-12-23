@extends('layouts.app')

@section('title', 'Islamabad Construction Cost Calculator (2026) | NAAS')
@section('meta_description', 'Estimate grey structure and turnkey construction cost in Islamabad using 2026 indicative per-sq-ft rates. Planning tool by NAAS Developers — not a quote.')

@section('content')
<section class="hero-stage">
    <div class="absolute inset-0 -z-10 hero-atmosphere"></div>
    <div class="container-naas py-20 sm:py-28">
        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-accent">Tool</p>
        <h1 class="mt-4 heading-xl max-w-3xl text-paper">{{ \App\Support\Cms::visibleHeading('Construction cost calculator') }}</h1>
        <p class="mt-5 max-w-2xl text-lg text-mist/85">{{ \App\Support\Cms::leadCopy('Islamabad & Rawalpindi indicative 2026 rates — adjust covered area and finish tier.') }}</p>
    </div>
</section>

<section class="section-y bg-white">
    <div class="container-naas grid gap-10 lg:grid-cols-[1.05fr_0.95fr]">
        <div>
            @include('partials.seo-answer', ['answer' => $directAnswer, 'updatedAt' => $updatedAt])

            <form class="mt-8 space-y-5 border border-ink/10 bg-paper p-6 sm:p-8" data-cost-calculator data-rates='@json($rates)'>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="label-naas" for="covered">Covered area (sq ft)</label>
                        <input id="covered" type="number" min="500" step="50" value="5000" class="input-naas" data-cost-covered>
                    </div>
                    <div>
                        <label class="label-naas" for="preset">Plot preset</label>
                        <select id="preset" class="input-naas" data-cost-preset>
                            <option value="">Custom</option>
                            @foreach ($plotSizes as $slug => $size)
                                <option value="{{ (int) (($size['typical_covered_sqft_min'] + $size['typical_covered_sqft_max']) / 2) }}">{{ $size['name'] }} (~mid covered)</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div>
                    <label class="label-naas" for="tier">Finish tier</label>
                    <select id="tier" class="input-naas" data-cost-tier>
                        <option value="standard">Standard</option>
                        <option value="premium" selected>Premium</option>
                        <option value="luxury">Luxury</option>
                    </select>
                </div>
                <button type="button" class="btn-primary" data-cost-run>Calculate planning range</button>
                <p class="text-xs text-ink/70">{{ $rates['disclaimer'] }}</p>
            </form>
        </div>

        <div class="border border-ink/10 bg-ink p-6 text-paper sm:p-8" data-cost-results aria-live="polite">
            <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-accent">Indicative result</p>
            <div class="mt-6 space-y-5">
                <div>
                    <p class="text-sm text-mist/70">Grey structure band</p>
                    <p class="mt-1 font-display text-2xl font-bold" data-out-grey>—</p>
                </div>
                <div>
                    <p class="text-sm text-mist/70">Finishing band</p>
                    <p class="mt-1 font-display text-2xl font-bold" data-out-finish>—</p>
                </div>
                <div>
                    <p class="text-sm text-mist/70">Turnkey (grey + finish) band</p>
                    <p class="mt-1 font-display text-3xl font-bold text-accent" data-out-turnkey>—</p>
                </div>
                <p class="text-xs text-mist/60" data-out-note></p>
            </div>
            <a href="{{ route('tour') }}" class="btn-primary mt-8 inline-flex">Get a scoped NAAS estimate</a>
        </div>
    </div>
</section>

<section class="section-y bg-paper">
    <div class="container-naas max-w-3xl">
        <h2 class="heading-md">Calculator FAQs</h2>
        @include('partials.faq', ['faqs' => $faqs])
        <div class="mt-8 flex flex-wrap gap-3">
            <a href="{{ route('costs.index') }}" class="btn-ink">Cost guides by plot size</a>
            <a href="{{ route('tools.timeline') }}" class="btn-secondary">Timeline estimator</a>
        </div>
    </div>
</section>
@endsection

@push('head')
@include('partials.schema-faq', ['faqs' => $faqs])
@endpush
