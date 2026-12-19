<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class GlossaryController extends Controller
{
    public function __invoke(): View
    {
        $page = \App\Support\Cms::publishedPage('glossary');
        $terms = collect($page?->field('terms', config('naas_seo.glossary', [])) ?? config('naas_seo.glossary', []))
            ->sortBy('term', SORT_NATURAL | SORT_FLAG_CASE)
            ->values()
            ->all();

        return view('pages.glossary', [
            'terms' => $terms,
            'updatedAt' => config('naas_seo.meta.updated_at'),
            'directAnswer' => 'This glossary defines Islamabad construction terms homeowners and commercial clients meet when planning grey structure, finishing, approvals and turnkey delivery with NAAS Developers.',
        ]);
    }
}
