@extends('layouts.app')

@section('title', 'About NAAS Developers | Islamabad Construction Company')
@section('meta_description', 'NAAS Developers (Pvt) Ltd — Islamabad residential, commercial and turnkey construction. CEO Ali Hamza Gondal. Office at Airport Business Centre, Top City-1. Call +92 345 2207866.')

@section('content')
<section class="hero-stage">
    <div class="absolute inset-0 -z-10 hero-atmosphere"></div>
    <div class="container-naas py-20 sm:py-28">
        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-accent">About us</p>
        <h1 class="mt-4 heading-xl max-w-3xl text-paper">About NAAS Developers</h1>
        <p class="mt-4 text-mist/80">{{ config('naas.tagline') }} · {{ config('naas.subtitle') }}</p>
    </div>
</section>

<section class="section-y bg-white">
    <div class="container-naas max-w-3xl space-y-6">
        @foreach ($paragraphs as $p)
            <p class="prose-naas text-base sm:text-lg">{{ $p }}</p>
        @endforeach
    </div>
</section>

<section class="section-y border-y border-ink/10 bg-paper">
    <div class="container-naas max-w-3xl">
        <p class="eyebrow">CEO’s message</p>
        <blockquote class="mt-4 font-display text-2xl font-semibold leading-snug sm:text-3xl">
            “{{ $ceo['message'] }}”
        </blockquote>
        <p class="mt-6 font-semibold">{{ $ceo['name'] }}</p>
        <p class="text-sm text-ink/60">{{ $ceo['title'] }}</p>
    </div>
</section>

<section class="section-y bg-white">
    <div class="container-naas">
        <p class="eyebrow">Our commitment</p>
        <h2 class="mt-2 heading-lg">How we work</h2>
        <ul class="mt-8 grid gap-4 sm:grid-cols-2">
            @foreach ($commitments as $item)
                <li class="card-tile font-medium">{{ $item }}</li>
            @endforeach
        </ul>
    </div>
</section>

<section class="section-y border-t border-ink/10 bg-paper">
    <div class="container-naas">
        <p class="eyebrow">Our team</p>
        <h2 class="mt-2 heading-lg">Leadership</h2>
        <div class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($team as $member)
                <div class="border border-ink/10 bg-white p-6">
                    @if (! empty($member['photo']))
                        <img src="{{ asset($member['photo']) }}" alt="{{ $member['name'] }}" class="mb-5 h-16 w-16 object-cover" loading="lazy">
                    @else
                        <div class="mb-5 flex h-16 w-16 items-center justify-center bg-ink text-sm font-bold text-accent" aria-hidden="true">
                            {{ collect(explode(' ', $member['name']))->map(fn ($w) => mb_substr($w, 0, 1))->take(2)->implode('') }}
                        </div>
                    @endif
                    <h3 class="font-display text-lg font-bold">{{ $member['name'] }}</h3>
                    <p class="mt-1 text-sm text-ink/60">{{ $member['role'] }}</p>
                </div>
            @endforeach
        </div>
        <p class="mt-10 max-w-2xl text-sm text-ink/70">{{ config('naas.closing_line') }} {{ config('naas.closing_sub') }}</p>
    </div>
</section>

<section class="section-y bg-ink text-paper">
    <div class="container-naas grid gap-8 lg:grid-cols-2">
        <div>
            <h2 class="heading-md text-paper">Visit</h2>
            <p class="mt-4 leading-relaxed text-mist/85">
                @foreach (config('naas.address_lines') as $line)
                    {{ $line }}<br>
                @endforeach
            </p>
            <p class="mt-4">
                <a class="text-accent hover:underline" href="tel:+{{ config('naas.whatsapp_e164') }}">{{ config('naas.phone_display') }}</a>
                <span class="text-mist/40"> · </span>
                <a class="text-accent hover:underline" href="mailto:{{ config('naas.public_email') }}">{{ config('naas.public_email') }}</a>
            </p>
            <p class="mt-3 flex flex-wrap gap-4 text-sm">
                @if (config('naas.linkedin_url'))
                    <a class="text-accent hover:underline" href="{{ config('naas.linkedin_url') }}" target="_blank" rel="noopener noreferrer">LinkedIn</a>
                @endif
                @if (config('naas.facebook_url'))
                    <a class="text-accent hover:underline" href="{{ config('naas.facebook_url') }}" target="_blank" rel="noopener noreferrer">Facebook</a>
                @endif
            </p>
        </div>
        <div class="flex items-end">
            <a href="{{ route('contact.show') }}" class="btn-primary">Discuss your project</a>
        </div>
    </div>
</section>
@endsection
