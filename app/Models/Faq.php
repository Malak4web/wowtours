<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    protected $fillable = [
        'slug',
        'sort_order',
        'question',
        'answer',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'question' => 'array',
            'answer' => 'array',
        ];
    }
}
