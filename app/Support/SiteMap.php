<?php

namespace App\Support;

use App\Models\Post;
use App\Models\Project;
use App\Models\Villa;

class SiteMap
{
    /**
     * @return list<array{loc: string, priority: string, changefreq: string, lastmod?: string|null, label?: string, group?: string}>
     */
    public static function urls(): array
    {
        $urls = [
            self::entry(route('home'), '1.0', 'weekly', 'Home', 'Company'),
            self::entry(route('about'), '0.8', 'monthly', 'About', 'Company'),
            self::entry(route('why'), '0.85', 'monthly', 'Why NAAS', 'Company'),
            self::entry(route('process'), '0.9', 'monthly', 'Process', 'Company'),
            self::entry(route('portal'), '0.8', 'monthly', 'Client Portal', 'Company'),
            self::entry(route('testimonials'), '0.7', 'monthly', 'Testimonials', 'Company'),
            self::entry(route('contact.show'), '0.9', 'monthly', 'Contact', 'Company'),
            self::entry(route('tour'), '0.9', 'monthly', 'Schedule a tour', 'Company'),
            self::entry(route('faqs'), '0.85', 'monthly', 'FAQs', 'Company'),
            self::entry(route('services.index'), '0.9', 'weekly', 'Services', 'Services'),
            self::entry(route('projects.index'), '0.9', 'weekly', 'Projects', 'Projects'),
            self::entry(route('insights.index'), '0.8', 'weekly', 'Insights', 'Insights', optional(Post::query()->published()->latest('updated_at')->first()?->updated_at)?->toAtomString()),
            self::entry(route('locations.index'), '0.85', 'monthly', 'Locations', 'Locations'),
            self::entry(route('resources'), '0.95', 'weekly', 'Resources', 'Planning tools'),
            self::entry(route('guides.index'), '0.85', 'weekly', 'Guides', 'Planning tools'),
            self::entry(route('tools.index'), '0.9', 'monthly', 'Tools', 'Planning tools'),
            self::entry(route('tools.cost'), '0.95', 'weekly', 'Cost calculator', 'Planning tools'),
            self::entry(route('tools.timeline'), '0.85', 'monthly', 'Timeline estimator', 'Planning tools'),
            self::entry(route('tools.plot'), '0.85', 'monthly', 'Plot size converter', 'Planning tools'),
            self::entry(route('costs.index'), '0.95', 'weekly', 'Construction cost Islamabad', 'Planning tools'),
            self::entry(route('compare.index'), '0.85', 'monthly', 'Comparisons', 'Planning tools'),
            self::entry(route('checklists.index'), '0.85', 'monthly', 'Checklists', 'Planning tools'),
            self::entry(route('glossary'), '0.8', 'monthly', 'Glossary', 'Planning tools'),
            self::entry(route('standards'), '0.8', 'monthly', 'Quality standards', 'Planning tools'),
            self::entry(route('payment'), '0.8', 'monthly', 'Payment milestones', 'Planning tools'),
            self::entry(route('sitemap.page'), '0.4', 'weekly', 'Sitemap', 'Legal'),
            self::entry(route('privacy'), '0.3', 'yearly', 'Privacy Policy', 'Legal'),
            self::entry(route('terms'), '0.3', 'yearly', 'Terms of Service', 'Legal'),
        ];

        foreach (Naas::services() as $slug => $service) {
            $urls[] = self::entry(route('services.show', $slug), '0.8', 'monthly', $service['title'] ?? $slug, 'Services');
        }

        foreach (Project::query()->published()->orderBy('sort_order')->get() as $project) {
            $urls[] = self::entry(
                route('projects.show', $project),
                '0.8',
                'monthly',
                $project->title,
                'Projects',
                optional($project->updated_at)?->toAtomString()
            );
        }

        if (Villa::query()->published()->exists()) {
            $urls[] = self::entry(route('villas.index'), '0.7', 'weekly', 'Villas', 'Projects');
            foreach (Villa::query()->published()->get() as $villa) {
                $urls[] = self::entry(
                    route('villas.show', $villa),
                    '0.7',
                    'weekly',
                    $villa->title,
                    'Projects',
                    optional($villa->updated_at)?->toAtomString()
                );
            }
        }

        foreach (Cms::collection('location') as $area) {
            $urls[] = self::entry(
                route('locations.show', $area['slug']),
                '0.8',
                'monthly',
                $area['name'] ?? $area['title'] ?? $area['slug'],
                'Locations'
            );
        }

        foreach (Cms::collection('guide') as $slug => $guide) {
            $urls[] = self::entry(route('guides.show', $slug), '0.8', 'monthly', $guide['title'] ?? $slug, 'Planning tools');
        }

        foreach (Cms::collection('cost') as $slug => $cost) {
            $urls[] = self::entry(route('costs.show', $slug), '0.9', 'weekly', $cost['title'] ?? $slug, 'Planning tools');
        }

        foreach (Cms::collection('compare') as $slug => $compare) {
            $urls[] = self::entry(route('compare.show', $slug), '0.8', 'monthly', $compare['title'] ?? $slug, 'Planning tools');
        }

        foreach (Cms::collection('checklist') as $slug => $checklist) {
            $urls[] = self::entry(route('checklists.show', $slug), '0.8', 'monthly', $checklist['title'] ?? $slug, 'Planning tools');
        }

        foreach (Post::query()->published()->orderByDesc('published_at')->get() as $post) {
            $stamp = $post->updated_at;
            if (isset($post->reviewed_at) && $post->reviewed_at) {
                $stamp = $post->reviewed_at;
            }

            $urls[] = self::entry(
                route('insights.show', $post),
                '0.7',
                'monthly',
                $post->title,
                'Insights',
                optional($stamp)?->toAtomString()
            );
        }

        return $urls;
    }

    /**
     * @return array<string, list<array{loc: string, label: string}>>
     */
    public static function groups(): array
    {
        $groups = [];

        foreach (self::urls() as $url) {
            $group = $url['group'] ?? 'Pages';
            $groups[$group][] = [
                'loc' => $url['loc'],
                'label' => $url['label'] ?? $url['loc'],
            ];
        }

        return $groups;
    }

    /**
     * @return array{loc: string, priority: string, changefreq: string, lastmod?: string|null, label: string, group: string}
     */
    private static function entry(string $loc, string $priority, string $changefreq, string $label, string $group, ?string $lastmod = null): array
    {
        $entry = [
            'loc' => $loc,
            'priority' => $priority,
            'changefreq' => $changefreq,
            'label' => $label,
            'group' => $group,
        ];

        if ($lastmod) {
            $entry['lastmod'] = $lastmod;
        }

        return $entry;
    }
}
