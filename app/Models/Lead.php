<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    protected $fillable = [
        'name',
        'business_name',
        'whatsapp',
        'product_type',
        'scheme_interest',
        'message',
        'consent_at',
        'utm_source',
        'utm_medium',
        'utm_campaign',
        'ip_hash',
        'user_agent',
    ];

    protected function casts(): array
    {
        return [
            'consent_at' => 'datetime',
        ];
    }
}
