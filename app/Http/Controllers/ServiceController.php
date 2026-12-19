<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Support\Naas;
use Illuminate\Http\Response;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(): View
    {
        return view('pages.services.index', [
            'services' => Naas::services(),
            'page' => \App\Support\Cms::publishedPage('services-index'),
        ]);
    }

    public function show(string $slug): View|Response
    {
        $service = Naas::service($slug);

        if (! $service) {
            abort(404);
        }

        $serviceModel = \App\Models\Service::query()->where('slug', $slug)->first();
        if ($serviceModel && $serviceModel->faqPairs()) {
            $service['faqs'] = $serviceModel->faqPairs();
        }

        $relatedProjects = Project::query()
            ->published()
            ->when(
                str_contains($slug, 'renovation'),
                fn ($q) => $q->orderBy('sort_order'),
                fn ($q) => $q->orderByRaw("CASE WHEN type = 'residential' THEN 0 ELSE 1 END")->orderBy('sort_order')
            )
            ->limit(3)
            ->get();

        return view('pages.services.show', [
            'service' => $service,
            'services' => Naas::services(),
            'relatedProjects' => $relatedProjects,
        ]);
    }
}
