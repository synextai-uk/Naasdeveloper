<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class StandardsController extends Controller
{
    public function __invoke(): View
    {
        return view('pages.standards', [
            'page' => \App\Support\Cms::content('standards', config('naas_seo.standards')),
            'updatedAt' => config('naas_seo.meta.updated_at'),
        ]);
    }
}
