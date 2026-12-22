<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tour extends Model
{
    protected $fillable = [
        'slug',
        'category',
        'featured',
        'sort_order',
        'image',
        'image_alt',
        'badge',
        'title',
        'summary',
        'duration',
        'pickup',
        'group_type',
        'price_eur',
        'price_note',
        'inclusions',
        'itinerary',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'featured' => 'boolean',
            'is_active' => 'boolean',
            'image_alt' => 'array',
            'badge' => 'array',
            'title' => 'array',
            'summary' => 'array',
            'duration' => 'array',
            'pickup' => 'array',
            'group_type' => 'array',
            'price_note' => 'array',
            'inclusions' => 'array',
            'itinerary' => 'array',
        ];
    }
}
