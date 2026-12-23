<?php

namespace App\Http\Controllers;

use App\Support\Cms;
use Illuminate\View\View;

class PortalController extends Controller
{
    public function __invoke(): View
    {
        $page = Cms::publishedPage('portal');

        return view('pages.portal', [
            'features' => config('naas_content.portal_features'),
            'faqs' => $page?->faqPairs() ?: config('naas_content.portal_faqs'),
            'page' => $page,
            'steps' => [
                ['num' => '01', 'title' => 'Engage NAAS', 'body' => 'Start with a consultation, tour or enquiry for your residential or commercial project.'],
                ['num' => '02', 'title' => 'Receive access', 'body' => 'After kick-off, stakeholders receive secure Remoff Client Portal credentials.'],
                ['num' => '03', 'title' => 'Follow milestones', 'body' => 'Track photos, stages and payment clarity while construction progresses.'],
            ],
        ]);
    }
}
