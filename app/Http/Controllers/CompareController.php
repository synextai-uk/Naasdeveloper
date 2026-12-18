<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class CompareController extends Controller
{
    public function index(): View
    {
        return view('pages.compare.index', [
            'comparisons' => config('naas_seo.comparisons', []),
            'updatedAt' => config('naas_seo.meta.updated_at'),
        ]);
    }

    public function show(string $slug): View
    {
        $items = config('naas_seo.comparisons', []);
        abort_unless(isset($items[$slug]), 404);

        return view('pages.compare.show', [
            'item' => array_merge($items[$slug], ['slug' => $slug]),
            'comparisons' => $items,
            'updatedAt' => config('naas_seo.meta.updated_at'),
        ]);
    }
}
