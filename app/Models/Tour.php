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
        'overview',
        'duration',
        'pickup',
        'group_type',
        'price_eur',
        'price_note',
        'price_tiers',
        'child_policy',
        'pickup_note',
        'inclusions',
        'exclusions',
        'itinerary',
        'good_to_know',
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
            'overview' => 'array',
            'duration' => 'array',
            'pickup' => 'array',
            'group_type' => 'array',
            'price_note' => 'array',
            'price_tiers' => 'array',
            'child_policy' => 'array',
            'pickup_note' => 'array',
            'inclusions' => 'array',
            'exclusions' => 'array',
            'itinerary' => 'array',
            'good_to_know' => 'array',
        ];
    }
}
