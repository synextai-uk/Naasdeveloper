@extends('admin.layout')
@section('title', 'Settings')
@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
    <h1 class="text-2xl font-semibold">Settings</h1>
    <form method="post" action="{{ route('admin.settings.test-mail') }}">@csrf<button class="admin-btn-ghost">Send test email</button></form>
</div>
<form method="post" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="mt-6 space-y-6">
    @csrf @method('PUT')
    <section class="admin-card grid gap-4 sm:grid-cols-2">
        <h2 class="sm:col-span-2 font-semibold">Brand</h2>
        <div><label class="admin-label">Site name</label><input class="admin-input" name="site_name" value="{{ old('site_name', $settings['site_name']) }}" required></div>
        <div><label class="admin-label">Legal name</label><input class="admin-input" name="legal_name" value="{{ old('legal_name', $settings['legal_name']) }}" required></div>
        <div><label class="admin-label">Tagline</label><input class="admin-input" name="tagline" value="{{ old('tagline', $settings['tagline']) }}"></div>
        <div><label class="admin-label">Subtitle</label><input class="admin-input" name="subtitle" value="{{ old('subtitle', $settings['subtitle']) }}"></div>
        <div><label class="admin-label">Logo</label><input class="admin-input" type="file" name="logo" accept="image/*"></div>
        <div><label class="admin-label">Favicon</label><input class="admin-input" type="file" name="favicon"></div>
        <div><label class="admin-label">Default OG image</label><input class="admin-input" type="file" name="og_image" accept="image/*"></div>
        <div><label class="admin-label">Home headline</label><input class="admin-input" name="home_headline" value="{{ old('home_headline', $settings['home_headline']) }}"></div>
        <div class="sm:col-span-2"><label class="admin-label">Home support</label><input class="admin-input" name="home_support" value="{{ old('home_support', $settings['home_support']) }}"></div>
    </section>
    <section class="admin-card grid gap-4 sm:grid-cols-2">
        <h2 class="sm:col-span-2 font-semibold">Contact</h2>
        <div><label class="admin-label">WhatsApp E.164</label><input class="admin-input" name="whatsapp_e164" value="{{ old('whatsapp_e164', $settings['whatsapp_e164']) }}" required></div>
        <div><label class="admin-label">WhatsApp message</label><input class="admin-input" name="whatsapp_message" value="{{ old('whatsapp_message', $settings['whatsapp_message']) }}"></div>
        <div><label class="admin-label">Primary phone</label><input class="admin-input" name="phone_display" value="{{ old('phone_display', $settings['phone_display']) }}" required></div>
        <div><label class="admin-label">Office phone</label><input class="admin-input" name="phone_alt_display" value="{{ old('phone_alt_display', $settings['phone_alt_display']) }}"></div>
        <div><label class="admin-label">Office phone E.164</label><input class="admin-input" name="phone_alt_e164" value="{{ old('phone_alt_e164', $settings['phone_alt_e164']) }}"></div>
        <div><label class="admin-label">Public email</label><input class="admin-input" name="public_email" value="{{ old('public_email', $settings['public_email']) }}" required></div>
        <div><label class="admin-label">Notification email</label><input class="admin-input" name="lead_notification_email" value="{{ old('lead_notification_email', $settings['lead_notification_email']) }}" required></div>
        <div><label class="admin-label">Office hours</label><input class="admin-input" name="office_hours" value="{{ old('office_hours', $settings['office_hours']) }}"></div>
        <div class="sm:col-span-2"><label class="admin-label">Address</label><input class="admin-input" name="address" value="{{ old('address', $settings['address']) }}" required></div>
        <div class="sm:col-span-2"><label class="admin-label">Address lines</label><textarea class="admin-input min-h-24" name="address_lines_text">{{ old('address_lines_text', implode("\n", $settings['address_lines'] ?? [])) }}</textarea></div>
        <div><label class="admin-label">Latitude</label><input class="admin-input" name="geo_lat" value="{{ old('geo_lat', $settings['geo_lat']) }}"></div>
        <div><label class="admin-label">Longitude</label><input class="admin-input" name="geo_lng" value="{{ old('geo_lng', $settings['geo_lng']) }}"></div>
        <div><label class="admin-label">Maps URL</label><input class="admin-input" name="maps_url" value="{{ old('maps_url', $settings['maps_url']) }}"></div>
        <div><label class="admin-label">Portal URL</label><input class="admin-input" name="portal_url" value="{{ old('portal_url', $settings['portal_url']) }}"></div>
        <div class="sm:col-span-2"><label class="admin-label">Website URL</label><input class="admin-input" name="website_url" value="{{ old('website_url', $settings['website_url']) }}"></div>
    </section>
    <section class="admin-card space-y-3">
        <div class="flex items-center justify-between"><h2 class="font-semibold">Social media</h2><button type="button" class="admin-btn-ghost" data-social-add>Add link</button></div>
        <div class="space-y-3" data-social-list>
            @foreach (($settings['social'] ?? []) as $i => $social)
                <div class="grid gap-3 sm:grid-cols-[1fr_2fr_auto]" data-social-row>
                    <input class="admin-input" name="social[{{ $i }}][label]" value="{{ $social['label'] ?? '' }}" placeholder="Label">
                    <input class="admin-input" name="social[{{ $i }}][url]" value="{{ $social['url'] ?? '' }}" placeholder="https://">
                    <button type="button" class="admin-btn-ghost" data-social-remove>Remove</button>
                </div>
            @endforeach
        </div>
    </section>
    <section class="admin-card grid gap-4 sm:grid-cols-2">
        <h2 class="sm:col-span-2 font-semibold">SEO, analytics and mail</h2>
        <div class="sm:col-span-2"><label class="admin-label">Title suffix</label><input class="admin-input" name="seo_title_suffix" value="{{ old('seo_title_suffix', $settings['seo_title_suffix']) }}"></div>
        <div class="sm:col-span-2"><label class="admin-label">Default meta description</label><textarea class="admin-input" name="seo_default_description">{{ old('seo_default_description', $settings['seo_default_description']) }}</textarea></div>
        <div><label class="admin-label">Search Console verification</label><input class="admin-input" name="gsc_verification" value="{{ old('gsc_verification', $settings['gsc_verification']) }}"></div>
        <div><label class="admin-label">GA4 ID</label><input class="admin-input" name="ga4_measurement_id" value="{{ old('ga4_measurement_id', $settings['ga4_measurement_id']) }}"></div>
        <div><label class="admin-label">Meta Pixel ID</label><input class="admin-input" name="meta_pixel_id" value="{{ old('meta_pixel_id', $settings['meta_pixel_id']) }}"></div>
        <div><label class="admin-label">Mail from name</label><input class="admin-input" name="mail_from_name" value="{{ old('mail_from_name', $settings['mail_from_name']) }}"></div>
        <div><label class="admin-label">Mail from address</label><input class="admin-input" name="mail_from_address" value="{{ old('mail_from_address', $settings['mail_from_address']) }}"></div>
        <div class="sm:col-span-2"><label class="admin-label">Schema description</label><textarea class="admin-input" name="schema_description">{{ old('schema_description', $settings['schema_description']) }}</textarea></div>
    </section>
    <section class="admin-card grid gap-4 sm:grid-cols-3">
        <h2 class="sm:col-span-3 font-semibold">Cost figures</h2>
        @foreach (['grey_min','grey_max','finish_standard_min','finish_standard_max','finish_premium_min','finish_premium_max','finish_luxury_min','finish_luxury_max','turnkey_standard_min','turnkey_standard_max','turnkey_premium_min','turnkey_premium_max','turnkey_luxury_min','turnkey_luxury_max'] as $rate)
            <div><label class="admin-label">{{ str_replace('_',' ', $rate) }}</label><input class="admin-input" name="cost_rates[{{ $rate }}]" value="{{ old('cost_rates.'.$rate, $settings['cost_rates'][$rate] ?? '') }}"></div>
        @endforeach
        <div><label class="admin-label">Updated at</label><input class="admin-input" type="date" name="cost_updated_at" value="{{ old('cost_updated_at', $settings['cost_updated_at']) }}"></div>
        <div class="sm:col-span-3"><label class="admin-label">Cost disclaimer</label><textarea class="admin-input min-h-24" name="cost_disclaimer">{{ old('cost_disclaimer', $settings['cost_disclaimer']) }}</textarea></div>
    </section>
    <button class="admin-btn">Save settings</button>
</form>
@endsection
