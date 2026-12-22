<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $fillable = [
        'author',
        'origin',
        'platform',
        'tour_name',
        'quote',
        'rating',
        'sort_order',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'origin' => 'array',
            'tour_name' => 'array',
            'quote' => 'array',
        ];
    }
}
