<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class TestimonialsController extends Controller
{
    public function __invoke(): View
    {
        return view('pages.testimonials', [
            'items' => \App\Support\Cms::publishedPage('testimonials')?->field('items', config('naas_seo.testimonials', [])) ?? config('naas_seo.testimonials', []),
            'faqs' => \App\Support\Cms::publishedPage('testimonials')?->faqPairs() ?: config('naas_seo.testimonials_faqs', config('naas_seo.testimonials_page.faqs', [])),
            'updatedAt' => config('naas_seo.meta.updated_at'),
        ]);
    }
}
