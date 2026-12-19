<?php

namespace App\Models;

use App\Models\Concerns\HasCms;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Villa extends Model
{
    use HasCms;

    protected $fillable = [
        'title',
        'slug',
        'location',
        'plot_size',
        'beds',
        'baths',
        'status',
        'price_note',
        'summary',
        'body',
        'is_published',
        'sort_order',
        'seo_title',
        'seo_description',
        'cover_path',
    ];

    protected function casts(): array
    {
        return [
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
}
