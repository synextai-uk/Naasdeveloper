@extends('layouts.app')

@section('title', $page['title'].' | NAAS Developers')
@section('meta_description', \Illuminate\Support\Str::limit($page['direct_answer'], 155))

@section('content')
<section class="hero-stage">
    <div class="absolute inset-0 -z-10 hero-atmosphere"></div>
    <div class="container-naas py-20 sm:py-28">
        <h1 class="heading-xl max-w-3xl text-paper">{{ \App\Support\Cms::visibleHeading($page['title']) }}</h1>
    </div>
</section>
<section class="section-y bg-white">
    <div class="container-naas max-w-3xl">
        @include('partials.seo-answer', ['answer' => $page['direct_answer'], 'updatedAt' => $updatedAt])
        @foreach ($page['sections'] as $section)
            <h2 class="mt-12 heading-md">{{ $section['h'] }}</h2>
            <p class="mt-4 prose-naas text-base sm:text-lg">{{ $section['p'] }}</p>
        @endforeach
        <h2 class="mt-12 heading-md">FAQs</h2>
        @include('partials.faq', ['faqs' => $page['faqs']])
    </div>
</section>
@endsection

@push('head')
@include('partials.schema-faq', ['faqs' => $page['faqs']])
@endpush
