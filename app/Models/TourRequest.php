<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TourRequest extends Model
{
    protected $fillable = [
        'name',
        'phone',
        'email',
        'tour_intent',
        'preferred_slot',
        'attendees',
        'project_type',
        'location',
        'plot_size',
        'service',
        'message',
        'preferred_contact',
        'source_url',
        'status',
        'confirmed_slot',
        'notes',
        'is_read',
        'ip',
        'user_agent',
    ];

    protected function casts(): array
    {
        return [
            'is_read' => 'boolean',
        ];
    }

    public function intentLabel(): string
    {
        return config('naas_content.tour_intents.'.$this->tour_intent, $this->tour_intent ?: '—');
    }
}
