<?php

namespace Database\Seeders;

use App\Models\Page;
use App\Models\Project;
use App\Models\Service;
use App\Models\Setting;
use App\Support\Naas;
use App\Support\PageCatalog;
use App\Support\SeoAuditEngine;
use App\Support\SiteSettings;
use Illuminate\Database\Seeder;

class CmsContentSeeder extends Seeder
{
    public function run(): void
    {
        if (! Setting::query()->exists()) {
            SiteSettings::putMany(SiteSettings::defaults());
        }

        $this->seedServices();
        $this->seedSystemPages();
        $this->seedCollections();
        $this->seedProjectFaqs();
    }

    private function seedServices(): void
    {
        $order = 0;
        foreach (config('naas.services', []) as $slug => $service) {
            $extras = config('naas_content.service_extras.'.$slug, []);
            $model = Service::query()->firstOrCreate(
                ['slug' => $slug],
                [
                    'title' => $service['title'],
                    'nav' => $service['nav'] ?? $service['title'],
                    'excerpt' => $service['excerpt'] ?? '',
                    'who' => $service['who'] ?? '',
                    'inclusions' => $service['inclusions'] ?? [],
                    'outcomes' => $extras['outcomes'] ?? [],
                    'process_fit' => $extras['process_fit'] ?? null,
                    'is_published' => true,
                    'sort_order' => $order += 10,
                ]
            );

            if ($model->wasRecentlyCreated) {
                $this->syncFaqs($model, $service['faqs'] ?? []);
                $this->syncSeo($model, $service['title'].' in Islamabad | NAAS Developers', ($service['excerpt'] ?? '').' NAAS Developers.', $slug, '/services/'.$slug, 'Service');
            }
        }
    }

    private function seedSystemPages(): void
    {
        foreach (PageCatalog::systemPages() as $index => $item) {
            $content = $this->systemContent($item['key']);
            $page = Page::query()->firstOrCreate(
                ['key' => $item['key']],
                [
                    'type' => 'system',
                    'slug' => $item['key'],
                    'path' => $item['path'],
                    'title' => $item['title'],
                    'group' => $item['group'],
                    'is_system' => true,
                    'is_published' => true,
                    'sort_order' => $index,
                    'content' => $content,
                ]
            );

            if ($page->wasRecentlyCreated) {
                $faqs = $content['faqs'] ?? [];
                $this->syncFaqs($page, $faqs);
                $this->syncSeo($page, $item['seo_title'], $item['seo_description'], $item['key'], $item['path'], 'WebPage', $content['hero_title'] ?? $item['title']);
            }
        }
    }

    private function seedCollections(): void
    {
        $map = [
            'location' => CmsFallback::locations(),
            'guide' => config('naas_content.guides', []),
            'cost' => config('naas_seo.plot_sizes', []),
            'compare' => config('naas_seo.comparisons', []),
            'checklist' => config('naas_seo.checklists', []),
        ];

        foreach ($map as $type => $items) {
            $order = 0;
            foreach ($items as $slug => $item) {
                $slug = $item['slug'] ?? $slug;
                $title = $item['title'] ?? $item['name'] ?? $slug;
                $path = $item['path'] ?? match ($type) {
                    'location' => '/locations/'.$slug,
                    'guide' => '/guides/'.$slug,
                    'cost' => '/construction-cost-islamabad/'.$slug,
                    'compare' => '/compare/'.$slug,
                    default => '/checklists/'.$slug,
                };

                $page = Page::query()->firstOrCreate(
                    ['key' => $type.':'.$slug],
                    [
                        'type' => $type,
                        'slug' => $slug,
                        'path' => $path,
                        'title' => $title,
                        'group' => 'collections',
                        'is_system' => false,
                        'is_published' => true,
                        'sort_order' => $order += 10,
                        'content' => $item,
                    ]
                );

                if ($page->wasRecentlyCreated) {
                    $this->syncFaqs($page, $item['faqs'] ?? []);
                    $this->syncSeo(
                        $page,
                        ($item['seo_title'] ?? $title).' | NAAS Developers',
                        $item['meta'] ?? $item['excerpt'] ?? $item['direct_answer'] ?? $title,
                        $slug,
                        $path,
                        'WebPage',
                        $title
                    );
                }
            }
        }
    }

    private function seedProjectFaqs(): void
    {
        foreach (Project::query()->get() as $project) {
            if ($project->faqs()->exists()) {
                continue;
            }

            $this->syncFaqs($project, Naas::projectFaqs($project->slug, $project->type));
            $this->syncSeo(
                $project,
                $project->seo_title ?: ($project->title.' | NAAS Developers'),
                $project->seo_description ?: $project->summary,
                $project->slug,
                '/projects/'.$project->slug,
                'WebPage',
                $project->title
            );
        }
    }

    private function systemContent(string $key): array
    {
        return match ($key) {
            'home' => [
                'hero_title' => config('naas.home_headline'),
                'hero_support' => config('naas.home_support'),
                'body' => config('naas.closing_line'),
            ],
            'about' => [
                'hero_title' => 'Building more than residencies — we build legacies',
                'hero_support' => config('naas.tagline').' · '.config('naas.subtitle'),
                'paragraphs' => config('naas.about'),
                'body' => implode("\n\n", config('naas.about', [])),
            ],
            'process' => [
                'hero_title' => 'Our process',
                'hero_support' => config('naas.process_intro'),
                'body' => config('naas.process_intro'),
                'faqs' => config('naas_content.process_faqs'),
            ],
            'faqs' => [
                'hero_title' => 'Frequently asked questions',
                'faqs' => config('naas_content.global_faqs'),
                'body' => 'Clear answers for homeowners, investors and commercial clients researching construction in Islamabad.',
            ],
            'tour' => [
                'hero_title' => 'Schedule a tour',
                'hero_support' => 'Choose how you want to meet — office consultation, site walkthrough, show-home style review or a virtual call.',
                'faqs' => config('naas_content.tour_faqs'),
                'body' => 'Book a project tour or consultation with NAAS Developers.',
            ],
            'contact' => [
                'hero_title' => 'Let’s discuss your project',
                'body' => 'Share your plot, lifestyle needs and timeline.',
                'faqs' => array_slice(config('naas_content.global_faqs'), 0, 5),
            ],
            'privacy' => [
                'hero_title' => 'Privacy Policy',
                'body' => 'NAAS Developers (Pvt) Ltd operates naasdeveloperspk.com. When you submit the contact form we collect your name, phone number, email address, project details and message. We use enquiry data to respond to your request. We do not sell your personal information.',
            ],
            'terms' => [
                'hero_title' => 'Terms of Use',
                'body' => 'By using naasdeveloperspk.com you agree to these terms. Project descriptions, services and process information on this website are for general information. They do not constitute a binding quotation, specification or construction contract.',
            ],
            'glossary' => array_merge(config('naas_seo.glossary_page', []), ['terms' => config('naas_seo.glossary', [])]),
            'standards' => config('naas_seo.standards', []),
            'payment' => config('naas_seo.payment_milestones', []),
            'testimonials' => array_merge(config('naas_seo.testimonials_page', []), [
                'items' => config('naas_seo.testimonials', []),
                'faqs' => config('naas_seo.testimonials_faqs', config('naas_seo.testimonials_page.faqs', [])),
            ]),
            'resources' => config('naas_seo.resource_hub', []),
            'costs-index' => config('naas_seo.cost_hub', []),
            'tools-cost' => [
                'direct_answer' => config('naas_seo.cost_hub.direct_answer'),
                'faqs' => config('naas_seo.cost_hub.faqs', []),
            ],
            'tools-timeline' => [
                'faqs' => config('naas_seo.timeline_faqs', []),
                'body' => config('naas_seo.timeline_page.direct_answer', ''),
            ],
            'tools-plot' => [
                'faqs' => config('naas_seo.plot_converter_faqs', []),
                'body' => config('naas_seo.plot_converter_page.direct_answer', ''),
            ],
            'why' => [
                'hero_title' => 'Why NAAS',
                'body' => 'One coordinated team for architecture, construction and finishing in Islamabad.',
                'faqs' => config('naas_content.global_faqs'),
            ],
            default => [
                'hero_title' => $key,
                'body' => '',
            ],
        };
    }

    private function syncFaqs(object $model, array $faqs): void
    {
        $model->faqs()->delete();
        foreach (array_values($faqs) as $i => $faq) {
            $q = $faq['q'] ?? $faq['question'] ?? '';
            $a = $faq['a'] ?? $faq['answer'] ?? '';
            if ($q && $a) {
                $model->faqs()->create(['question' => $q, 'answer' => $a, 'sort_order' => $i]);
            }
        }
    }

    private function syncSeo(object $model, string $title, string $description, string $slug, string $path, string $schema, ?string $h1 = null): void
    {
        $model->seo()->updateOrCreate([], [
            'focus_keyword' => str_replace('-', ' ', $slug),
            'seo_title' => mb_substr($title, 0, 180),
            'seo_description' => mb_substr($description, 0, 320),
            'h1' => $h1 ?: $title,
            'canonical' => url($path),
            'robots' => 'index,follow',
            'og_title' => mb_substr($title, 0, 180),
            'og_description' => mb_substr($description, 0, 320),
            'schema_type' => $schema,
        ]);

        app(SeoAuditEngine::class)->persist($model->fresh(['seo', 'faqs']), app(SeoAuditEngine::class)->payloadFromModel($model->fresh(['seo', 'faqs'])));
    }
}

class CmsFallback
{
    public static function locations(): array
    {
        return collect(config('naas_content.coverage_areas', []))
            ->mapWithKeys(function (array $area) {
                $extras = config('naas_seo.location_extras.'.$area['slug'], []);

                return [$area['slug'] => array_merge($area, $extras, ['title' => $area['name']])];
            })
            ->all();
    }
}
