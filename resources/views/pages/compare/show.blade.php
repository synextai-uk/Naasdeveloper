@extends('layouts.app')

@section('title', $item['title'].' | NAAS Developers')
@section('meta_description', \Illuminate\Support\Str::limit($item['direct_answer'], 155))

@section('content')
<section class="hero-stage">
    <div class="absolute inset-0 -z-10 hero-atmosphere"></div>
    <div class="container-naas py-20 sm:py-28">
        <nav class="text-xs text-mist/70"><a href="{{ route('compare.index') }}" class="hover:text-accent">Compare</a> <span class="mx-2">/</span> <span class="text-mist">Guide</span></nav>
        <h1 class="mt-6 heading-xl max-w-3xl text-paper">{{ $item['h1'] ?? \App\Support\Cms::visibleHeading($item['title']) }}</h1>
    </div>
</section>
<section class="section-y bg-white">
    <div class="container-naas max-w-4xl">
        @include('partials.seo-answer', ['answer' => $item['direct_answer'], 'updatedAt' => $updatedAt])

        @if (! empty($item['table']['rows']))
            <div class="mt-10 overflow-x-auto border border-ink/10">
                <table class="w-full min-w-[560px] text-left text-sm">
                    <thead class="bg-ink text-paper">
                        <tr>
                            @foreach (($item['table']['headers'] ?? ['Criteria', 'Option A', 'Option B']) as $header)
                                <th class="px-4 py-3">{{ $header }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($item['table']['rows'] as $row)
                            <tr class="border-t border-ink/10">
                                @foreach ($row as $i => $cell)
                                    <td class="px-4 py-3 {{ $i === 0 ? 'font-medium' : '' }}">{{ $cell }}</td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @elseif (! empty($item['rows']))
            <div class="mt-10 overflow-x-auto border border-ink/10">
                <table class="w-full min-w-[560px] text-left text-sm">
                    <thead class="bg-ink text-paper">
                        <tr>
                            <th class="px-4 py-3">Criteria</th>
                            <th class="px-4 py-3">{{ $item['left'] ?? 'Option A' }}</th>
                            <th class="px-4 py-3">{{ $item['right'] ?? 'Option B' }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($item['rows'] as $row)
                            <tr class="border-t border-ink/10">
                                <td class="px-4 py-3 font-medium">{{ $row[0] }}</td>
                                <td class="px-4 py-3">{{ $row[1] }}</td>
                                <td class="px-4 py-3">{{ $row[2] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        @foreach ($item['sections'] ?? [] as $section)
            <h2 class="mt-12 heading-md">{{ $section['h'] }}</h2>
            <p class="mt-4 prose-naas text-base sm:text-lg">{{ $section['p'] }}</p>
        @endforeach
        <h2 class="mt-12 heading-md">FAQs</h2>
        @include('partials.faq', ['faqs' => $item['faqs']])
        <div class="mt-10 flex flex-wrap gap-3">
            <a href="{{ route('tour') }}" class="btn-primary">Schedule a tour</a>
            <a href="{{ route('compare.index') }}" class="btn-secondary">All comparisons</a>
        </div>
    </div>
</section>
@endsection

@push('head')
@include('partials.schema-faq', ['faqs' => $item['faqs']])
@endpush
