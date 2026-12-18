<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class TourController extends Controller
{
    public function __invoke(): View
    {
        return view('pages.tour', [
            'intents' => config('naas_content.tour_intents'),
            'benefits' => config('naas_content.tour_benefits'),
            'projectTypes' => config('naas.project_types'),
            'services' => config('naas.services'),
            'faqs' => config('naas_content.tour_faqs'),
            'prefillService' => request('service'),
            'prefillType' => request('type', 'custom'),
            'prefillIntent' => request('intent'),
        ]);
    }
}
