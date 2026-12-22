<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Destination extends Model
{
    protected $fillable = [
        'slug',
        'sort_order',
        'image',
        'name',
        'tagline',
        'description',
        'transfer_time',
        'transfer_from_eur',
        'highlights',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'name' => 'array',
            'tagline' => 'array',
            'description' => 'array',
            'transfer_time' => 'array',
            'highlights' => 'array',
        ];
    }
}
