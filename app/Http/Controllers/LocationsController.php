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

        return view('pages.locations.show', [
            'area' => $area,
            'areas' => $areas,
            'projects' => $projects,
            'services' => config('naas.services'),
            'faqs' => config('naas_content.project_default_faqs.residential'),
        ]);
    }
}
