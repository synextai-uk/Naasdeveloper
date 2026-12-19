<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Support\CmsWriter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(): View
    {
        $posts = Post::query()->with('seoAudit')->orderByDesc('published_at')->orderBy('sort_order')->paginate(20);

        return view('admin.posts.index', compact('posts'));
    }

    public function create(): View
    {
        return view('admin.posts.form', [
            'post' => new Post(['is_published' => true, 'published_at' => now()]),
        ]);
    }

    public function store(Request $request, CmsWriter $writer): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = ($data['slug'] ?? null) ?: Str::slug($data['title']);

        if (($data['is_published'] ?? false) && empty($data['published_at'])) {
            $data['published_at'] = now();
        }

        $post = Post::query()->create($data);
        $this->storeCover($request, $post, $writer);
        $writer->sync($post, $request, $this->auditExtra($post));

        return redirect()->route('admin.posts.edit', $post)->with('success', 'Insight saved.');
    }

    public function edit(Post $post): View
    {
        $post->load(['faqs', 'seo', 'seoAudit']);

        return view('admin.posts.form', compact('post'));
    }

    public function update(Request $request, Post $post, CmsWriter $writer): RedirectResponse
    {
        $data = $this->validated($request, $post->id);
        $data['slug'] = ($data['slug'] ?? null) ?: Str::slug($data['title']);

        if (($data['is_published'] ?? false) && empty($data['published_at'])) {
            $data['published_at'] = $post->published_at ?? now();
        }

        $post->update($data);
        $this->storeCover($request, $post->fresh(), $writer);
        $writer->sync($post->fresh(), $request, $this->auditExtra($post->fresh()));

        return redirect()->route('admin.posts.edit', $post)->with('success', 'Insight updated.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        $post->faqs()->delete();
        $post->seo()->delete();
        $post->seoAudit()->delete();
        $post->delete();

        return redirect()->route('admin.posts.index')->with('success', 'Insight deleted.');
    }

    private function storeCover(Request $request, Post $post, CmsWriter $writer): void
    {
        if ($request->hasFile('cover')) {
            $post->update([
                'cover_path' => $writer->storeUpload($request->file('cover'), 'insights/'.$post->slug, $request->input('cover_alt', $post->title)),
                'cover_alt' => $request->input('cover_alt', $post->title),
            ]);
        }
    }

    private function validated(Request $request, ?int $ignoreId = null): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'slug' => ['nullable', 'string', 'max:200', Rule::unique('posts', 'slug')->ignore($ignoreId)],
            'category' => ['nullable', 'string', 'max:80'],
            'excerpt' => ['required', 'string', 'max:500'],
            'body' => ['required', 'string'],
            'cover_alt' => ['nullable', 'string', 'max:160'],
            'published_at' => ['nullable', 'date'],
            'related_service_slug' => ['nullable', 'string', 'max:80'],
            'related_project_slug' => ['nullable', 'string', 'max:180'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_published' => ['sometimes', 'boolean'],
            'cover' => ['nullable', 'image', 'max:5120'],
        ]);

        $data['is_published'] = $request->boolean('is_published');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        unset($data['cover']);

        return $data;
    }

    private function auditExtra(Post $post): array
    {
        return [
            'body' => trim(($post->excerpt ?? '').' '.($post->body ?? '')),
            'has_image' => filled($post->cover_path),
            'money_page' => false,
            'min_words' => 150,
            'canonical' => route('insights.show', $post),
            'schema_type' => 'Article',
            'internal_links' => 2,
        ];
    }
}
