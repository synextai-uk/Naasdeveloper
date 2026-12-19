<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\ProjectImage;
use App\Support\CmsWriter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(Request $request): View
    {
        $projects = Project::query()
            ->with('seoAudit')
            ->when($request->string('q')->toString(), fn ($q, $term) => $q->where('title', 'like', '%'.$term.'%'))
            ->when($request->string('type')->toString(), fn ($q, $type) => $q->where('type', $type))
            ->orderBy('sort_order')
            ->orderBy('title')
            ->paginate(20)
            ->withQueryString();

        return view('admin.projects.index', compact('projects'));
    }

    public function create(): View
    {
        return view('admin.projects.form', [
            'project' => new Project(['is_published' => true, 'is_placeholder_media' => true, 'type' => 'residential']),
        ]);
    }

    public function store(Request $request, CmsWriter $writer): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = ($data['slug'] ?? null) ?: Str::slug($data['title']);
        $data['scope_tags'] = $this->parseTags($request->input('scope_tags_text'));
        $data['published_at'] = ($data['is_published'] ?? false) ? now() : null;

        $project = Project::query()->create($data);
        $this->storeMedia($request, $project, $writer);
        $writer->sync($project, $request, $this->auditExtra($project));

        return redirect()->route('admin.projects.edit', $project)->with('success', 'Project created.');
    }

    public function edit(Project $project): View
    {
        $project->load(['images', 'faqs', 'seo', 'seoAudit']);

        return view('admin.projects.form', compact('project'));
    }

    public function update(Request $request, Project $project, CmsWriter $writer): RedirectResponse
    {
        $data = $this->validated($request, $project->id);
        $data['slug'] = ($data['slug'] ?? null) ?: Str::slug($data['title']);
        $data['scope_tags'] = $this->parseTags($request->input('scope_tags_text'));

        if (($data['is_published'] ?? false) && ! $project->published_at) {
            $data['published_at'] = now();
        }

        $project->update($data);
        $this->storeMedia($request, $project->fresh(), $writer);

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

        $writer->sync($project->fresh(['images', 'faqs', 'seo']), $request, $this->auditExtra($project->fresh()));

        return redirect()->route('admin.projects.edit', $project)->with('success', 'Project updated.');
    }

    public function destroy(Project $project): RedirectResponse
    {
        if ($project->cover_path) {
            Storage::disk('public')->delete($project->cover_path);
        }
        foreach ($project->images as $image) {
            Storage::disk('public')->delete($image->path);
        }
        $project->faqs()->delete();
        $project->seo()->delete();
        $project->seoAudit()->delete();
        $project->delete();

        return redirect()->route('admin.projects.index')->with('success', 'Project deleted.');
    }

    private function storeMedia(Request $request, Project $project, CmsWriter $writer): void
    {
        if ($request->hasFile('cover')) {
            if ($project->cover_path) {
                Storage::disk('public')->delete($project->cover_path);
            }
            $path = $writer->storeUpload($request->file('cover'), 'projects/'.$project->slug, $request->input('cover_alt', $project->title));
            $project->update([
                'cover_path' => $path,
                'is_placeholder_media' => false,
            ]);
        }

        if ($request->hasFile('gallery')) {
            $sort = (int) ($project->images()->max('sort_order') ?? 0);
            foreach ($request->file('gallery') as $file) {
                $sort += 10;
                $path = $writer->storeUpload($file, 'projects/'.$project->slug, $project->title);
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
            'is_featured' => ['sometimes', 'boolean'],
            'is_published' => ['sometimes', 'boolean'],
            'is_placeholder_media' => ['sometimes', 'boolean'],
            'cover' => ['nullable', 'image', 'max:5120'],
            'gallery' => ['nullable', 'array'],
            'gallery.*' => ['image', 'max:5120'],
        ]);

        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_published'] = $request->boolean('is_published');
        $data['is_placeholder_media'] = $request->boolean('is_placeholder_media');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        unset($data['cover'], $data['gallery']);

        return $data;
    }

    private function parseTags(?string $text): array
    {
        if (! $text) {
            return [];
        }

        return collect(explode(',', $text))->map(fn ($t) => trim($t))->filter()->values()->all();
    }

    private function auditExtra(Project $project): array
    {
        return [
            'body' => trim(($project->summary ?? '').' '.($project->body ?? '')),
            'has_image' => $project->hasRealMedia(),
            'alts_ok' => $project->hasRealMedia(),
            'money_page' => true,
            'min_words' => 80,
            'canonical' => route('projects.show', $project),
            'internal_links' => 2,
        ];
    }
}
