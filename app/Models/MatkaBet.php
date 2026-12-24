<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MatkaBet extends Model
{
    protected $fillable = [
        'user_id',
        'market_id',
        'bet_date',
        'session',
        'game_type',
        'digit',
        'amount',
        'potential_win',
        'status',
        'win_amount',
    ];

    protected $casts = [
        'bet_date' => 'date',
        'amount' => 'decimal:2',
        'potential_win' => 'decimal:2',
        'win_amount' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function market(): BelongsTo
    {
        return $this->belongsTo(MatkaMarket::class, 'market_id');
    }
}
