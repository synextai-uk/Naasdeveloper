@extends('layouts.app')

@section('title', $item['title'].' | NAAS Developers')
@section('meta_description', \Illuminate\Support\Str::limit($item['direct_answer'], 155))

@section('content')
<section class="hero-stage">
    <div class="absolute inset-0 -z-10 hero-atmosphere"></div>
    <div class="container-naas py-20 sm:py-28">
        <nav class="text-xs text-mist/70"><a href="{{ route('checklists.index') }}" class="hover:text-accent">Checklists</a></nav>
        <h1 class="mt-6 heading-xl max-w-3xl text-paper">{{ $item['h1'] ?? \App\Support\Cms::visibleHeading($item['title']) }}</h1>
    </div>
</section>
<section class="section-y bg-white">
    <div class="container-naas max-w-3xl">
        @include('partials.seo-answer', ['answer' => $item['direct_answer'], 'updatedAt' => $updatedAt])

        @foreach ($item['sections'] ?? [] as $section)
            <h2 class="mt-12 heading-md">{{ $section['h'] }}</h2>
            <p class="mt-4 prose-naas text-base sm:text-lg">{{ $section['p'] }}</p>
        @endforeach

        <ol class="mt-10 space-y-3">
            @foreach ($item['items'] as $i => $line)
                @php
                    $num = is_array($line) ? ($line['n'] ?? ($i + 1)) : ($i + 1);
                    $title = is_array($line) ? ($line['title'] ?? '') : $line;
                    $detail = is_array($line) ? ($line['detail'] ?? null) : null;
                @endphp
                <li class="flex gap-4 border border-ink/10 bg-paper px-4 py-4 text-sm">
                    <span class="font-display text-lg font-bold text-accent-ink">{{ str_pad((string) $num, 2, '0', STR_PAD_LEFT) }}</span>
                    <div class="pt-0.5">
                        <p class="font-semibold text-ink">{{ $title }}</p>
                        @if ($detail)
                            <p class="mt-1 text-ink/70">{{ $detail }}</p>
                        @endif
                    </div>
                </li>
            @endforeach
        </ol>
        <h2 class="mt-14 heading-md">FAQs</h2>
        @include('partials.faq', ['faqs' => $item['faqs']])
        <a href="{{ route('tour') }}" class="btn-primary mt-10 inline-flex">Talk through your checklist</a>
    </div>
</section>
@endsection

@push('head')
@include('partials.schema-faq', ['faqs' => $item['faqs']])
@endpush
