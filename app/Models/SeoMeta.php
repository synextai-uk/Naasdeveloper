<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class SeoMeta extends Model
{
    protected $table = 'seo_meta';

    protected $fillable = [
        'focus_keyword',
        'secondary_keywords',
        'seo_title',
        'seo_description',
        'h1',
        'canonical',
        'robots',
        'og_title',
        'og_description',
        'og_image',
        'schema_type',
        'breadcrumb_label',
    ];

    public function seoable(): MorphTo
    {
        return $this->morphTo();
    }
}
