<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class TestimonialsController extends Controller
{
    public function __invoke(): View
    {
        return view('pages.testimonials', [
            'items' => config('naas_seo.testimonials', []),
            'faqs' => config('naas_seo.testimonials_faqs', config('naas_seo.testimonials_page.faqs', [])),
            'updatedAt' => config('naas_seo.meta.updated_at'),
        ]);
    }
}
