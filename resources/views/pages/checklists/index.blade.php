@extends('layouts.app')

@section('title', 'Construction Checklists | Islamabad Homeowners — NAAS')
@section('meta_description', 'Before-you-build, society approvals, finishing selections and handover inspection checklists for Islamabad construction clients.')

@section('content')
<section class="hero-stage">
    <div class="absolute inset-0 -z-10 hero-atmosphere"></div>
    <div class="container-naas py-20 sm:py-28">
        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-accent">Checklists</p>
        <h1 class="mt-4 heading-xl max-w-3xl text-paper">{{ \App\Support\Cms::visibleHeading('Do this before you spend on concrete') }}</h1>
        <p class="mt-5 max-w-2xl text-lg text-mist/85">{{ \App\Support\Cms::leadCopy('Construction checklists for Islamabad homeowners before approvals, finishing and handover.') }}</p>
    </div>
</section>
<section class="section-y bg-white">
    <div class="container-naas grid gap-5 md:grid-cols-2">
        @foreach ($checklists as $slug => $item)
            <a href="{{ route('checklists.show', $slug) }}" class="border border-ink/10 p-7 transition hover:border-accent">
                <h2 class="font-display text-2xl font-bold">{{ $item['title'] }}</h2>
                <p class="mt-3 text-sm text-ink/70 line-clamp-3">{{ $item['direct_answer'] }}</p>
                <span class="link-accent mt-6 inline-flex text-sm">Open checklist</span>
            </a>
        @endforeach
    </div>
</section>
@include('partials.cms-faqs')
@endsection
