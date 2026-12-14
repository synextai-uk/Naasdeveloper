<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Project;
use App\Support\Naas;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InsightController extends Controller
{
    public function index(Request $request): View
    {
        $category = $request->string('category')->toString();

        $query = Post::query()->published()->orderByDesc('published_at')->orderBy('sort_order');

        if ($category !== '') {
            $query->where('category', $category);
        }

        $posts = $query->paginate(9)->withQueryString();

        $categories = Post::query()
            ->published()
            ->whereNotNull('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        return view('pages.insights.index', compact('posts', 'categories', 'category'));
    }

    public function show(Post $post): View
    {
        abort_unless($post->is_published, 404);

        if ($post->published_at && $post->published_at->isFuture()) {
            abort(404);
        }

        $relatedService = $post->related_service_slug
            ? Naas::service($post->related_service_slug)
            : null;

        $relatedProject = $post->related_project_slug
            ? Project::query()->published()->where('slug', $post->related_project_slug)->first()
            : null;

        $more = Post::query()
            ->published()
            ->where('id', '!=', $post->id)
            ->orderByDesc('published_at')
            ->limit(3)
            ->get();

        return view('pages.insights.show', [
            'post' => $post,
            'relatedService' => $relatedService,
            'relatedServiceSlug' => $post->related_service_slug,
            'relatedProject' => $relatedProject,
            'more' => $more,
        ]);
    }
}
