<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\View\View;

class LocationsController extends Controller
{
    public function index(): View
    {
        return view('pages.locations.index', [
            'areas' => config('naas_content.coverage_areas'),
            'faqs' => array_slice(config('naas_content.global_faqs'), 0, 5),
        ]);
    }

    public function show(string $slug): View
    {
        $areas = collect(config('naas_content.coverage_areas'));
        $area = $areas->firstWhere('slug', $slug);
        abort_unless($area, 404);

        $projects = Project::query()
            ->published()
            ->where('location', 'like', '%'.explode(' ', $area['name'])[0].'%')
            ->orderBy('sort_order')
            ->limit(6)
            ->get();

        $extras = config('naas_seo.location_extras.'.$slug, []);
        if (! empty($extras['faqs'])) {
            $faqs = $extras['faqs'];
        } else {
            $faqs = config('naas_content.project_default_faqs.residential');
        }

        return view('pages.locations.show', [
            'area' => array_merge($area, $extras),
            'areas' => $areas,
            'projects' => $projects,
            'services' => config('naas.services'),
            'faqs' => $faqs,
            'updatedAt' => config('naas_seo.meta.updated_at'),
        ]);
    }
}
