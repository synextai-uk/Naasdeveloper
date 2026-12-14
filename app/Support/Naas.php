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

        return array_merge($services[$slug], ['slug' => $slug]);
    }
}
