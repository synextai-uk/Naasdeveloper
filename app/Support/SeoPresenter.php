<?php

namespace App\Support;

use App\Models\Page;
use Illuminate\Database\Eloquent\Model;

class SeoPresenter
{
    /** @return array<string, mixed> */
    public static function fromModel(?Model $model, array $fallback = []): array
    {
        $settings = SiteSettings::all();
        $seo = $model && method_exists($model, 'seo') ? $model->seo : null;

        $title = $seo?->seo_title
            ?: ($fallback['title'] ?? null)
            ?: (($model->title ?? 'NAAS Developers').($settings['seo_title_suffix'] ?? ' | NAAS Developers'));

        $description = $seo?->seo_description
            ?: ($fallback['description'] ?? null)
            ?: ($settings['seo_default_description'] ?? '');

        $ogImage = $seo?->og_image
            ? SiteSettings::assetUrl($seo->og_image)
            : ($fallback['og_image'] ?? SiteSettings::assetUrl($settings['og_image_path'] ?? '', 'images/og-default.svg'));

        return [
            'title' => $title,
            'description' => $description,
            'canonical' => $seo?->canonical ?: ($fallback['canonical'] ?? url()->current()),
            'robots' => $seo?->robots ?: ($settings['seo_default_robots'] ?? 'index,follow'),
            'og_title' => $seo?->og_title ?: $title,
            'og_description' => $seo?->og_description ?: $description,
            'og_image' => $ogImage,
            'og_type' => $fallback['og_type'] ?? 'website',
            'h1' => $seo?->h1 ?: ($fallback['h1'] ?? ($model->title ?? null)),
        ];
    }

    public static function fromPageKey(string $key, array $fallback = []): array
    {
        $page = Cms::publishedPage($key);

        if ($page instanceof Page) {
            return self::fromModel($page, $fallback + [
                'title' => $page->title,
                'canonical' => $page->publicUrl(),
            ]);
        }

        return self::fromModel(null, $fallback);
    }
}
