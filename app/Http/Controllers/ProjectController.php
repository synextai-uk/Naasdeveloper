<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Support\Naas;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(Request $request): View
    {
        $type = $request->string('type')->toString() ?: null;

        $projects = Project::query()
            ->published()
            ->ofType($type)
            ->orderBy('sort_order')
            ->orderBy('title')
            ->get();

        return view('pages.projects.index', [
            'projects' => $projects,
            'type' => $type,
            'counts' => [
                'all' => Project::query()->published()->count(),
                'residential' => Project::query()->published()->where('type', 'residential')->count(),
                'commercial' => Project::query()->published()->where('type', 'commercial')->count(),
            ],
        ]);
    }

    public function show(Project $project): View
    {
        abort_unless($project->is_published, 404);

        $related = Project::query()
            ->published()
            ->where('type', $project->type)
            ->where('id', '!=', $project->id)
            ->orderBy('sort_order')
            ->limit(3)
            ->get();

        $services = collect(config('naas.services'))
            ->take(3);

        return view('pages.projects.show', [
            'project' => $project->load('images'),
            'related' => $related,
            'services' => $services,
            'faqs' => Naas::projectFaqs($project->slug, $project->type),
            'why' => config('naas_content.why_pillars'),
        ]);
    }
}
