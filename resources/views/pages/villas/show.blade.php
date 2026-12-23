@extends('layouts.app')

@section('title', $villa->seo_title ?: ($villa->title.' | NAAS Developers'))
@section('meta_description', $villa->seo_description ?: ($villa->summary ?: 'Designer villa by NAAS Developers'))

@section('content')
<section class="hero-stage">
    <div class="absolute inset-0 -z-10 hero-atmosphere"></div>
    <div class="container-naas py-20 sm:py-28">
        <nav class="text-xs text-mist/70" aria-label="Breadcrumb">
            <a href="{{ route('villas.index') }}" class="hover:text-accent">Villas</a>
            <span class="mx-2">/</span>
            <span class="text-mist">{{ $villa->title }}</span>
        </nav>
        <p class="mt-6 inline-flex rounded-sm bg-accent/20 px-2 py-1 text-xs font-semibold uppercase tracking-wider text-accent">{{ str_replace('_', ' ', $villa->status) }}</p>
        <h1 class="mt-4 heading-xl max-w-3xl text-paper">{{ $villa->seoValue('h1', $villa->title) }}</h1>
        <p class="mt-4 text-mist/85">{{ collect([$villa->plot_size, $villa->location, $villa->beds ? $villa->beds.' beds' : null, $villa->baths ? $villa->baths.' baths' : null])->filter()->implode(' · ') }}</p>
    </div>
</section>

<section class="section-y bg-white">
    <div class="container-naas grid gap-12 lg:grid-cols-[1.2fr_0.8fr]">
        <div>
            @if ($villa->cover_path)
                <img src="{{ asset('storage/'.$villa->cover_path) }}" alt="{{ $villa->title }}" class="w-full border border-ink/10 object-cover" loading="lazy">
            @else
                <div class="relative flex min-h-56 items-end border border-ink/10 bg-ink-soft p-6">
                    <img src="{{ asset('images/project-placeholder.svg') }}" alt="" class="absolute inset-0 h-full w-full object-cover opacity-50">
                    <p class="relative z-10 text-sm text-mist/85">Photography coming soon</p>
                </div>
            @endif
            <p class="mt-8 prose-naas">{{ $villa->summary }}</p>
            @if ($villa->body)
                <div class="prose-naas mt-6 whitespace-pre-line">{{ $villa->body }}</div>
            @endif
        </div>
        <aside>
            <div class="border border-ink/10 bg-paper p-6">
                <h2 class="font-display text-lg font-bold">Enquire</h2>
                @if ($villa->price_note)
                    <p class="mt-3 text-sm text-ink/70">{{ $villa->price_note }}</p>
                @endif
                <a href="{{ route('contact.show', ['type' => 'villa']) }}" class="btn-ink mt-6 w-full" data-ga-event="cta_contact" data-ga-label="villa_{{ $villa->slug }}">Enquire about this villa</a>
                <a href="{{ \App\Support\Naas::whatsappUrl('Hi NAAS, I’m interested in the villa: '.$villa->title.'.') }}" class="btn-ghost mt-3 w-full" target="_blank" rel="noopener noreferrer" data-ga-event="whatsapp_click" data-ga-label="villa_{{ $villa->slug }}">WhatsApp</a>
            </div>
        </aside>
    </div>
</section>
@include('partials.cms-faqs', ['faqs' => $villa->faqPairs()])
@endsection
