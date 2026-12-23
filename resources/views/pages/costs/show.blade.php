@extends('layouts.app')

@section('title', $size['title'].' | NAAS Developers')
@section('meta_description', \Illuminate\Support\Str::limit($size['direct_answer'], 155))

@section('content')
<section class="hero-stage">
    <div class="absolute inset-0 -z-10 hero-atmosphere"></div>
    <div class="container-naas py-20 sm:py-28">
        <nav class="text-xs text-mist/70" aria-label="Breadcrumb">
            <a href="{{ route('costs.index') }}" class="hover:text-accent">Construction cost</a>
            <span class="mx-2">/</span>
            <span class="text-mist">{{ $size['name'] }}</span>
        </nav>
        <h1 class="mt-6 heading-xl max-w-3xl text-paper">{{ $size['h1'] ?? \App\Support\Cms::visibleHeading($size['title']) }}</h1>
    </div>
</section>

<section class="section-y bg-white">
    <div class="container-naas grid gap-12 lg:grid-cols-[1.15fr_0.85fr]">
        <div>
            @include('partials.seo-answer', ['answer' => $size['direct_answer'], 'updatedAt' => $updatedAt])
            @foreach ($size['sections'] as $section)
                <h2 class="mt-12 heading-md">{{ $section['h'] }}</h2>
                <p class="mt-4 prose-naas text-base sm:text-lg">{{ $section['p'] }}</p>
            @endforeach

            <h2 class="mt-12 heading-md">Indicative cost bands (construction only)</h2>
            <div class="mt-6 overflow-x-auto border border-ink/10">
                <table class="w-full min-w-[480px] text-left text-sm">
                    <thead class="bg-ink text-paper">
                        <tr>
                            <th class="px-4 py-3">Tier</th>
                            <th class="px-4 py-3">Grey structure</th>
                            <th class="px-4 py-3">Turnkey</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($size['cost_bands'] as $tier => $band)
                            <tr class="border-t border-ink/10">
                                <td class="px-4 py-3 capitalize">{{ $tier }}</td>
                                <td class="px-4 py-3">{{ $band['grey'] }}</td>
                                <td class="px-4 py-3">{{ $band['turnkey'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if (! empty($bandBasis))
                <p class="mt-3 text-xs text-ink/70">{{ $bandBasis }}</p>
            @endif
            <p class="mt-2 text-xs text-ink/70">{{ $rates['disclaimer'] }} Typical covered area assumed ~{{ number_format($size['typical_covered_sqft_min']) }}–{{ number_format($size['typical_covered_sqft_max']) }} sq ft.</p>
            @if (! empty($size['measurement_note']))
                <p class="mt-2 text-xs text-ink/70">{{ $size['measurement_note'] }}</p>
            @endif

            <h2 class="mt-12 heading-md">FAQs</h2>
            @include('partials.faq', ['faqs' => $size['faqs']])
        </div>
        <aside class="space-y-4 lg:sticky lg:top-28 lg:self-start">
            <div class="border border-ink/10 bg-paper p-6">
                <h2 class="font-display text-xl font-bold">Calculate for your covered area</h2>
                <a href="{{ route('tools.cost') }}" class="btn-primary mt-5 w-full justify-center">Cost calculator</a>
                <a href="{{ route('tour') }}" class="btn-secondary mt-3 w-full justify-center">Schedule a tour</a>
            </div>
            @if (! empty($size['related_locations']))
                <div class="border border-ink/10 p-6">
                    <h3 class="font-display text-lg font-bold">Related locations</h3>
                    <ul class="mt-3 space-y-2">
                        @foreach ($size['related_locations'] as $loc)
                            <li><a class="text-sm link-accent" href="{{ route('locations.show', $loc) }}">{{ str_replace('-', ' ', ucwords($loc, '-')) }}</a></li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <div class="border border-ink/10 p-6">
                <h3 class="font-display text-lg font-bold">Other sizes</h3>
                <ul class="mt-3 space-y-2">
                    @foreach ($sizes as $slug => $other)
                        @if ($slug !== $size['slug'])
                            <li><a class="text-sm text-ink/75 hover:text-accent-ink" href="{{ route('costs.show', $slug) }}">{{ $other['name'] }}</a></li>
                        @endif
                    @endforeach
                </ul>
            </div>
        </aside>
    </div>
</section>
@endsection

@push('head')
@include('partials.schema-faq', ['faqs' => $size['faqs']])
@endpush
