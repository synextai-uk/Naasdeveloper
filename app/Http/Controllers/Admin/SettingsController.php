<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\AdminNotice;
use App\Support\CmsWriter;
use App\Support\SiteSettings;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function edit(): View
    {
        return view('admin.settings', [
            'settings' => SiteSettings::all(),
        ]);
    }

    public function update(Request $request, CmsWriter $writer): RedirectResponse
    {
        $data = $request->validate([
            'site_name' => ['required', 'string', 'max:120'],
            'legal_name' => ['required', 'string', 'max:160'],
            'tagline' => ['nullable', 'string', 'max:160'],
            'subtitle' => ['nullable', 'string', 'max:160'],
            'whatsapp_e164' => ['required', 'string', 'max:20'],
            'whatsapp_message' => ['nullable', 'string', 'max:240'],
            'phone_display' => ['required', 'string', 'max:40'],
            'phone_alt_display' => ['nullable', 'string', 'max:40'],
            'phone_alt_e164' => ['nullable', 'string', 'max:20'],
            'public_email' => ['required', 'email'],
            'lead_notification_email' => ['required', 'email'],
            'address' => ['required', 'string', 'max:255'],
            'address_lines_text' => ['nullable', 'string'],
            'geo_lat' => ['nullable', 'string', 'max:30'],
            'geo_lng' => ['nullable', 'string', 'max:30'],
            'maps_url' => ['nullable', 'url'],
            'office_hours' => ['nullable', 'string', 'max:160'],
            'portal_url' => ['nullable', 'url'],
            'website_url' => ['nullable', 'url'],
            'seo_title_suffix' => ['nullable', 'string', 'max:80'],
            'seo_default_description' => ['nullable', 'string', 'max:320'],
            'gsc_verification' => ['nullable', 'string', 'max:120'],
            'schema_description' => ['nullable', 'string', 'max:320'],
            'ga4_measurement_id' => ['nullable', 'string', 'max:40'],
            'meta_pixel_id' => ['nullable', 'string', 'max:40'],
            'mail_from_name' => ['nullable', 'string', 'max:120'],
            'mail_from_address' => ['nullable', 'email'],
            'cost_updated_at' => ['nullable', 'date'],
            'cost_disclaimer' => ['nullable', 'string'],
            'home_headline' => ['nullable', 'string', 'max:240'],
            'home_support' => ['nullable', 'string', 'max:240'],
            'social' => ['nullable', 'array'],
            'social.*.label' => ['nullable', 'string', 'max:80'],
            'social.*.url' => ['nullable', 'url'],
            'logo' => ['nullable', 'image', 'max:4096'],
            'logo_dark' => ['nullable', 'image', 'max:4096'],
            'favicon' => ['nullable', 'file', 'max:1024'],
            'og_image' => ['nullable', 'image', 'max:4096'],
            'cost_rates' => ['nullable', 'array'],
        ]);

        $lines = collect(preg_split('/\r\n|\r|\n/', (string) ($data['address_lines_text'] ?? '')))
            ->map(fn ($line) => trim($line))
            ->filter()
            ->values()
            ->all();

        $social = collect($data['social'] ?? [])
            ->filter(fn ($row) => filled($row['label'] ?? null) && filled($row['url'] ?? null))
            ->map(fn ($row) => ['label' => $row['label'], 'url' => $row['url']])
            ->values()
            ->all();

        $payload = collect($data)->except([
            'address_lines_text', 'social', 'logo', 'logo_dark', 'favicon', 'og_image', 'cost_rates',
        ])->all();

        $payload['address_lines'] = $lines ?: SiteSettings::get('address_lines');
        $payload['social'] = $social;
        $payload['cost_rates'] = array_merge(SiteSettings::get('cost_rates', []), $request->input('cost_rates', []));

        if ($request->hasFile('logo')) {
            $payload['logo_path'] = $writer->storeUpload($request->file('logo'), 'brand', 'NAAS logo');
        }
        if ($request->hasFile('logo_dark')) {
            $payload['logo_dark_path'] = $writer->storeUpload($request->file('logo_dark'), 'brand', 'NAAS logo dark');
        }
        if ($request->hasFile('favicon')) {
            $payload['favicon_path'] = $writer->storeUpload($request->file('favicon'), 'brand', 'Favicon');
        }
        if ($request->hasFile('og_image')) {
            $payload['og_image_path'] = $writer->storeUpload($request->file('og_image'), 'brand', 'Default share image');
        }

        SiteSettings::putMany($payload);
        SiteSettings::apply();

        return back()->with('success', 'Settings saved. The public website now uses these values.');
    }

    public function sendTest(Request $request): RedirectResponse
    {
        Mail::to($request->user()->email)->send(new AdminNotice(
            'NAAS Admin test email',
            'Mail is working',
            'This test message confirms that the NAAS Developers admin can send branded email from the current mail configuration.'
        ));

        return back()->with('success', 'Test email sent to '.$request->user()->email.'.');
    }
}
