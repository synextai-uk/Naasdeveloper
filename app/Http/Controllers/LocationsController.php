<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Support\Cms;
use Illuminate\View\View;

class LocationsController extends Controller
{
    public function index(): View
    {
        return view('pages.locations.index', [
            'areas' => array_values(Cms::collection('location')),
            'faqs' => Cms::publishedPage('locations-index')?->faqPairs() ?: array_slice(config('naas_content.global_faqs'), 0, 5),
        ]);
    }

    public function show(string $slug): View
    {
        $areas = collect(Cms::collection('location'))->values();
        $area = Cms::item('location', $slug);
        abort_unless($area, 404);

        $projects = Project::query()
            ->published()
            ->where('location', 'like', '%'.explode(' ', (string) ($area['name'] ?? $area['title'] ?? $slug))[0].'%')
            ->orderBy('sort_order')
            ->limit(6)
            ->get();

        $faqs = $area['faqs'] ?? config('naas_content.project_default_faqs.residential');

        return view('pages.locations.show', [
            'area' => $area,
            'areas' => $areas,
            'projects' => $projects,
            'services' => \App\Support\Naas::services(),
            'faqs' => $faqs,
            'updatedAt' => config('naas_seo.meta.updated_at'),
        ]);
    }
}
