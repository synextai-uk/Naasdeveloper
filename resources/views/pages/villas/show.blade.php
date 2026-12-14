@extends('layouts.app')

@section('title', $villa->seo_title ?: ($villa->title.' | NAAS Developers'))
@section('meta_description', $villa->seo_description ?: ($villa->summary ?: 'Designer villa by NAAS Developers'))

@section('content')
<section class="section-y bg-white">
    <div class="container-naas max-w-3xl">
        <h1 class="heading-lg">{{ $villa->title }}</h1>
        <p class="mt-3 text-ink/70">{{ collect([$villa->plot_size, $villa->location, $villa->beds ? $villa->beds.' beds' : null])->filter()->implode(' · ') }}</p>
        <p class="mt-6 prose-naas">{{ $villa->summary }}</p>
        <a href="{{ route('contact.show', ['type' => 'villa']) }}" class="btn-ink mt-8">Enquire about this villa</a>
    </div>
</section>
@endsection
