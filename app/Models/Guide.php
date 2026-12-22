<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Guide extends Model
{
    protected $fillable = [
        'slug',
        'type',
        'sort_order',
        'image',
        'title',
        'summary',
        'sections',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'title' => 'array',
            'summary' => 'array',
            'sections' => 'array',
        ];
    }
}
