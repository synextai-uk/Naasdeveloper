<?php

namespace App\Models;

use App\Models\Concerns\HasCms;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    use HasCms;

    protected $fillable = [
        'title',
        'slug',
        'type',
        'location',
        'size',
        'summary',
        'body',
        'scope_tags',
        'is_featured',
        'is_published',
        'is_placeholder_media',
        'sort_order',
        'seo_title',
        'seo_description',
        'cover_path',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'scope_tags' => 'array',
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
            'is_placeholder_media' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProjectImage::class)->orderBy('sort_order');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function scopeOfType(Builder $query, ?string $type): Builder
    {
        if ($type && in_array($type, ['residential', 'commercial'], true)) {
            $query->where('type', $type);
        }

        return $query;
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function typeLabel(): string
    {
        return ucfirst($this->type);
    }

    public function metaLine(): string
    {
        return collect([$this->size, $this->location])->filter()->implode(' · ');
    }

    public function coverUrl(): ?string
    {
        if (! $this->cover_path) {
            return null;
        }

        if (str_starts_with($this->cover_path, 'images/')) {
            return asset($this->cover_path);
        }

        return asset('storage/'.$this->cover_path);
    }

    public function hasRealMedia(): bool
    {
        return filled($this->cover_path) || $this->images()->exists();
    }
}
