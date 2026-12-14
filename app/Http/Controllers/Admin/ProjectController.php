<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\ProjectImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(): View
    {
        $projects = Project::query()->orderBy('sort_order')->orderBy('title')->paginate(20);

        return view('admin.projects.index', compact('projects'));
    }

    public function create(): View
    {
        return view('admin.projects.form', [
            'project' => new Project(['is_published' => true, 'is_placeholder_media' => true]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = $data['slug'] ?: Str::slug($data['title']);
        $data['scope_tags'] = $this->parseTags($request->input('scope_tags_text'));
        $data['published_at'] = ($data['is_published'] ?? false) ? now() : null;

        $project = Project::query()->create($data);
        $this->storeMedia($request, $project);

        return redirect()->route('admin.projects.index')->with('success', 'Project created.');
    }

    public function edit(Project $project): View
    {
        $project->load('images');

        return view('admin.projects.form', compact('project'));
    }

    public function update(Request $request, Project $project): RedirectResponse
    {
        $data = $this->validated($request, $project->id);
        $data['slug'] = $data['slug'] ?: Str::slug($data['title']);
        $data['scope_tags'] = $this->parseTags($request->input('scope_tags_text'));

        if (($data['is_published'] ?? false) && ! $project->published_at) {
            $data['published_at'] = now();
        }

        $project->update($data);
        $this->storeMedia($request, $project->fresh());

        if ($request->boolean('remove_cover') && $project->cover_path) {
            Storage::disk('public')->delete($project->cover_path);
            $project->update(['cover_path' => null]);
        }

        foreach ((array) $request->input('remove_images', []) as $imageId) {
            $image = $project->images()->whereKey($imageId)->first();
            if ($image) {
                Storage::disk('public')->delete($image->path);
                $image->delete();
            }
        }

        $project->refresh();
        if ($project->hasRealMedia()) {
            $project->update(['is_placeholder_media' => false]);
        }

        return redirect()->route('admin.projects.index')->with('success', 'Project updated.');
    }

    public function destroy(Project $project): RedirectResponse
    {
        if ($project->cover_path) {
            Storage::disk('public')->delete($project->cover_path);
        }
        foreach ($project->images as $image) {
            Storage::disk('public')->delete($image->path);
        }
        $project->delete();

        return redirect()->route('admin.projects.index')->with('success', 'Project deleted.');
    }

    private function storeMedia(Request $request, Project $project): void
    {
        if ($request->hasFile('cover')) {
            if ($project->cover_path) {
                Storage::disk('public')->delete($project->cover_path);
            }
            $path = $request->file('cover')->store('projects/'.$project->slug, 'public');
            $project->update([
                'cover_path' => $path,
                'is_placeholder_media' => false,
            ]);
        }

        if ($request->hasFile('gallery')) {
            $sort = (int) ($project->images()->max('sort_order') ?? 0);
            foreach ($request->file('gallery') as $file) {
                $sort += 10;
                $path = $file->store('projects/'.$project->slug, 'public');
                ProjectImage::query()->create([
                    'project_id' => $project->id,
                    'path' => $path,
                    'alt' => $project->title,
                    'sort_order' => $sort,
                ]);
            }
            $project->update(['is_placeholder_media' => false]);
        }
    }

    private function validated(Request $request, ?int $ignoreId = null): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'slug' => ['nullable', 'string', 'max:180', Rule::unique('projects', 'slug')->ignore($ignoreId)],
            'type' => ['required', Rule::in(['residential', 'commercial'])],
            'location' => ['required', 'string', 'max:255'],
            'size' => ['nullable', 'string', 'max:80'],
            'summary' => ['required', 'string', 'max:2000'],
            'body' => ['nullable', 'string'],
            'scope_tags_text' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'seo_title' => ['nullable', 'string', 'max:180'],
            'seo_description' => ['nullable', 'string', 'max:300'],
            'is_featured' => ['sometimes', 'boolean'],
            'is_published' => ['sometimes', 'boolean'],
            'is_placeholder_media' => ['sometimes', 'boolean'],
            'cover' => ['nullable', 'image', 'max:5120'],
            'gallery' => ['nullable', 'array'],
            'gallery.*' => ['image', 'max:5120'],
            'remove_cover' => ['sometimes', 'boolean'],
            'remove_images' => ['nullable', 'array'],
            'remove_images.*' => ['integer'],
        ]);

        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_published'] = $request->boolean('is_published');
        $data['is_placeholder_media'] = $request->boolean('is_placeholder_media');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        unset($data['scope_tags_text'], $data['cover'], $data['gallery'], $data['remove_cover'], $data['remove_images']);

        return $data;
    }

    private function parseTags(?string $text): array
    {
        if (! $text) {
            return [];
        }

        return collect(explode(',', $text))
            ->map(fn ($t) => trim($t))
            ->filter()
            ->values()
            ->all();
    }
}
