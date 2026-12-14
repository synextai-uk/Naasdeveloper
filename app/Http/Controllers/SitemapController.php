<?php

namespace App\Http\Controllers;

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
            ['loc' => route('about'), 'priority' => '0.7', 'changefreq' => 'monthly'],
            ['loc' => route('services.index'), 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['loc' => route('projects.index'), 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['loc' => route('process'), 'priority' => '0.9', 'changefreq' => 'monthly'],
            ['loc' => route('portal'), 'priority' => '0.7', 'changefreq' => 'monthly'],
            ['loc' => route('contact.show'), 'priority' => '0.9', 'changefreq' => 'monthly'],
            ['loc' => route('privacy'), 'priority' => '0.3', 'changefreq' => 'yearly'],
            ['loc' => route('terms'), 'priority' => '0.3', 'changefreq' => 'yearly'],
        ];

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

        return response()
            ->view('sitemap', ['urls' => $urls])
            ->header('Content-Type', 'application/xml');
    }
}
