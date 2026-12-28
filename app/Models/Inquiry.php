<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inquiry extends Model
{
    protected $fillable = [
        'reference_code',
        'language',
        'guest_name',
        'guest_email',
        'guest_phone',
        'region',
        'hotel',
        'item_requested',
        'preferred_date',
        'guests_count',
        'notes',
        'channel',
        'status',
        'gclid',
        'utm_source',
        'utm_medium',
        'utm_campaign',
        'utm_term',
        'landing_page',
        'estimated_value_eur',
    ];

    protected function casts(): array
    {
        return [
            'preferred_date' => 'date',
            'guests_count' => 'integer',
            'estimated_value_eur' => 'integer',
        ];
    }
}
