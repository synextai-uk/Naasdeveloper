<?php

namespace App\Support;

use App\Models\Page;
use App\Models\Project;
use App\Models\Service;
use Illuminate\Support\Facades\Schema;

class Cms
{
    public static function ready(): bool
    {
        try {
            return Schema::hasTable('pages');
        } catch (\Throwable) {
            return false;
        }
    }

    public static function page(string $key): ?Page
    {
        if (! self::ready()) {
            return null;
        }

        return Page::query()->with(['faqs', 'seo', 'seoAudit'])->where('key', $key)->first();
    }

    public static function publishedPage(string $key): ?Page
    {
        $page = self::page($key);

        if ($page && ! $page->is_published) {
            return null;
        }

        return $page;
    }

    /** @return array<string, mixed> */
    public static function content(string $key, array $fallback = []): array
    {
        $page = self::publishedPage($key);

        if ($page && is_array($page->content) && $page->content !== []) {
            return array_replace_recursive($fallback, $page->content);
        }

        return $fallback;
    }

    /** @return array<string, array<string, mixed>> */
    public static function collection(string $type): array
    {
        if (self::ready() && Page::query()->ofType($type)->exists()) {
            return Page::query()
                ->published()
                ->ofType($type)
                ->with(['faqs', 'seo'])
                ->orderBy('sort_order')
                ->orderBy('title')
                ->get()
                ->mapWithKeys(function (Page $page) {
                    $item = $page->content ?? [];
                    $item['slug'] = $page->slug ?: ($item['slug'] ?? $page->key);
                    $item['title'] = $item['title'] ?? $page->title;
                    $item['faqs'] = $page->faqPairs() ?: ($item['faqs'] ?? []);
                    $item['seo_title'] = $page->seoValue('seo_title');
                    $item['seo_description'] = $page->seoValue('seo_description');
                    $item['h1'] = $page->seoValue('h1', $item['title']);

                    return [$item['slug'] => $item];
                })
                ->all();
        }

        return self::fallbackCollection($type);
    }

    public static function item(string $type, string $slug): ?array
    {
        $items = self::collection($type);

        return $items[$slug] ?? null;
    }

    /** @return array<string, array<string, mixed>> */
    public static function services(): array
    {
        if (self::ready() && Schema::hasTable('services') && Service::query()->exists()) {
            return Service::query()
                ->published()
                ->with(['faqs', 'seo'])
                ->orderBy('sort_order')
                ->orderBy('title')
                ->get()
                ->mapWithKeys(fn (Service $service) => [$service->slug => $service->toPublicArray()])
                ->all();
        }

        $services = config('naas.services', []);
        foreach ($services as $slug => $service) {
            $extras = config('naas_content.service_extras.'.$slug, []);
            $services[$slug] = array_merge($service, $extras, ['slug' => $slug]);
        }

        return $services;
    }

    public static function service(string $slug): ?array
    {
        $services = self::services();

        return $services[$slug] ?? null;
    }

    /** @return list<array{q: string, a: string}> */
    public static function faqsFor(object $model, array $fallback = []): array
    {
        if (method_exists($model, 'faqPairs')) {
            $pairs = $model->faqPairs();
            if ($pairs !== []) {
                return $pairs;
            }
        }

        return $fallback;
    }

    public static function projectFaqs(Project $project): array
    {
        return self::faqsFor($project, Naas::projectFaqs($project->slug, $project->type));
    }

    /** @return array<string, array<string, mixed>> */
    private static function fallbackCollection(string $type): array
    {
        return match ($type) {
            'location' => collect(config('naas_content.coverage_areas', []))
                ->mapWithKeys(function (array $area) {
                    $extras = config('naas_seo.location_extras.'.$area['slug'], []);

                    return [$area['slug'] => array_merge($area, $extras)];
                })
                ->all(),
            'guide' => config('naas_content.guides', []),
            'cost' => config('naas_seo.plot_sizes', []),
            'compare' => config('naas_seo.comparisons', []),
            'checklist' => config('naas_seo.checklists', []),
            default => [],
        };
    }
}
