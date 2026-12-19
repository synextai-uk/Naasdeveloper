<?php

namespace App\Http\Controllers;

use App\Support\Cms;
use Illuminate\View\View;

class ProcessController extends Controller
{
    public function __invoke(): View
    {
        $page = Cms::publishedPage('process');

        return view('pages.process', [
            'steps' => config('naas.process_steps'),
            'intro' => $page?->field('hero_support', config('naas.process_intro')) ?? config('naas.process_intro'),
            'highlights' => config('naas_content.process_highlights'),
            'portalFeatures' => config('naas_content.portal_features'),
            'faqs' => $page?->faqPairs() ?: config('naas_content.process_faqs'),
            'page' => $page,
        ]);
    }
}
