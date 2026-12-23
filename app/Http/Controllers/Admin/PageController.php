<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Support\CmsWriter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PageController extends Controller
{
    public function index(Request $request): View
    {
        $pages = Page::query()
            ->with('seoAudit')
            ->when($request->string('group')->toString(), fn ($q, $group) => $q->where('group', $group))
            ->when($request->string('type')->toString(), fn ($q, $type) => $q->where('type', $type))
            ->when($request->string('q')->toString(), fn ($q, $term) => $q->where('title', 'like', '%'.$term.'%'))
            ->orderBy('group')
            ->orderBy('sort_order')
            ->orderBy('title')
            ->paginate(40)
            ->withQueryString();

        return view('admin.pages.index', compact('pages'));
    }

    public function create(Request $request): View
    {
        $type = $request->string('type')->toString() ?: 'guide';
        abort_unless(in_array($type, ['location', 'guide', 'cost', 'compare', 'checklist'], true), 404);

        return view('admin.pages.form', [
            'page' => new Page([
                'type' => $type,
                'group' => 'collections',
                'is_system' => false,
                'is_published' => true,
                'content' => ['sections' => []],
            ]),
        ]);
    }

    public function store(Request $request, CmsWriter $writer): RedirectResponse
    {
        $data = $this->validated($request);
        $page = Page::query()->create($data);
        $writer->sync($page, $request, $this->auditExtra($page));

        return redirect()->route('admin.pages.edit', $page)->with('success', 'Page created.');
    }

    public function edit(Page $page): View
    {
        $page->load(['faqs', 'seo', 'seoAudit']);

        return view('admin.pages.form', compact('page'));
    }

    public function update(Request $request, Page $page, CmsWriter $writer): RedirectResponse
    {
        $page->update($this->validated($request, $page));
        $writer->sync($page->fresh(), $request, $this->auditExtra($page->fresh()));

        return redirect()->route('admin.pages.edit', $page)->with('success', 'Page updated.');
    }

    public function destroy(Page $page): RedirectResponse
    {
        abort_if($page->is_system, 403);
        $page->faqs()->delete();
        $page->seo()->delete();
        $page->seoAudit()->delete();
        $page->delete();

        return redirect()->route('admin.pages.index')->with('success', 'Page deleted.');
    }

    private function validated(Request $request, ?Page $page = null): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'slug' => ['nullable', 'string', 'max:180'],
            'path' => ['nullable', 'string', 'max:180'],
            'hero_title' => ['nullable', 'string', 'max:240'],
            'hero_support' => ['nullable', 'string'],
            'body' => ['nullable', 'string'],
            'excerpt' => ['nullable', 'string'],
            'direct_answer' => ['nullable', 'string'],
            'sections' => ['nullable', 'array'],
            'sections.*.h' => ['nullable', 'string', 'max:180'],
            'sections.*.p' => ['nullable', 'string'],
            'content_json' => ['nullable', 'string'],
            'is_published' => ['sometimes', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'type' => ['nullable', Rule::in(['system', 'location', 'guide', 'cost', 'compare', 'checklist'])],
        ]);

        $content = $page?->content ?? [];
        if ($request->filled('content_json')) {
            $decoded = json_decode($request->string('content_json')->toString(), true);
            if (is_array($decoded)) {
                $content = $decoded;
            }
        }

        foreach (['hero_title', 'hero_support', 'body', 'excerpt', 'direct_answer'] as $field) {
            if ($request->exists($field)) {
                $content[$field] = $data[$field] ?? '';
            }
        }

        if ($request->exists('sections')) {
            $content['sections'] = collect($data['sections'] ?? [])
                ->filter(fn ($row) => filled($row['h'] ?? null) || filled($row['p'] ?? null))
                ->values()
                ->all();
        }

        $type = $page?->type ?: ($data['type'] ?? 'guide');
        $slug = ($data['slug'] ?? null) ?: Str::slug($data['title']);
        $isSystem = $page?->is_system ?? false;

        return [
            'key' => $page?->key ?: $type.'-'.$slug,
            'type' => $type,
            'slug' => $isSystem ? $page->slug : $slug,
            'path' => $isSystem ? $page->path : (($data['path'] ?? null) ?: $this->pathFor($type, $slug)),
            'title' => $data['title'],
            'group' => $page?->group ?: ($isSystem ? 'core' : 'collections'),
            'is_system' => $isSystem,
            'is_published' => $request->boolean('is_published'),
            'sort_order' => (int) ($data['sort_order'] ?? 0),
            'content' => $content,
        ];
    }

    private function pathFor(string $type, string $slug): string
    {
        return match ($type) {
            'location' => '/locations/'.$slug,
            'guide' => '/guides/'.$slug,
            'cost' => '/construction-cost-islamabad/'.$slug,
            'compare' => '/compare/'.$slug,
            'checklist' => '/checklists/'.$slug,
            default => '/'.$slug,
        };
    }

    private function auditExtra(Page $page): array
    {
        $content = $page->content ?? [];
        $body = collect($content)->flatten()->filter(fn ($v) => is_string($v))->implode(' ');

        return [
            'body' => $body,
            'h1' => $page->seoValue('h1') ?: ($content['hero_title'] ?? $page->title),
            'canonical' => $page->publicUrl(),
            'money_page' => in_array($page->key, ['home', 'contact', 'tour', 'costs-index', 'services-index'], true) || in_array($page->type, ['cost', 'location'], true),
            'min_words' => in_array($page->group, ['legal'], true) ? 80 : 120,
            'has_image' => true,
            'alts_ok' => true,
            'internal_links' => 2,
        ];
    }
}
