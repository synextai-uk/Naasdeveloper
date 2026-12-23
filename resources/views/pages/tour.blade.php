@extends('layouts.app')

@section('title', 'Schedule a Tour | NAAS Developers Islamabad')
@section('meta_description', 'Book a project tour or consultation with NAAS Developers — office visit, site walkthrough, villa tour or video call. Islamabad residential & commercial construction.')

@section('content')
<section class="hero-stage">
    <div class="absolute inset-0 -z-10 hero-atmosphere"></div>
    <div class="container-naas py-20 sm:py-28">
        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-accent">Book</p>
        <h1 class="mt-4 heading-xl max-w-3xl text-paper">{{ \App\Support\Cms::visibleHeading('Schedule a tour') }}</h1>
        <p class="mt-5 max-w-2xl text-lg text-mist/85">{{ \App\Support\Cms::leadCopy('Choose how you want to meet — office consultation, site walkthrough, show-home style review or a virtual call. We’ll confirm timing on WhatsApp or phone.') }}</p>
    </div>
</section>

<section class="section-y bg-white">
    <div class="container-naas">
        <p class="eyebrow">Why book</p>
        <h2 class="mt-2 heading-lg">A consultative first meeting — not a hard sell</h2>
        <div class="mt-8 grid gap-4 md:grid-cols-2 lg:grid-cols-4">
            @foreach ($benefits as $item)
                <article class="border border-ink/10 bg-paper p-6">
                    <h3 class="font-display text-lg font-bold">{{ $item['title'] }}</h3>
                    <p class="mt-3 text-sm leading-relaxed text-ink/70">{{ $item['body'] }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>

<section class="section-y bg-paper">
    <div class="container-naas grid gap-10 lg:grid-cols-[1fr_1.1fr]">
        <div>
            <p class="eyebrow">Tour intents</p>
            <h2 class="mt-2 heading-md">Pick what you need</h2>
            <ul class="mt-8 space-y-3">
                @foreach ($intents as $key => $label)
                    <li class="flex gap-3 border border-ink/10 bg-white px-4 py-3 text-sm">
                        <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-accent"></span>
                        {{ $label }}
                    </li>
                @endforeach
            </ul>

            <div class="mt-10 space-y-3 border border-ink/10 bg-white p-5 text-sm text-ink/75">
                <p><strong class="text-ink">Primary:</strong> <a class="link-accent" href="tel:+{{ config('naas.whatsapp_e164') }}">{{ config('naas.phone_display') }}</a></p>
                <p><strong class="text-ink">WhatsApp:</strong> <a class="link-accent" href="{{ \App\Support\Naas::whatsappUrl('Hi NAAS, I’d like to schedule a tour.') }}" target="_blank" rel="noopener noreferrer">Message now</a></p>
                <p><strong class="text-ink">Office:</strong> {{ config('naas.address') }}</p>
                <p class="text-xs text-ink/55">After engagement, active clients track milestones in the <a href="{{ route('portal') }}" class="link-accent">Client Portal</a>.</p>
            </div>
        </div>

        <div class="border border-ink/10 bg-white p-6 sm:p-8">
            <h2 class="font-display text-2xl font-bold">Request a tour slot</h2>
            <p class="mt-2 text-sm text-ink/65">Submit preferences — we’ll confirm availability within one business day.</p>

            @if (session('success'))
                <div class="mt-6 border border-accent/40 bg-accent/10 px-4 py-3 text-sm">{{ session('success') }}</div>
            @endif

            <form method="POST" action="{{ route('contact.store') }}" class="mt-6 space-y-4" novalidate>
                @csrf
                <input type="hidden" name="from_tour" value="1">
                <div class="hidden" aria-hidden="true">
                    <input type="text" name="website" tabindex="-1" autocomplete="off">
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="name" class="label-naas">Full name</label>
                        <input id="name" name="name" type="text" value="{{ old('name') }}" required class="input-naas" autocomplete="name">
                        @error('name') <p class="mt-1 text-xs text-red-700">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="phone" class="label-naas">Phone / WhatsApp</label>
                        <input id="phone" name="phone" type="tel" value="{{ old('phone') }}" required class="input-naas" autocomplete="tel">
                        @error('phone') <p class="mt-1 text-xs text-red-700">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label for="email" class="label-naas">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required class="input-naas" autocomplete="email">
                    @error('email') <p class="mt-1 text-xs text-red-700">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="tour_intent" class="label-naas">Tour type</label>
                    <select id="tour_intent" name="tour_intent" required class="input-naas">
                        <option value="">Select…</option>
                        @foreach ($intents as $key => $label)
                            <option value="{{ $key }}" @selected(old('tour_intent', $prefillIntent) === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('tour_intent') <p class="mt-1 text-xs text-red-700">{{ $message }}</p> @enderror
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="preferred_slot" class="label-naas">Preferred date / time</label>
                        <input id="preferred_slot" name="preferred_slot" type="text" value="{{ old('preferred_slot') }}" class="input-naas" placeholder="e.g. Sat 21 Dec · 3 PM">
                    </div>
                    <div>
                        <label for="attendees" class="label-naas">Party size</label>
                        <select id="attendees" name="attendees" class="input-naas">
                            @foreach (['1–2', '3–4', '5+', 'Just me'] as $size)
                                <option value="{{ $size }}" @selected(old('attendees') === $size)>{{ $size }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="project_type" class="label-naas">Project type</label>
                        <select id="project_type" name="project_type" required class="input-naas">
                            @foreach ($projectTypes as $key => $label)
                                <option value="{{ $key }}" @selected(old('project_type', $prefillType) === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="service" class="label-naas">Service interest</label>
                        <select id="service" name="service" class="input-naas">
                            <option value="">Select…</option>
                            @foreach ($services as $slug => $service)
                                <option value="{{ $slug }}" @selected(old('service', $prefillService) === $slug)>{{ $service['title'] }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="location" class="label-naas">Area / project of interest</label>
                        <input id="location" name="location" type="text" value="{{ old('location') }}" class="input-naas" placeholder="e.g. Top City-1">
                    </div>
                    <div>
                        <label for="plot_size" class="label-naas">Plot size</label>
                        <input id="plot_size" name="plot_size" type="text" value="{{ old('plot_size') }}" class="input-naas" placeholder="e.g. 2 Kanal">
                    </div>
                </div>

                <div>
                    <label for="preferred_contact" class="label-naas">Confirm via</label>
                    <select id="preferred_contact" name="preferred_contact" required class="input-naas">
                        @foreach (['whatsapp' => 'WhatsApp', 'call' => 'Phone call', 'email' => 'Email'] as $key => $label)
                            <option value="{{ $key }}" @selected(old('preferred_contact', 'whatsapp') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="message" class="label-naas">Anything we should prepare?</label>
                    <textarea id="message" name="message" rows="4" required class="input-naas" placeholder="Accessibility needs, family members joining, budget band…">{{ old('message') }}</textarea>
                    @error('message') <p class="mt-1 text-xs text-red-700">{{ $message }}</p> @enderror
                </div>

                <label class="flex items-start gap-3 text-sm text-ink/70">
                    <input type="checkbox" name="consent" value="1" class="mt-1" required @checked(old('consent', true))>
                    <span>I agree that NAAS may contact me to confirm this tour.</span>
                </label>
                @error('consent') <p class="text-xs text-red-700">{{ $message }}</p> @enderror

                <button type="submit" class="btn-primary w-full sm:w-auto">Request tour</button>
            </form>
        </div>
    </div>
</section>

<section class="section-y bg-ink text-paper">
    <div class="container-naas grid gap-8 lg:grid-cols-3">
        @foreach ([
            ['title' => 'Bring plot details', 'body' => 'Society, size, facing and any existing drawings help us prepare a useful discussion.'],
            ['title' => 'Define priorities', 'body' => 'Privacy, hosting, outdoor living, commercial operations — name what matters most.'],
            ['title' => 'Leave with next steps', 'body' => 'You’ll understand whether architecture, turnkey, finishing or renovation is the right start.'],
        ] as $tip)
            <div class="border border-white/15 p-6">
                <h3 class="font-display text-xl font-bold text-accent">{{ $tip['title'] }}</h3>
                <p class="mt-3 text-sm text-mist/80">{{ $tip['body'] }}</p>
            </div>
        @endforeach
    </div>
</section>

<section class="section-y bg-white">
    <div class="container-naas max-w-3xl">
        <h2 class="heading-md">Tour FAQs</h2>
        @include('partials.faq', ['faqs' => $faqs])
    </div>
</section>
@endsection

@push('head')
@include('partials.schema-faq', ['faqs' => $faqs])
@endpush
