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
        'status',
        'notes',
    ];
}
