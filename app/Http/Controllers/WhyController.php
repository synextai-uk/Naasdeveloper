<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class WhyController extends Controller
{
    public function __invoke(): View
    {
        return view('pages.why', [
            'pillars' => config('naas_content.why_pillars'),
            'stats' => config('naas_content.stats'),
            'commitments' => config('naas.commitments'),
            'faqs' => config('naas_content.global_faqs'),
            'coverage' => config('naas_content.coverage_areas'),
        ]);
    }
}
