<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MatkaMarket extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'category',
        'open_time',
        'close_time',
        'schedule',
        'is_highlighted',
        'is_live',
        'is_active',
        'sort_order',
        'current_open_patti',
        'current_jodi',
        'current_close_patti',
        'prev_jodi',
        'final_ank',
        'last_result_date',
    ];

    protected $casts = [
        'is_highlighted' => 'boolean',
        'is_live' => 'boolean',
        'is_active' => 'boolean',
        'last_result_date' => 'date',
    ];

    public function results(): HasMany
    {
        return $this->hasMany(MatkaResult::class, 'market_id');
    }

    public function bets(): HasMany
    {
        return $this->hasMany(MatkaBet::class, 'market_id');
    }

    public function chartUrl(): string
    {
        if ($this->category === 'delhi') {
            return url('/' . $this->slug . '-satta-chart');
        }
        if ($this->category === 'starline') {
            return url('/' . $this->slug . '-chart');
        }
        return url('/' . $this->slug . '-matka-chart');
    }

    public function formattedOpenPatti(): string
    {
        return $this->formatSpaced($this->current_open_patti ?: '***');
    }

    public function formattedClosePatti(): string
    {
        return $this->formatSpaced($this->current_close_patti ?: '***');
    }

    private function formatSpaced(string $val): string
    {
        $clean = trim($val);
        if (strlen($clean) === 3 && !str_contains($clean, ' ')) {
            return implode(' ', str_split($clean));
        }
        return $clean;
    }
}
