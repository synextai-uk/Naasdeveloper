<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class GuidesController extends Controller
{
    public function index(): View
    {
        return view('pages.guides.index', [
            'guides' => config('naas_content.guides', []),
        ]);
    }

    public function show(string $slug): View
    {
        $guides = config('naas_content.guides', []);
        abort_unless(isset($guides[$slug]), 404);

        $guide = $guides[$slug];
        $guide['slug'] = $slug;

        return view('pages.guides.show', [
            'guide' => $guide,
            'guides' => $guides,
        ]);
    }
}
