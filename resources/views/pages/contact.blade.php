@extends('layouts.app')

@section('title', 'Contact | NAAS Developers')
@section('meta_description', 'Contact NAAS Developers in Islamabad — discuss custom homes, villas, commercial builds or renovation. Call or WhatsApp +92 345 2207866.')

@section('content')
<section class="hero-stage">
    <div class="absolute inset-0 -z-10 hero-atmosphere"></div>
    <div class="container-naas py-20 sm:py-28">
        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-accent">Contact</p>
        <h1 class="mt-4 heading-xl text-paper">Contact</h1>
        <p class="mt-4 max-w-xl text-mist/85">Tell us about your project — location, plot size and the services you need.</p>
    </div>
</section>

<section class="section-y bg-white">
    <div class="container-naas grid gap-12 lg:grid-cols-[1.1fr_0.9fr]">
        <div>
            @if (session('success'))
                <div class="mb-8 border border-accent/40 bg-accent/10 px-5 py-4 text-sm text-ink" role="status" data-ga-lead-success>
                    {{ session('success') }}
                    <p class="mt-3">
                        <a class="link-accent" href="{{ \App\Support\Naas::whatsappUrl('Hi NAAS, I just submitted an enquiry on your website.') }}" target="_blank" rel="noopener noreferrer" data-ga-event="whatsapp_click" data-ga-label="contact_success">Message us on WhatsApp</a>
                    </p>
                </div>
            @endif

            <form method="post" action="{{ route('contact.store') }}" class="space-y-5" novalidate>
                @csrf
                <div class="hidden" aria-hidden="true">
                    <label for="website">Website</label>
                    <input type="text" name="website" id="website" tabindex="-1" autocomplete="off">
                </div>

                <div>
                    <label class="label-naas" for="name">Name *</label>
                    <input class="input-naas" type="text" name="name" id="name" value="{{ old('name') }}" required>
                    @error('name') <p class="mt-1 text-xs text-red-700">{{ $message }}</p> @enderror
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label class="label-naas" for="phone">Phone *</label>
                        <input class="input-naas" type="tel" name="phone" id="phone" value="{{ old('phone') }}" placeholder="03XX XXXXXXX" required>
                        @error('phone') <p class="mt-1 text-xs text-red-700">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="label-naas" for="email">Email *</label>
                        <input class="input-naas" type="email" name="email" id="email" value="{{ old('email') }}" required>
                        @error('email') <p class="mt-1 text-xs text-red-700">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label class="label-naas" for="project_type">Project type *</label>
                        <select class="input-naas" name="project_type" id="project_type" required>
                            <option value="">Select…</option>
                            @foreach ($projectTypes as $value => $label)
                                <option value="{{ $value }}" @selected(old('project_type', $prefillType) === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('project_type') <p class="mt-1 text-xs text-red-700">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="label-naas" for="service">Service</label>
                        <select class="input-naas" name="service" id="service">
                            <option value="">Optional…</option>
                            @foreach ($services as $slug => $service)
                                <option value="{{ $slug }}" @selected(old('service', $prefillService) === $slug)>{{ $service['title'] }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label class="label-naas" for="location">Location / society</label>
                        <input class="input-naas" type="text" name="location" id="location" value="{{ old('location') }}">
                    </div>
                    <div>
                        <label class="label-naas" for="plot_size">Plot size</label>
                        <input class="input-naas" type="text" name="plot_size" id="plot_size" value="{{ old('plot_size') }}" placeholder="e.g. 1 Kanal">
                    </div>
                </div>

                <div>
                    <label class="label-naas" for="message">Message *</label>
                    <textarea class="input-naas min-h-32" name="message" id="message" required>{{ old('message') }}</textarea>
                    @error('message') <p class="mt-1 text-xs text-red-700">{{ $message }}</p> @enderror
                </div>

                <fieldset>
                    <legend class="label-naas">Preferred contact *</legend>
                    <div class="mt-2 flex flex-wrap gap-4 text-sm">
                        @foreach (['whatsapp' => 'WhatsApp', 'call' => 'Call', 'email' => 'Email'] as $value => $label)
                            <label class="inline-flex items-center gap-2">
                                <input type="radio" name="preferred_contact" value="{{ $value }}" @checked(old('preferred_contact', 'whatsapp') === $value)>
                                {{ $label }}
                            </label>
                        @endforeach
                    </div>
                    @error('preferred_contact') <p class="mt-1 text-xs text-red-700">{{ $message }}</p> @enderror
                </fieldset>

                <label class="flex items-start gap-3 text-sm text-ink/80">
                    <input type="checkbox" name="consent" value="1" class="mt-1" @checked(old('consent')) required>
                    <span>I agree to be contacted about this enquiry. *</span>
                </label>
                @error('consent') <p class="text-xs text-red-700">{{ $message }}</p> @enderror

                <button type="submit" class="btn-ink">Send enquiry</button>
            </form>
        </div>

        <aside class="space-y-6">
            <div class="border border-ink/10 bg-paper p-6">
                <h2 class="font-display text-xl font-bold">Direct contact</h2>
                <ul class="mt-4 space-y-3 text-sm text-ink/80">
                    <li>
                        <span class="block text-xs font-semibold uppercase tracking-[0.14em] text-ink/45">Call / WhatsApp</span>
                        <a class="link-accent" href="tel:+{{ config('naas.whatsapp_e164') }}">{{ config('naas.phone_display') }}</a>
                    </li>
                    @if (config('naas.phone_alt_display'))
                        <li>
                            <span class="block text-xs font-semibold uppercase tracking-[0.14em] text-ink/45">Office</span>
                            <a class="link-accent" href="tel:+{{ config('naas.phone_alt_e164') }}">{{ config('naas.phone_alt_display') }}</a>
                        </li>
                    @endif
                    <li>
                        <span class="block text-xs font-semibold uppercase tracking-[0.14em] text-ink/45">Email</span>
                        <a class="link-accent" href="mailto:{{ config('naas.public_email') }}">{{ config('naas.public_email') }}</a>
                    </li>
                    <li><a class="link-accent" href="{{ \App\Support\Naas::whatsappUrl('Hi NAAS Developers, I’d like to discuss a project in Islamabad.') }}" target="_blank" rel="noopener noreferrer">WhatsApp chat</a></li>
                    <li class="leading-relaxed pt-2">{{ config('naas.address') }}</li>
                    <li class="flex flex-wrap gap-4 pt-2">
                        @if (config('naas.linkedin_url'))
                            <a class="link-accent" href="{{ config('naas.linkedin_url') }}" target="_blank" rel="noopener noreferrer">LinkedIn</a>
                        @endif
                        @if (config('naas.facebook_url'))
                            <a class="link-accent" href="{{ config('naas.facebook_url') }}" target="_blank" rel="noopener noreferrer">Facebook</a>
                        @endif
                    </li>
                </ul>
            </div>
            <div class="overflow-hidden border border-ink/10">
                <iframe
                    title="NAAS Developers office map"
                    class="h-64 w-full"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    src="https://maps.google.com/maps?q={{ urlencode(config('naas.geo.lat').','.config('naas.geo.lng')) }}&z=15&output=embed"
                ></iframe>
            </div>
        </aside>
    </div>
</section>
@endsection
