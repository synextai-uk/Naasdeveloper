<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Media extends Model
{
    protected $table = 'media';

    protected $fillable = [
        'disk',
        'path',
        'original_name',
        'mime',
        'size',
        'alt',
        'uploaded_by',
    ];

    public function url(): string
    {
        return asset('storage/'.$this->path);
    }
}
