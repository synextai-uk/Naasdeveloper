<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use App\Models\Post;
use App\Models\Project;
use App\Models\Villa;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'projectCount' => Project::query()->count(),
            'publishedCount' => Project::query()->published()->count(),
            'postCount' => Post::query()->published()->count(),
            'leadCount' => Lead::query()->where('status', 'new')->count(),
            'villaCount' => Villa::query()->count(),
            'publishedVillaCount' => Villa::query()->published()->count(),
            'mediaReadyCount' => Project::query()->where('is_placeholder_media', false)->count(),
            'recentLeads' => Lead::query()->latest()->limit(5)->get(),
        ]);
    }
}
