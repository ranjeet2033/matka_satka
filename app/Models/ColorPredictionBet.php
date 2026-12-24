<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ColorPredictionBet extends Model
{
    use HasFactory;

    protected $table = 'color_prediction_bets';

    protected $fillable = [
        'bet_uid',
        'round_id',
        'user_id',
        'room',
        'bet_type',
        'bet_value',
        'amount',
        'fee_amount',
        'effective_amount',
        'multiplier',
        'payout_amount',
        'status',
        'settled_at',
    ];

    protected $casts = [
        'amount' => 'integer',
        'fee_amount' => 'integer',
        'effective_amount' => 'integer',
        'multiplier' => 'decimal:2',
        'payout_amount' => 'integer',
        'settled_at' => 'datetime',
    ];

    public function round()
    {
        return $this->belongsTo(ColorPredictionRound::class, 'round_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
