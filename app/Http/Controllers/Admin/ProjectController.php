<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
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
        return view('admin.projects.form', ['project' => new Project(['is_published' => true, 'is_placeholder_media' => true])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = $data['slug'] ?: Str::slug($data['title']);
        $data['scope_tags'] = $this->parseTags($request->input('scope_tags_text'));
        $data['published_at'] = ($data['is_published'] ?? false) ? now() : null;

        Project::query()->create($data);

        return redirect()->route('admin.projects.index')->with('success', 'Project created.');
    }

    public function edit(Project $project): View
    {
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

        return redirect()->route('admin.projects.index')->with('success', 'Project updated.');
    }

    public function destroy(Project $project): RedirectResponse
    {
        $project->delete();

        return redirect()->route('admin.projects.index')->with('success', 'Project deleted.');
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
        ]);

        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_published'] = $request->boolean('is_published');
        $data['is_placeholder_media'] = $request->boolean('is_placeholder_media');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        unset($data['scope_tags_text']);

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
