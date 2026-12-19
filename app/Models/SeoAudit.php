<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class SeoAudit extends Model
{
    protected $fillable = [
        'score',
        'checks',
    ];

    protected function casts(): array
    {
        return [
            'checks' => 'array',
        ];
    }

    public function auditable(): MorphTo
    {
        return $this->morphTo();
    }
}
