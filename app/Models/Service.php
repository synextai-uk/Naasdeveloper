<?php

namespace App\Models;

use App\Models\Concerns\HasCms;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasCms;

    protected $fillable = [
        'title',
        'nav',
        'slug',
        'excerpt',
        'who',
        'body',
        'inclusions',
        'outcomes',
        'process_fit',
        'cover_path',
        'is_published',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'inclusions' => 'array',
            'outcomes' => 'array',
            'is_published' => 'boolean',
        ];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function coverUrl(): ?string
    {
        if (! $this->cover_path) {
            return null;
        }

        return str_starts_with($this->cover_path, 'images/')
            ? asset($this->cover_path)
            : asset('storage/'.$this->cover_path);
    }

    /** Shape expected by existing public service views. */
    public function toPublicArray(): array
    {
        return [
            'title' => $this->title,
            'nav' => $this->nav ?: $this->title,
            'excerpt' => $this->excerpt,
            'who' => $this->who,
            'body' => $this->body,
            'inclusions' => $this->inclusions ?? [],
            'outcomes' => $this->outcomes ?? [],
            'process_fit' => $this->process_fit,
            'faqs' => $this->faqPairs(),
            'slug' => $this->slug,
            'cover_path' => $this->cover_path,
            'seo_title' => $this->seoValue('seo_title'),
            'seo_description' => $this->seoValue('seo_description'),
            'h1' => $this->seoValue('h1', $this->title),
        ];
    }
}
