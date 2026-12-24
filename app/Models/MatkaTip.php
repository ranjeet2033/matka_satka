<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MatkaTip extends Model
{
    protected $fillable = [
        'tip_type',
        'market_id',
        'title',
        'tip_date',
        'payload',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'tip_date' => 'date',
        'payload' => 'array',
        'is_active' => 'boolean',
    ];

    public function market(): BelongsTo
    {
        return $this->belongsTo(MatkaMarket::class, 'market_id');
    }
}
