@extends('layouts.app')

@section('title', $hub['title'].' | NAAS Developers')
@section('meta_description', 'House construction cost in Islamabad 2026 — grey structure, finishing and turnkey per sq ft ranges, plus 5 Marla to 4 Kanal guides. Indicative planning only.')

@section('content')
<section class="hero-stage">
    <div class="absolute inset-0 -z-10 hero-atmosphere"></div>
    <div class="container-naas py-20 sm:py-28">
        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-accent">Cost intelligence</p>
        <h1 class="mt-4 heading-xl max-w-3xl text-paper">{{ \App\Support\Cms::visibleHeading($hub['title']) }}</h1>
    </div>
</section>

<section class="section-y bg-white">
    <div class="container-naas max-w-3xl">
        @include('partials.seo-answer', ['answer' => $hub['direct_answer'], 'updatedAt' => $updatedAt])
        @foreach ($hub['sections'] as $section)
            <h2 class="mt-12 heading-md">{{ $section['h'] }}</h2>
            <p class="mt-4 prose-naas text-base sm:text-lg">{{ $section['p'] }}</p>
        @endforeach
    </div>
</section>

<section class="section-y bg-paper">
    <div class="container-naas">
        <h2 class="heading-md">2026 indicative rates (PKR / sq ft covered)</h2>
        <div class="mt-6 overflow-x-auto border border-ink/10 bg-white">
            <table class="w-full min-w-[640px] text-left text-sm">
                <thead class="bg-ink text-paper">
                    <tr>
                        <th class="px-4 py-3 font-semibold">Band</th>
                        <th class="px-4 py-3 font-semibold">Grey structure</th>
                        <th class="px-4 py-3 font-semibold">Finishing</th>
                        <th class="px-4 py-3 font-semibold">Turnkey (approx)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="border-t border-ink/10">
                        <td class="px-4 py-3">Standard</td>
                        <td class="px-4 py-3">{{ number_format($rates['grey_min']) }}–{{ number_format($rates['grey_max']) }}</td>
                        <td class="px-4 py-3">{{ number_format($rates['finish_standard_min']) }}–{{ number_format($rates['finish_standard_max']) }}</td>
                        <td class="px-4 py-3">{{ number_format($rates['turnkey_standard_min']) }}–{{ number_format($rates['turnkey_standard_max']) }}</td>
                    </tr>
                    <tr class="border-t border-ink/10">
                        <td class="px-4 py-3">Premium</td>
                        <td class="px-4 py-3">{{ number_format($rates['grey_min']) }}–{{ number_format($rates['grey_max']) }}</td>
                        <td class="px-4 py-3">{{ number_format($rates['finish_premium_min']) }}–{{ number_format($rates['finish_premium_max']) }}</td>
                        <td class="px-4 py-3">{{ number_format($rates['turnkey_premium_min']) }}–{{ number_format($rates['turnkey_premium_max']) }}</td>
                    </tr>
                    <tr class="border-t border-ink/10">
                        <td class="px-4 py-3">Luxury</td>
                        <td class="px-4 py-3">{{ number_format($rates['grey_min']) }}–{{ number_format($rates['grey_max']) }}</td>
                        <td class="px-4 py-3">{{ number_format($rates['finish_luxury_min']) }}–{{ number_format($rates['finish_luxury_max']) }}</td>
                        <td class="px-4 py-3">{{ number_format($rates['turnkey_luxury_min']) }}–{{ number_format($rates['turnkey_luxury_max']) }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <p class="mt-4 text-xs text-ink/70">{{ $rates['disclaimer'] }}</p>
    </div>
</section>

<section class="section-y bg-white">
    <div class="container-naas">
        <h2 class="heading-md">Cost by plot size</h2>
        <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($plotSizes as $slug => $size)
                <a href="{{ route('costs.show', $slug) }}" class="border border-ink/10 p-6 transition hover:border-accent">
                    <h3 class="font-display text-xl font-bold">{{ $size['name'] }}</h3>
                    <p class="mt-2 text-sm text-ink/70">Covered ~{{ number_format($size['typical_covered_sqft_min']) }}–{{ number_format($size['typical_covered_sqft_max']) }} sq ft</p>
                    <span class="link-accent mt-4 inline-flex text-sm">Open guide</span>
                </a>
            @endforeach
        </div>
        <div class="mt-10 flex flex-wrap gap-3">
            <a href="{{ route('tools.cost') }}" class="btn-primary">Open calculator</a>
            <a href="{{ route('tour') }}" class="btn-secondary">Schedule a tour</a>
        </div>
    </div>
</section>

<section class="section-y bg-paper">
    <div class="container-naas max-w-3xl">
        <h2 class="heading-md">Cost FAQs</h2>
        @include('partials.faq', ['faqs' => $hub['faqs']])
    </div>
</section>
@endsection

@push('head')
@include('partials.schema-faq', ['faqs' => $hub['faqs']])
@endpush
