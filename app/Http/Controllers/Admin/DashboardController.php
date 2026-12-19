<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use App\Models\Page;
use App\Models\Post;
use App\Models\Project;
use App\Models\SeoAudit;
use App\Models\Service;
use App\Models\TourRequest;
use App\Models\Villa;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $avgScore = (int) round((float) SeoAudit::query()->avg('score'));

        return view('admin.dashboard', [
            'projectCount' => Project::query()->count(),
            'publishedCount' => Project::query()->published()->count(),
            'serviceCount' => Service::query()->count(),
            'pageCount' => Page::query()->count(),
            'postCount' => Post::query()->published()->count(),
            'leadCount' => Lead::query()->where('status', 'new')->count(),
            'tourCount' => TourRequest::query()->where('status', 'new')->count(),
            'villaCount' => Villa::query()->count(),
            'publishedVillaCount' => Villa::query()->published()->count(),
            'mediaReadyCount' => Project::query()->where('is_placeholder_media', false)->count(),
            'avgScore' => $avgScore,
            'lowScoreCount' => SeoAudit::query()->where('score', '<', 80)->count(),
            'recentLeads' => Lead::query()->latest()->limit(5)->get(),
            'recentTours' => TourRequest::query()->latest()->limit(5)->get(),
            'lowScores' => SeoAudit::query()->with('auditable')->where('score', '<', 80)->orderBy('score')->limit(6)->get(),
        ]);
    }
}
