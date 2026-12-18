<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class CostGuideController extends Controller
{
    public function index(): View
    {
        return view('pages.costs.index', [
            'hub' => config('naas_seo.cost_hub'),
            'plotSizes' => config('naas_seo.plot_sizes'),
            'rates' => config('naas_seo.cost_rates'),
            'updatedAt' => config('naas_seo.meta.updated_at'),
        ]);
    }

    public function show(string $slug): View
    {
        $sizes = config('naas_seo.plot_sizes', []);
        abort_unless(isset($sizes[$slug]), 404);

        return view('pages.costs.show', [
            'size' => array_merge($sizes[$slug], ['slug' => $slug]),
            'sizes' => $sizes,
            'rates' => config('naas_seo.cost_rates'),
            'updatedAt' => config('naas_seo.meta.updated_at'),
        ]);
    }
}
