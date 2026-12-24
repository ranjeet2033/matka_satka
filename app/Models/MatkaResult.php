<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MatkaResult extends Model
{
    protected $fillable = [
        'market_id',
        'result_date',
        'slot_label',
        'open_patti',
        'open_ank',
        'jodi',
        'close_patti',
        'close_ank',
        'is_holiday',
    ];

    protected $casts = [
        'result_date' => 'date',
        'is_holiday' => 'boolean',
    ];

    public function market(): BelongsTo
    {
        return $this->belongsTo(MatkaMarket::class, 'market_id');
    }
}
