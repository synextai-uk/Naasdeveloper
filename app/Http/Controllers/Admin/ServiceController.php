<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Support\CmsWriter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(): View
    {
        $services = Service::query()->with('seoAudit')->orderBy('sort_order')->orderBy('title')->paginate(20);

        return view('admin.services.index', compact('services'));
    }

    public function create(): View
    {
        return view('admin.services.form', [
            'service' => new Service(['is_published' => true]),
        ]);
    }

    public function store(Request $request, CmsWriter $writer): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = ($data['slug'] ?? null) ?: Str::slug($data['title']);
        $service = Service::query()->create($data);
        $this->storeCover($request, $service, $writer);
        $writer->sync($service, $request, $this->auditExtra($service));

        return redirect()->route('admin.services.edit', $service)->with('success', 'Service created.');
    }

    public function edit(Service $service): View
    {
        $service->load(['faqs', 'seo', 'seoAudit']);

        return view('admin.services.form', compact('service'));
    }

    public function update(Request $request, Service $service, CmsWriter $writer): RedirectResponse
    {
        $data = $this->validated($request, $service->id);
        $data['slug'] = ($data['slug'] ?? null) ?: Str::slug($data['title']);
        $service->update($data);
        $this->storeCover($request, $service->fresh(), $writer);
        $writer->sync($service->fresh(), $request, $this->auditExtra($service->fresh()));

        return redirect()->route('admin.services.edit', $service)->with('success', 'Service updated.');
    }

    public function destroy(Service $service): RedirectResponse
    {
        $service->faqs()->delete();
        $service->seo()->delete();
        $service->seoAudit()->delete();
        $service->delete();

        return redirect()->route('admin.services.index')->with('success', 'Service deleted.');
    }

    private function storeCover(Request $request, Service $service, CmsWriter $writer): void
    {
        if ($request->hasFile('cover')) {
            $service->update([
                'cover_path' => $writer->storeUpload($request->file('cover'), 'services/'.$service->slug, $service->title),
            ]);
        }
    }

    private function validated(Request $request, ?int $ignoreId = null): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'nav' => ['nullable', 'string', 'max:160'],
            'slug' => ['nullable', 'string', 'max:180', Rule::unique('services', 'slug')->ignore($ignoreId)],
            'excerpt' => ['required', 'string', 'max:500'],
            'who' => ['nullable', 'string'],
            'body' => ['nullable', 'string'],
            'inclusions_text' => ['nullable', 'string'],
            'outcomes_text' => ['nullable', 'string'],
            'process_fit' => ['nullable', 'string', 'max:180'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_published' => ['sometimes', 'boolean'],
            'cover' => ['nullable', 'image', 'max:5120'],
        ]);

        $data['inclusions'] = $this->lines($request->input('inclusions_text'));
        $data['outcomes'] = $this->lines($request->input('outcomes_text'));
        $data['is_published'] = $request->boolean('is_published');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $data['nav'] = ($data['nav'] ?? null) ?: $data['title'];
        unset($data['inclusions_text'], $data['outcomes_text'], $data['cover']);

        return $data;
    }

    private function lines(?string $text): array
    {
        return collect(preg_split('/\r\n|\r|\n/', (string) $text))->map(fn ($l) => trim($l))->filter()->values()->all();
    }

    private function auditExtra(Service $service): array
    {
        return [
            'body' => trim(($service->excerpt ?? '').' '.($service->who ?? '').' '.($service->body ?? '').' '.implode(' ', $service->inclusions ?? [])),
            'has_image' => filled($service->cover_path),
            'money_page' => true,
            'min_words' => 80,
            'canonical' => route('services.show', $service->slug),
            'internal_links' => 2,
            'schema_type' => 'Service',
        ];
    }
}
