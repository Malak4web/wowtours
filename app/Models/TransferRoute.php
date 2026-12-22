<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransferRoute extends Model
{
    protected $fillable = [
        'slug',
        'sort_order',
        'region',
        'drive_time',
        'one_way_eur',
        'round_trip_eur',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'region' => 'array',
            'drive_time' => 'array',
        ];
    }
}
