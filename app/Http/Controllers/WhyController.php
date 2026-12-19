<?php

namespace App\Http\Controllers;

use App\Support\Cms;
use Illuminate\View\View;

class WhyController extends Controller
{
    public function __invoke(): View
    {
        $page = Cms::publishedPage('why');

        return view('pages.why', [
            'pillars' => config('naas_content.why_pillars'),
            'stats' => config('naas_content.stats'),
            'commitments' => config('naas.commitments'),
            'faqs' => $page?->faqPairs() ?: config('naas_content.global_faqs'),
            'coverage' => Cms::collection('location') ?: config('naas_content.coverage_areas'),
            'page' => $page,
        ]);
    }
}
