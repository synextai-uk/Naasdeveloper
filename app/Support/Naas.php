<?php

namespace App\Support;

class Naas
{
    public static function whatsappUrl(?string $message = null): string
    {
        $number = config('naas.whatsapp_e164');
        $url = 'https://wa.me/'.$number;

        if ($message) {
            $url .= '?text='.rawurlencode($message);
        }

        return $url;
    }

    public static function services(): array
    {
        return config('naas.services', []);
    }

    public static function service(string $slug): ?array
    {
        $services = self::services();

        if (! isset($services[$slug])) {
            return null;
        }

        $service = array_merge($services[$slug], ['slug' => $slug]);
        $extras = config('naas_content.service_extras.'.$slug, []);

        return array_merge($service, $extras);
    }

    public static function projectFaqs(string $slug, string $type): array
    {
        $specific = config('naas_content.project_faqs.'.$slug);

        if (is_array($specific) && count($specific) >= 5) {
            return $specific;
        }

        $defaults = config('naas_content.project_default_faqs.'.$type, config('naas_content.project_default_faqs.residential', []));

        return array_values(array_filter(array_merge($specific ?? [], $defaults)));
    }

    public static function socialLinks(): array
    {
        return array_values(array_filter(
            config('naas_content.social', []),
            fn ($item) => filled($item['url'] ?? null)
        ));
    }
}
