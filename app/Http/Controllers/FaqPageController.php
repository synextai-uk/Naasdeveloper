<?php

namespace App\Http\Controllers;

use App\Support\Cms;
use App\Support\Naas;
use Illuminate\View\View;

class FaqPageController extends Controller
{
    public function __invoke(): View
    {
        $page = Cms::publishedPage('faqs');
        $serviceFaqs = [];
        foreach (Naas::services() as $slug => $service) {
            $serviceFaqs[] = [
                'title' => $service['title'],
                'url' => route('services.show', $slug),
                'faqs' => $service['faqs'] ?? [],
            ];
        }

        return view('pages.faqs', [
            'globalFaqs' => $page?->faqPairs() ?: config('naas_content.global_faqs'),
            'processFaqs' => Cms::publishedPage('process')?->faqPairs() ?: config('naas_content.process_faqs'),
            'portalFaqs' => config('naas_content.portal_faqs'),
            'serviceFaqs' => $serviceFaqs,
            'page' => $page,
        ]);
    }
}
