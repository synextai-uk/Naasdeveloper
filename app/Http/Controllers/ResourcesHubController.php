<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class ResourcesHubController extends Controller
{
    public function __invoke(): View
    {
        return view('pages.resources', [
            'hub' => config('naas_seo.resource_hub'),
            'updatedAt' => config('naas_seo.meta.updated_at'),
        ]);
    }
}
