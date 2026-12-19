<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Project;
use App\Support\Cms;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $featured = Project::query()
            ->published()
            ->featured()
            ->orderBy('sort_order')
            ->limit(3)
            ->get();

        if ($featured->isEmpty()) {
            $featured = Project::query()
                ->published()
                ->orderBy('sort_order')
                ->limit(3)
                ->get();
        }

        $insights = Post::query()
            ->published()
            ->orderByDesc('published_at')
            ->limit(3)
            ->get();

        return view('pages.home', [
            'featured' => $featured,
            'insights' => $insights,
            'services' => Cms::services(),
            'steps' => config('naas.process_steps'),
            'commitments' => config('naas.commitments'),
            'page' => Cms::publishedPage('home'),
        ]);
    }
}
