<?php

namespace App\Models;

use App\Models\Concerns\HasCms;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasCms;

    protected $fillable = [
        'title',
        'slug',
        'category',
        'excerpt',
        'body',
        'cover_path',
        'cover_alt',
        'is_published',
        'published_at',
        'seo_title',
        'seo_description',
        'related_service_slug',
        'related_project_slug',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)
            ->where(function (Builder $q) {
                $q->whereNull('published_at')->orWhere('published_at', '<=', now());
            });
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /** Simple paragraphs from plain body text. */
    public function bodyParagraphs(): array
    {
        return collect(preg_split("/\n\s*\n/", trim($this->body)) ?: [])
            ->map(fn ($p) => trim($p))
            ->filter()
            ->values()
            ->all();
    }
}
