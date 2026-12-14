@extends('layouts.app')

@section('title', 'Our Process | From Vision to Home — NAAS Developers')
@section('meta_description', 'NAAS Developers’ 8-step process: consultation, assessment, design, cost & scope, construction, quality control, finishing, inspection & handover.')

@section('content')
<section class="hero-stage">
    <div class="absolute inset-0 -z-10 hero-atmosphere"></div>
    <div class="container-naas py-20 sm:py-28">
        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-accent">Process</p>
        <h1 class="mt-4 heading-xl max-w-3xl text-paper">From Vision to Home</h1>
        <p class="mt-5 max-w-2xl text-mist/85">{{ $intro }}</p>
    </div>
</section>

<section class="section-y bg-white">
    <div class="container-naas space-y-6">
        @foreach ($steps as $step)
            <article class="grid gap-4 border border-ink/10 p-6 sm:grid-cols-[5rem_1fr] sm:gap-8 sm:p-8">
                <p class="font-display text-3xl font-extrabold text-accent-deep">{{ $step['num'] }}</p>
                <div>
                    <h2 class="font-display text-2xl font-bold">{{ $step['title'] }}</h2>
                    <p class="mt-3 max-w-2xl text-ink/75">{{ $step['body'] }}</p>
                    @if ($step['num'] === '05')
                        <p class="mt-4 text-sm text-ink/60">During construction, clients can follow milestones through the <a href="{{ route('portal') }}" class="link-accent">Client Portal</a>.</p>
                    @endif
                </div>
            </article>
        @endforeach
    </div>
</section>

<section class="section-y bg-ink text-paper">
    <div class="container-naas flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="heading-md text-paper">Ready to begin?</h2>
            <p class="mt-2 text-mist/80">Book a consultation — share your plot, lifestyle needs and budget range.</p>
        </div>
        <a href="{{ route('contact.show') }}" class="btn-primary">Book a consultation</a>
    </div>
</section>
@endsection
