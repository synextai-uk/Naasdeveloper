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

        $size = $sizes[$slug];
        $size['slug'] = $slug;
        $size['title'] = $size['title'] ?? ($size['name'].' House Construction Cost in Islamabad');

        $bands = [];
        foreach ($size['cost_bands'] ?? [] as $key => $band) {
            if ($key === 'basis' || ! is_array($band)) {
                continue;
            }
            $bands[$key] = $band;
        }
        $size['cost_bands'] = $bands;

        return view('pages.costs.show', [
            'size' => $size,
            'sizes' => $sizes,
            'rates' => config('naas_seo.cost_rates'),
            'updatedAt' => config('naas_seo.meta.updated_at'),
            'bandBasis' => $sizes[$slug]['cost_bands']['basis'] ?? null,
        ]);
    }
}
