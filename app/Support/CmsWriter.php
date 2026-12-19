<?php

namespace App\Support;

use App\Models\Media;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CmsWriter
{
    public function __construct(private SeoAuditEngine $audit) {}

    public function sync(Model $model, Request $request, array $auditExtra = []): array
    {
        $this->syncFaqs($model, $request);
        $this->syncSeo($model, $request);

        $payload = $this->audit->payloadFromModel($model->fresh(['seo', 'faqs']), $auditExtra);

        return $this->audit->persist($model, $payload);
    }

    public function syncFaqs(Model $model, Request $request): void
    {
        $rows = collect($request->input('faqs', []))
            ->map(function ($row) {
                return [
                    'question' => trim((string) ($row['question'] ?? $row['q'] ?? '')),
                    'answer' => trim((string) ($row['answer'] ?? $row['a'] ?? '')),
                ];
            })
            ->filter(fn ($row) => $row['question'] !== '' && $row['answer'] !== '')
            ->values();

        $model->faqs()->delete();

        foreach ($rows as $index => $row) {
            $model->faqs()->create([
                'question' => $row['question'],
                'answer' => $row['answer'],
                'sort_order' => $index,
            ]);
        }
    }

    public function syncSeo(Model $model, Request $request): void
    {
        $data = $request->validate([
            'focus_keyword' => ['nullable', 'string', 'max:120'],
            'secondary_keywords' => ['nullable', 'string', 'max:255'],
            'seo_title' => ['nullable', 'string', 'max:180'],
            'seo_description' => ['nullable', 'string', 'max:320'],
            'h1' => ['nullable', 'string', 'max:180'],
            'canonical' => ['nullable', 'string', 'max:255'],
            'robots' => ['nullable', 'string', 'max:40'],
            'og_title' => ['nullable', 'string', 'max:180'],
            'og_description' => ['nullable', 'string', 'max:320'],
            'og_image' => ['nullable', 'string', 'max:255'],
            'schema_type' => ['nullable', 'string', 'max:40'],
            'breadcrumb_label' => ['nullable', 'string', 'max:80'],
            'og_image_file' => ['nullable', 'image', 'max:5120'],
        ]);

        if ($request->hasFile('og_image_file')) {
            $data['og_image'] = $this->storeUpload($request->file('og_image_file'), 'seo');
        }

        unset($data['og_image_file']);

        $data['robots'] = ($data['robots'] ?? null) ?: 'index,follow';
        $data['og_title'] = ($data['og_title'] ?? null) ?: ($data['seo_title'] ?? null);
        $data['og_description'] = ($data['og_description'] ?? null) ?: ($data['seo_description'] ?? null);

        $model->seo()->updateOrCreate([], $data);

        if (in_array('seo_title', $model->getFillable(), true)) {
            $model->forceFill([
                'seo_title' => $data['seo_title'] ?? $model->seo_title,
                'seo_description' => $data['seo_description'] ?? $model->seo_description,
            ])->save();
        }
    }

    public function storeUpload(UploadedFile $file, string $folder, ?string $alt = null): string
    {
        $path = $file->store($folder, 'public');

        Media::query()->create([
            'disk' => 'public',
            'path' => $path,
            'original_name' => $file->getClientOriginalName(),
            'mime' => $file->getClientMimeType(),
            'size' => $file->getSize() ?: 0,
            'alt' => $alt ?: pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME),
            'uploaded_by' => auth()->id(),
        ]);

        return $path;
    }

    public function deleteStored(?string $path): void
    {
        if ($path && ! str_starts_with($path, 'images/')) {
            Storage::disk('public')->delete($path);
        }
    }

    public static function uniqueSlug(string $title, string $table, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'item';
        $slug = $base;
        $i = 2;

        while (\Illuminate\Support\Facades\DB::table($table)
            ->where('slug', $slug)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = $base.'-'.$i;
            $i++;
        }

        return $slug;
    }
}
