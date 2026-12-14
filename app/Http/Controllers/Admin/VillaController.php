<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Villa;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class VillaController extends Controller
{
    public function index(): View
    {
        $villas = Villa::query()->orderBy('sort_order')->orderBy('title')->paginate(20);

        return view('admin.villas.index', compact('villas'));
    }

    public function create(): View
    {
        return view('admin.villas.form', [
            'villa' => new Villa(['is_published' => false, 'status' => 'coming_soon']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = $data['slug'] ?: Str::slug($data['title']);

        $villa = Villa::query()->create($data);
        $this->storeCover($request, $villa);

        return redirect()->route('admin.villas.index')->with('success', 'Villa created.');
    }

    public function edit(Villa $villa): View
    {
        return view('admin.villas.form', compact('villa'));
    }

    public function update(Request $request, Villa $villa): RedirectResponse
    {
        $data = $this->validated($request, $villa->id);
        $data['slug'] = $data['slug'] ?: Str::slug($data['title']);
        $villa->update($data);
        $this->storeCover($request, $villa->fresh());

        if ($request->boolean('remove_cover') && $villa->cover_path) {
            Storage::disk('public')->delete($villa->cover_path);
            $villa->update(['cover_path' => null]);
        }

        return redirect()->route('admin.villas.index')->with('success', 'Villa updated.');
    }

    public function destroy(Villa $villa): RedirectResponse
    {
        if ($villa->cover_path) {
            Storage::disk('public')->delete($villa->cover_path);
        }
        $villa->delete();

        return redirect()->route('admin.villas.index')->with('success', 'Villa deleted.');
    }

    private function storeCover(Request $request, Villa $villa): void
    {
        if (! $request->hasFile('cover')) {
            return;
        }

        if ($villa->cover_path) {
            Storage::disk('public')->delete($villa->cover_path);
        }

        $path = $request->file('cover')->store('villas/'.$villa->slug, 'public');
        $villa->update(['cover_path' => $path]);
    }

    private function validated(Request $request, ?int $ignoreId = null): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'slug' => ['nullable', 'string', 'max:180', Rule::unique('villas', 'slug')->ignore($ignoreId)],
            'location' => ['required', 'string', 'max:255'],
            'plot_size' => ['nullable', 'string', 'max:80'],
            'beds' => ['nullable', 'integer', 'min:0'],
            'baths' => ['nullable', 'integer', 'min:0'],
            'status' => ['required', Rule::in(['available', 'reserved', 'sold', 'coming_soon'])],
            'price_note' => ['nullable', 'string', 'max:160'],
            'summary' => ['required', 'string', 'max:2000'],
            'body' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'seo_title' => ['nullable', 'string', 'max:180'],
            'seo_description' => ['nullable', 'string', 'max:300'],
            'is_published' => ['sometimes', 'boolean'],
            'cover' => ['nullable', 'image', 'max:5120'],
            'remove_cover' => ['sometimes', 'boolean'],
        ]);

        $data['is_published'] = $request->boolean('is_published');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $data['beds'] = isset($data['beds']) ? (int) $data['beds'] : null;
        $data['baths'] = isset($data['baths']) ? (int) $data['baths'] : null;
        unset($data['cover'], $data['remove_cover']);

        return $data;
    }
}
