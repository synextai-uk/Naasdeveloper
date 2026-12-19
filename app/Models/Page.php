<?php

namespace App\Models;

use App\Models\Concerns\HasCms;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    use HasCms;

    protected $fillable = [
        'key',
        'type',
        'slug',
        'path',
        'title',
        'group',
        'is_system',
        'is_published',
        'sort_order',
        'content',
    ];

    protected function casts(): array
    {
        return [
            'is_system' => 'boolean',
            'is_published' => 'boolean',
            'content' => 'array',
        ];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function scopeOfType(Builder $query, string $type): Builder
    {
        return $query->where('type', $type);
    }

    public function field(string $key, mixed $fallback = null): mixed
    {
        $value = data_get($this->content, $key);

        return $value === null || $value === '' ? $fallback : $value;
    }

    public function publicUrl(): string
    {
        return url($this->path);
    }
}
