<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class ToolsController extends Controller
{
    public function index(): View
    {
        return view('pages.tools.index', [
            'rates' => config('naas_seo.cost_rates'),
            'updatedAt' => config('naas_seo.meta.updated_at'),
        ]);
    }

    public function costCalculator(): View
    {
        return view('pages.tools.cost-calculator', [
            'rates' => config('naas_seo.cost_rates'),
            'plotSizes' => \App\Support\Cms::collection('cost'),
            'faqs' => \App\Support\Cms::publishedPage('tools-cost')?->faqPairs() ?: config('naas_seo.cost_hub.faqs', []),
            'updatedAt' => config('naas_seo.meta.updated_at'),
            'directAnswer' => config('naas_seo.cost_hub.direct_answer'),
        ]);
    }

    public function timeline(): View
    {
        return view('pages.tools.timeline', [
            'stages' => config('naas.process_steps'),
            'faqs' => \App\Support\Cms::publishedPage('tools-timeline')?->faqPairs() ?: config('naas_seo.timeline_faqs', []),
            'updatedAt' => config('naas_seo.meta.updated_at'),
        ]);
    }

    public function plotConverter(): View
    {
        return view('pages.tools.plot-converter', [
            'faqs' => \App\Support\Cms::publishedPage('tools-plot')?->faqPairs() ?: config('naas_seo.plot_converter_faqs', []),
            'updatedAt' => config('naas_seo.meta.updated_at'),
        ]);
    }
}
