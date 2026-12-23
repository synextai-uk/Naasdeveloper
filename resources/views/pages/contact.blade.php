@extends('layouts.app')

@section('title', 'Contact NAAS Developers | Islamabad Construction Enquiry')
@section('meta_description', 'Contact NAAS Developers — Top City-1, Islamabad. Call +92 345 2207866, WhatsApp, email or send a project enquiry. Client Portal and tour booking available.')

@section('content')
<section class="hero-stage">
    <div class="absolute inset-0 -z-10 hero-atmosphere"></div>
    <div class="container-naas py-20 sm:py-28">
        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-accent">Contact</p>
        <h1 class="mt-4 heading-xl max-w-3xl text-paper">{{ \App\Support\Cms::visibleHeading('Let’s discuss your project') }}</h1>
        <p class="mt-5 max-w-2xl text-lg text-mist/85">{{ \App\Support\Cms::leadCopy('Share your plot, lifestyle needs and timeline — our team responds with next steps for residential, commercial and turnkey builds.') }}</p>
    </div>
</section>

<section class="section-y bg-white">
    <div class="container-naas grid gap-10 lg:grid-cols-[0.95fr_1.05fr]">
        <div class="space-y-6">
            <div class="border border-ink/10 bg-paper p-6">
                <h2 class="font-display text-xl font-bold">Office</h2>
                <p class="mt-3 text-ink/75">
                    @foreach (config('naas.address_lines') as $line)
                        {{ $line }}<br>
                    @endforeach
                </p>
                <p class="mt-4 text-sm text-ink/70">{{ \App\Support\SiteSettings::get('office_hours', 'Mon–Sat · 10:00 AM – 6:00 PM · By appointment preferred') }}</p>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <a href="tel:+{{ config('naas.whatsapp_e164') }}" class="border border-ink/10 p-5 transition hover:border-accent">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-ink/70">Primary</p>
                    <p class="mt-2 font-semibold">{{ config('naas.phone_display') }}</p>
                </a>
                <a href="tel:+{{ config('naas.phone_alt_e164') }}" class="border border-ink/10 p-5 transition hover:border-accent">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-ink/70">Office</p>
                    <p class="mt-2 font-semibold">{{ config('naas.phone_alt_display') }}</p>
                </a>
                <a href="{{ \App\Support\Naas::whatsappUrl() }}" class="border border-ink/10 p-5 transition hover:border-accent" target="_blank" rel="noopener noreferrer">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-ink/70">WhatsApp</p>
                    <p class="mt-2 font-semibold">Chat with NAAS</p>
                </a>
                <a href="mailto:{{ config('naas.public_email') }}" class="border border-ink/10 p-5 transition hover:border-accent">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-ink/70">Email</p>
                    <p class="mt-2 font-semibold break-all">{{ config('naas.public_email') }}</p>
                </a>
            </div>

            <div class="border border-ink/10 p-6">
                <h3 class="font-display text-lg font-bold">Follow NAAS</h3>
                <ul class="mt-4 flex flex-wrap gap-3">
                    @foreach (\App\Support\Naas::socialLinks() as $social)
                        <li>
                            <a href="{{ $social['url'] }}" class="inline-flex items-center gap-2 border border-ink/15 px-3 py-2 text-sm font-medium transition hover:border-accent" target="_blank" rel="noopener noreferrer">
                                {{ $social['label'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="border border-ink/10 bg-paper p-6">
                <h3 class="font-display text-lg font-bold">Coverage</h3>
                <ul class="mt-4 grid gap-2 sm:grid-cols-2">
                    @foreach ($coverage as $area)
                        <li>
                            <a href="{{ route('locations.show', $area['slug']) }}" class="text-sm text-ink/75 hover:text-accent-ink">{{ $area['name'] }}</a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="flex flex-wrap gap-3">
                <a href="{{ route('tour') }}" class="btn-ink">Schedule a tour</a>
                <a href="{{ config('naas.portal_url') }}" class="btn-secondary" target="_blank" rel="noopener noreferrer">Client Portal</a>
            </div>
        </div>

        <div class="border border-ink/10 bg-paper p-6 sm:p-8">
            <h2 class="font-display text-2xl font-bold">Send an enquiry</h2>
            <p class="mt-2 text-sm text-ink/70">We use this to prepare a useful first conversation — not a hard sell.</p>

            @if (session('success'))
                <div class="mt-6 border border-accent/40 bg-accent/10 px-4 py-3 text-sm text-ink">{{ session('success') }}</div>
            @endif

            <form method="POST" action="{{ route('contact.store') }}" class="mt-6 space-y-4" novalidate>
                @csrf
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

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="project_type" class="label-naas">Project type</label>
                        <select id="project_type" name="project_type" required class="input-naas">
                            @foreach ($projectTypes as $key => $label)
                                <option value="{{ $key }}" @selected(old('project_type', $prefillType) === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('project_type') <p class="mt-1 text-xs text-red-700">{{ $message }}</p> @enderror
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
                        <label for="location" class="label-naas">Location / society</label>
                        <input id="location" name="location" type="text" value="{{ old('location') }}" class="input-naas" placeholder="e.g. DHA Phase 2">
                    </div>
                    <div>
                        <label for="plot_size" class="label-naas">Plot size</label>
                        <input id="plot_size" name="plot_size" type="text" value="{{ old('plot_size') }}" class="input-naas" placeholder="e.g. 1 Kanal">
                    </div>
                </div>

                <div>
                    <label for="preferred_contact" class="label-naas">Preferred contact</label>
                    <select id="preferred_contact" name="preferred_contact" required class="input-naas">
                        @foreach (['whatsapp' => 'WhatsApp', 'call' => 'Phone call', 'email' => 'Email'] as $key => $label)
                            <option value="{{ $key }}" @selected(old('preferred_contact', 'whatsapp') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="message" class="label-naas">Project notes</label>
                    <textarea id="message" name="message" rows="5" required class="input-naas" placeholder="Plot size, budget range, timeline…">{{ old('message') }}</textarea>
                    @error('message') <p class="mt-1 text-xs text-red-700">{{ $message }}</p> @enderror
                </div>

                <label class="flex items-start gap-3 text-sm text-ink/70">
                    <input type="checkbox" name="consent" value="1" class="mt-1" required @checked(old('consent'))>
                    <span>I agree that NAAS may contact me about this enquiry.</span>
                </label>
                @error('consent') <p class="text-xs text-red-700">{{ $message }}</p> @enderror

                <button type="submit" class="btn-primary w-full sm:w-auto">Send enquiry</button>
            </form>
        </div>
    </div>
</section>

<section class="bg-paper">
    <div class="container-naas py-12">
        <h2 class="heading-md">Find us</h2>
        <div class="mt-6 overflow-hidden border border-ink/10">
            <iframe
                title="NAAS Developers office map"
                src="https://www.google.com/maps?q={{ config('naas.geo.lat') }},{{ config('naas.geo.lng') }}&z=15&output=embed"
                class="h-[360px] w-full"
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
            ></iframe>
        </div>
        <p class="mt-4">
            <a href="{{ config('naas.maps_url') }}" class="link-accent" target="_blank" rel="noopener noreferrer">Open in Google Maps</a>
        </p>
    </div>
</section>

<section class="section-y bg-white">
    <div class="container-naas max-w-3xl">
        <h2 class="heading-md">Contact FAQs</h2>
        @include('partials.faq', ['faqs' => $faqs])
    </div>
</section>
@endsection

@push('head')
@include('partials.schema-faq', ['faqs' => $faqs])
@endpush
