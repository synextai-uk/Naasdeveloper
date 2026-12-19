<?php

namespace App\Http\Controllers;

use App\Support\Cms;
use Illuminate\View\View;

class AboutController extends Controller
{
    public function __invoke(): View
    {
        $page = Cms::publishedPage('about');
        $content = $page?->content ?? [];

        return view('pages.about', [
            'paragraphs' => $content['paragraphs'] ?? config('naas.about'),
            'ceo' => config('naas.ceo'),
            'team' => config('naas.team'),
            'commitments' => config('naas.commitments'),
            'values' => config('naas_content.about_values'),
            'milestones' => config('naas_content.about_milestones'),
            'coverage' => array_values(Cms::collection('location') ?: config('naas_content.coverage_areas')),
            'stats' => config('naas_content.stats'),
            'page' => $page,
        ]);
    }
}
