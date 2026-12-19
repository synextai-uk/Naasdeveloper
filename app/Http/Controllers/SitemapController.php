<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Project;
use App\Models\Villa;
use App\Support\Naas;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $urls = [
            ['loc' => route('home'), 'priority' => '1.0', 'changefreq' => 'weekly'],
            ['loc' => route('about'), 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['loc' => route('services.index'), 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['loc' => route('projects.index'), 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['loc' => route('process'), 'priority' => '0.9', 'changefreq' => 'monthly'],
            ['loc' => route('insights.index'), 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['loc' => route('portal'), 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['loc' => route('tour'), 'priority' => '0.9', 'changefreq' => 'monthly'],
            ['loc' => route('faqs'), 'priority' => '0.85', 'changefreq' => 'monthly'],
            ['loc' => route('why'), 'priority' => '0.85', 'changefreq' => 'monthly'],
            ['loc' => route('locations.index'), 'priority' => '0.85', 'changefreq' => 'monthly'],
            ['loc' => route('guides.index'), 'priority' => '0.85', 'changefreq' => 'weekly'],
            ['loc' => route('resources'), 'priority' => '0.95', 'changefreq' => 'weekly'],
            ['loc' => route('tools.index'), 'priority' => '0.9', 'changefreq' => 'monthly'],
            ['loc' => route('tools.cost'), 'priority' => '0.95', 'changefreq' => 'weekly'],
            ['loc' => route('tools.timeline'), 'priority' => '0.85', 'changefreq' => 'monthly'],
            ['loc' => route('tools.plot'), 'priority' => '0.85', 'changefreq' => 'monthly'],
            ['loc' => route('costs.index'), 'priority' => '0.95', 'changefreq' => 'weekly'],
            ['loc' => route('compare.index'), 'priority' => '0.85', 'changefreq' => 'monthly'],
            ['loc' => route('checklists.index'), 'priority' => '0.85', 'changefreq' => 'monthly'],
            ['loc' => route('glossary'), 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['loc' => route('standards'), 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['loc' => route('payment'), 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['loc' => route('testimonials'), 'priority' => '0.7', 'changefreq' => 'monthly'],
            ['loc' => route('contact.show'), 'priority' => '0.9', 'changefreq' => 'monthly'],
            ['loc' => route('privacy'), 'priority' => '0.3', 'changefreq' => 'yearly'],
            ['loc' => route('terms'), 'priority' => '0.3', 'changefreq' => 'yearly'],
        ];

        foreach (\App\Support\Cms::collection('location') as $area) {
            $urls[] = [
                'loc' => route('locations.show', $area['slug']),
                'priority' => '0.8',
                'changefreq' => 'monthly',
            ];
        }

        foreach (array_keys(\App\Support\Cms::collection('guide')) as $guideSlug) {
            $urls[] = [
                'loc' => route('guides.show', $guideSlug),
                'priority' => '0.8',
                'changefreq' => 'monthly',
            ];
        }

        foreach (array_keys(\App\Support\Cms::collection('cost')) as $sizeSlug) {
            $urls[] = [
                'loc' => route('costs.show', $sizeSlug),
                'priority' => '0.9',
                'changefreq' => 'weekly',
            ];
        }

        foreach (array_keys(\App\Support\Cms::collection('compare')) as $cmpSlug) {
            $urls[] = [
                'loc' => route('compare.show', $cmpSlug),
                'priority' => '0.8',
                'changefreq' => 'monthly',
            ];
        }

        foreach (array_keys(\App\Support\Cms::collection('checklist')) as $checkSlug) {
            $urls[] = [
                'loc' => route('checklists.show', $checkSlug),
                'priority' => '0.8',
                'changefreq' => 'monthly',
            ];
        }

        foreach (array_keys(Naas::services()) as $slug) {
            $urls[] = [
                'loc' => route('services.show', $slug),
                'priority' => '0.8',
                'changefreq' => 'monthly',
            ];
        }

        foreach (Project::query()->published()->orderBy('sort_order')->get() as $project) {
            $urls[] = [
                'loc' => route('projects.show', $project),
                'priority' => '0.8',
                'changefreq' => 'monthly',
            ];
        }

        if (Villa::query()->published()->exists()) {
            $urls[] = ['loc' => route('villas.index'), 'priority' => '0.7', 'changefreq' => 'weekly'];
            foreach (Villa::query()->published()->get() as $villa) {
                $urls[] = [
                    'loc' => route('villas.show', $villa),
                    'priority' => '0.7',
                    'changefreq' => 'weekly',
                ];
            }
        }

        foreach (Post::query()->published()->orderByDesc('published_at')->get() as $post) {
            $urls[] = [
                'loc' => route('insights.show', $post),
                'priority' => '0.7',
                'changefreq' => 'monthly',
            ];
        }

        return response()
            ->view('sitemap', ['urls' => $urls])
            ->header('Content-Type', 'application/xml');
    }
}
