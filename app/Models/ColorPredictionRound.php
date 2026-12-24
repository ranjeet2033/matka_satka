<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ColorPredictionRound extends Model
{
    use HasFactory;

    protected $table = 'color_prediction_rounds';

    protected $fillable = [
        'room',
        'period_number',
        'slot_index',
        'duration_seconds',
        'started_at',
        'ends_at',
        'settled_at',
        'status',
        'result_number',
        'result_color',
        'result_size',
        'admin_preset_number',
        'result_source',
        'set_by_admin_id',
        'total_bets_count',
        'total_bet_amount',
        'total_payout_amount',
    ];

    protected $casts = [
        'slot_index' => 'integer',
        'duration_seconds' => 'integer',
        'started_at' => 'datetime',
        'ends_at' => 'datetime',
        'settled_at' => 'datetime',
        'result_number' => 'integer',
        'admin_preset_number' => 'integer',
        'total_bets_count' => 'integer',
        'total_bet_amount' => 'integer',
        'total_payout_amount' => 'integer',
    ];

    public function bets()
    {
        return $this->hasMany(ColorPredictionBet::class, 'round_id');
    }

    public function setByAdmin()
    {
        return $this->belongsTo(User::class, 'set_by_admin_id');
    }

    /**
     * Derive standard WinGo color & size attributes from a winning number (0-9).
     */
    public static function resolveOutcomeAttributes(int $number): array
    {
        $color = match ($number) {
            0 => 'red_violet',
            5 => 'green_violet',
            1, 3, 7, 9 => 'green',
            default => 'red',
        };

        $size = $number >= 5 ? 'big' : 'small';

        return [
            'number' => $number,
            'color' => $color,
            'size' => $size,
        ];
    }
}
