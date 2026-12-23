<?php

namespace App\Support;

use App\Models\Page;
use App\Models\Post;
use App\Models\Project;
use App\Models\Service;
use App\Models\Villa;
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
            : ($fallback['og_image'] ?? SiteSettings::ogImageUrl());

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

    public static function fromCurrentRequest(): ?array
    {
        $page = Cms::pageForCurrentRoute();
        if ($page instanceof Page) {
            return self::fromModel($page, [
                'title' => $page->title,
                'canonical' => $page->publicUrl(),
            ]);
        }

        $route = request()->route();
        $name = (string) ($route?->getName() ?? '');

        if ($name === 'services.show') {
            $service = Service::query()->with('seo')->where('slug', $route?->parameter('slug'))->first();
            if ($service) {
                return self::fromModel($service, [
                    'title' => $service->title,
                    'description' => $service->excerpt,
                    'canonical' => url('/services/'.$service->slug),
                ]);
            }
        }

        if ($name === 'projects.show') {
            $project = $route?->parameter('project');
            if ($project instanceof Project) {
                return self::fromModel($project, [
                    'title' => $project->seo_title ?: $project->title,
                    'description' => $project->seo_description ?: $project->summary,
                ]);
            }
        }

        if ($name === 'insights.show') {
            $post = $route?->parameter('post');
            if ($post instanceof Post) {
                return self::fromModel($post, [
                    'title' => $post->seo_title ?: $post->title,
                    'description' => $post->seo_description ?: $post->excerpt,
                    'og_type' => 'article',
                ]);
            }
        }

        if ($name === 'villas.show') {
            $villa = $route?->parameter('villa');
            if ($villa instanceof Villa) {
                return self::fromModel($villa, [
                    'title' => $villa->seo_title ?: $villa->title,
                    'description' => $villa->seo_description ?: $villa->summary,
                ]);
            }
        }

        return null;
    }
}
