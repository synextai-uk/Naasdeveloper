<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(): View
    {
        $posts = Post::query()->orderByDesc('published_at')->orderBy('sort_order')->paginate(20);

        return view('admin.posts.index', compact('posts'));
    }

    public function create(): View
    {
        return view('admin.posts.form', [
            'post' => new Post(['is_published' => true, 'published_at' => now()]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = $data['slug'] ?: Str::slug($data['title']);

        if (($data['is_published'] ?? false) && empty($data['published_at'])) {
            $data['published_at'] = now();
        }

        Post::query()->create($data);

        return redirect()->route('admin.posts.index')->with('success', 'Insight published.');
    }

    public function edit(Post $post): View
    {
        return view('admin.posts.form', compact('post'));
    }

    public function update(Request $request, Post $post): RedirectResponse
    {
        $data = $this->validated($request, $post->id);
        $data['slug'] = $data['slug'] ?: Str::slug($data['title']);

        if (($data['is_published'] ?? false) && empty($data['published_at'])) {
            $data['published_at'] = $post->published_at ?? now();
        }

        $post->update($data);

        return redirect()->route('admin.posts.index')->with('success', 'Insight updated.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        $post->delete();

        return redirect()->route('admin.posts.index')->with('success', 'Insight deleted.');
    }

    private function validated(Request $request, ?int $ignoreId = null): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'slug' => ['nullable', 'string', 'max:200', Rule::unique('posts', 'slug')->ignore($ignoreId)],
            'category' => ['nullable', 'string', 'max:80'],
            'excerpt' => ['required', 'string', 'max:500'],
            'body' => ['required', 'string'],
            'cover_path' => ['nullable', 'string', 'max:255'],
            'published_at' => ['nullable', 'date'],
            'seo_title' => ['nullable', 'string', 'max:180'],
            'seo_description' => ['nullable', 'string', 'max:300'],
            'related_service_slug' => ['nullable', 'string', 'max:80'],
            'related_project_slug' => ['nullable', 'string', 'max:180'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_published' => ['sometimes', 'boolean'],
        ]);

        $data['is_published'] = $request->boolean('is_published');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $data['related_service_slug'] = ($data['related_service_slug'] ?? null) ?: null;
        $data['related_project_slug'] = ($data['related_project_slug'] ?? null) ?: null;
        $data['category'] = ($data['category'] ?? null) ?: null;
        $data['cover_path'] = ($data['cover_path'] ?? null) ?: null;
        $data['seo_title'] = ($data['seo_title'] ?? null) ?: null;
        $data['seo_description'] = ($data['seo_description'] ?? null) ?: null;

        return $data;
    }
}
