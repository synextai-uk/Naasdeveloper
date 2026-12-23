<?php

namespace App\Support;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class SiteSettings
{
    public const CACHE_KEY = 'naas.site_settings';

    /** @return array<string, mixed> */
    public static function defaults(): array
    {
        $naas = config('naas');
        $content = config('naas_content');
        $seo = config('naas_seo');

        return [
            'site_name' => 'NAAS Developers',
            'legal_name' => 'NAAS Developers (Pvt) Ltd',
            'tagline' => $naas['tagline'] ?? 'Luxury. Precision. Permanence.',
            'subtitle' => $naas['subtitle'] ?? '',
            'logo_path' => 'images/logo-naas.png',
            'logo_dark_path' => 'images/logo-naas.png',
            'favicon_path' => 'images/favicon-32x32.png',
            'og_image_path' => 'images/og-default.jpg',
            'whatsapp_e164' => $naas['whatsapp_e164'] ?? '923452207866',
            'whatsapp_message' => 'Hi NAAS Developers, I’d like to discuss a project in Islamabad.',
            'phone_display' => $naas['phone_display'] ?? '',
            'phone_alt_display' => $naas['phone_alt_display'] ?? '',
            'phone_alt_e164' => $naas['phone_alt_e164'] ?? '',
            'public_email' => $naas['public_email'] ?? '',
            'lead_notification_email' => $naas['lead_notification_email'] ?? '',
            'address' => $naas['address'] ?? '',
            'address_lines' => $naas['address_lines'] ?? [],
            'geo_lat' => (string) ($naas['geo']['lat'] ?? ''),
            'geo_lng' => (string) ($naas['geo']['lng'] ?? ''),
            'maps_url' => $naas['maps_url'] ?? '',
            'office_hours' => 'Mon–Sat · 10:00 AM – 6:00 PM · By appointment preferred',
            'portal_url' => $naas['portal_url'] ?? '',
            'website_url' => $naas['website_url'] ?? '',
            'social' => $content['social'] ?? [],
            'seo_title_suffix' => ' | NAAS Developers',
            'seo_default_description' => 'NAAS Developers — residential and commercial construction in Islamabad. Architecture, turnkey build, premium finishing. Luxury. Precision. Permanence.',
            'seo_default_robots' => 'index,follow',
            'gsc_verification' => 'i7kbxyTAncJ-Akh001ZNf4A7BKpcOlSUNtK6uCdhTFw',
            'schema_description' => 'Islamabad-based residential, commercial and turnkey construction — architecture, grey structure, premium finishing and renovation.',
            'ga4_measurement_id' => $naas['ga4_measurement_id'] ?? '',
            'meta_pixel_id' => $naas['meta_pixel_id'] ?? '',
            'mail_from_name' => config('mail.from.name') ?: 'NAAS Developers',
            'mail_from_address' => config('mail.from.address') ?: 'noreply@naasdeveloperspk.com',
            'cost_rates' => $seo['cost_rates'] ?? [],
            'cost_updated_at' => $seo['meta']['updated_at'] ?? date('Y-m-d'),
            'cost_disclaimer' => $seo['cost_rates']['disclaimer'] ?? '',
            'currency_note' => $seo['meta']['currency_note'] ?? '',
            'home_headline' => $naas['home_headline'] ?? '',
            'home_support' => $naas['home_support'] ?? '',
            'ceo' => $naas['ceo'] ?? [],
            'about' => $naas['about'] ?? [],
            'team' => $naas['team'] ?? [],
            'commitments' => $naas['commitments'] ?? [],
            'process_intro' => $naas['process_intro'] ?? '',
            'process_steps' => $naas['process_steps'] ?? [],
            'build_story' => $naas['build_story'] ?? [],
            'closing_line' => $naas['closing_line'] ?? '',
            'closing_sub' => $naas['closing_sub'] ?? '',
            'services_intro' => $naas['services_intro'] ?? '',
            'project_types' => $naas['project_types'] ?? [],
        ];
    }

    /** @return array<string, mixed> */
    public static function all(): array
    {
        $defaults = self::defaults();

        if (! self::ready()) {
            return self::normalizeBrandAssets($defaults);
        }

        $merged = Cache::remember(self::CACHE_KEY, 3600, function () use ($defaults) {
            $stored = Setting::query()->pluck('value', 'key')->all();
            $merged = $defaults;

            foreach ($stored as $key => $value) {
                $decoded = json_decode((string) $value, true);
                $merged[$key] = json_last_error() === JSON_ERROR_NONE ? $decoded : $value;
            }

            return $merged;
        });

        return self::normalizeBrandAssets($merged);
    }

    public static function get(string $key, mixed $fallback = null): mixed
    {
        $all = self::all();

        return array_key_exists($key, $all) ? $all[$key] : $fallback;
    }

    public static function put(string $key, mixed $value): void
    {
        Setting::query()->updateOrCreate(
            ['key' => $key],
            ['value' => json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)]
        );

        self::forget();
    }

    /** @param  array<string, mixed>  $values */
    public static function putMany(array $values): void
    {
        foreach ($values as $key => $value) {
            Setting::query()->updateOrCreate(
                ['key' => $key],
                ['value' => json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)]
            );
        }

        self::forget();
    }

    public static function forget(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    public static function apply(): void
    {
        if (! self::ready()) {
            return;
        }

        $s = self::all();

        config([
            'app.name' => $s['site_name'] ?: config('app.name'),
            'naas.whatsapp_e164' => $s['whatsapp_e164'],
            'naas.phone_display' => $s['phone_display'],
            'naas.phone_alt_display' => $s['phone_alt_display'],
            'naas.phone_alt_e164' => $s['phone_alt_e164'],
            'naas.public_email' => $s['public_email'],
            'naas.lead_notification_email' => $s['lead_notification_email'],
            'naas.address' => $s['address'],
            'naas.address_lines' => is_array($s['address_lines']) ? $s['address_lines'] : config('naas.address_lines'),
            'naas.geo.lat' => $s['geo_lat'],
            'naas.geo.lng' => $s['geo_lng'],
            'naas.maps_url' => $s['maps_url'],
            'naas.portal_url' => $s['portal_url'],
            'naas.website_url' => $s['website_url'],
            'naas.ga4_measurement_id' => $s['ga4_measurement_id'] ?: null,
            'naas.meta_pixel_id' => $s['meta_pixel_id'] ?: null,
            'naas.tagline' => $s['tagline'],
            'naas.subtitle' => $s['subtitle'],
            'naas.home_headline' => $s['home_headline'] ?: config('naas.home_headline'),
            'naas.home_support' => $s['home_support'] ?: config('naas.home_support'),
            'naas.ceo' => $s['ceo'] ?: config('naas.ceo'),
            'naas.about' => $s['about'] ?: config('naas.about'),
            'naas.team' => $s['team'] ?: config('naas.team'),
            'naas.commitments' => $s['commitments'] ?: config('naas.commitments'),
            'naas.process_intro' => $s['process_intro'] ?: config('naas.process_intro'),
            'naas.process_steps' => $s['process_steps'] ?: config('naas.process_steps'),
            'naas.build_story' => $s['build_story'] ?: config('naas.build_story'),
            'naas.closing_line' => $s['closing_line'] ?: config('naas.closing_line'),
            'naas.closing_sub' => $s['closing_sub'] ?: config('naas.closing_sub'),
            'naas.services_intro' => $s['services_intro'] ?: config('naas.services_intro'),
            'naas.project_types' => $s['project_types'] ?: config('naas.project_types'),
            'naas_content.social' => $s['social'] ?: config('naas_content.social'),
            'naas_seo.cost_rates' => $s['cost_rates'] ?: config('naas_seo.cost_rates'),
            'naas_seo.meta.updated_at' => $s['cost_updated_at'] ?: config('naas_seo.meta.updated_at'),
            'mail.from.name' => $s['mail_from_name'] ?: config('mail.from.name'),
            'mail.from.address' => $s['mail_from_address'] ?: config('mail.from.address'),
        ]);

        if (! empty($s['cost_disclaimer']) && is_array(config('naas_seo.cost_rates'))) {
            config(['naas_seo.cost_rates.disclaimer' => $s['cost_disclaimer']]);
        }
    }

    public static function assetUrl(?string $path, string $fallback = ''): string
    {
        $path = $path ?: $fallback;

        if ($path === '') {
            return '';
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        if (str_starts_with($path, 'images/')) {
            return asset($path);
        }

        return asset('storage/'.$path);
    }

    public static function logoUrl(): string
    {
        return self::assetUrl(self::get('logo_path'), 'images/logo-naas.png');
    }

    public static function faviconUrl(): string
    {
        $path = self::get('favicon_path') ?: 'images/favicon-32x32.png';

        return self::assetUrl($path, 'images/favicon-32x32.png');
    }

    public static function ogImageUrl(): string
    {
        $path = self::get('og_image_path') ?: 'images/og-default.jpg';

        return self::assetUrl($path, 'images/og-default.jpg');
    }

    /** @param  array<string, mixed>  $settings */
    private static function normalizeBrandAssets(array $settings): array
    {
        $og = (string) ($settings['og_image_path'] ?? '');
        if ($og === '' || str_ends_with($og, 'og-default.svg')) {
            $settings['og_image_path'] = 'images/og-default.jpg';
        }

        if (empty($settings['favicon_path'])) {
            $settings['favicon_path'] = 'images/favicon-32x32.png';
        }

        return $settings;
    }

    private static function ready(): bool
    {
        try {
            return Schema::hasTable('settings');
        } catch (\Throwable) {
            return false;
        }
    }
}
