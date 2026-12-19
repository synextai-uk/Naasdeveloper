<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    protected $fillable = [
        'name',
        'phone',
        'email',
        'project_type',
        'location',
        'plot_size',
        'service',
        'message',
        'preferred_contact',
        'source_url',
        'form_origin',
        'is_read',
        'ip',
        'user_agent',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'is_read' => 'boolean',
        ];
    }
}
