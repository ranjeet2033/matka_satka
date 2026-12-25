<?php

namespace App\Models;

use Carbon\Carbon;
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
        'is_loading',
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
        'is_loading' => 'boolean',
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

    public function jodiChartUrl(): string
    {
        return url('/jodi-chart-record/' . $this->slug);
    }

    public function panelChartUrl(): string
    {
        return url('/panel-chart-record/' . $this->slug);
    }

    public function formattedOpenPatti(): string
    {
        return $this->formatSpaced($this->current_open_patti ?: '***');
    }

    public function formattedClosePatti(): string
    {
        return $this->formatSpaced($this->current_close_patti ?: '***');
    }

    public function formattedDisplayResult(): string
    {
        if ($this->is_loading) {
            return 'Loading...';
        }
        if ($this->category === 'delhi') {
            return $this->current_jodi ?? '--';
        }
        $op = $this->current_open_patti;
        $jodi = $this->current_jodi;
        $cp = $this->current_close_patti;

        // Open declared, close pending -> e.g. 128-1 or 100-0
        if ($op && !$cp && ($jodi === null || $jodi === '' || strlen($jodi) < 2)) {
            $ank = ($jodi !== null && $jodi !== '') ? $jodi : (string) (array_sum(str_split(preg_replace('/\D+/', '', $op))) % 10);
            return "{$op}-{$ank}";
        }

        return ($op ?: '***') . '-' . ($jodi ?: '**') . '-' . ($cp ?: '***');
    }

    private function formatSpaced(string $val): string
    {
        $clean = trim($val);
        if (strlen($clean) === 3 && !str_contains($clean, ' ')) {
            return implode(' ', str_split($clean));
        }
        return $clean;
    }

    public function bettingStatus(?Carbon $now = null): array
    {
        $now = $now ?? Carbon::now();
        if (!$this->is_active) {
            return ['open_betting' => false, 'close_betting' => false, 'label' => 'INACTIVE'];
        }
        if ($this->schedule === 'Mon-Sat' && $now->isSunday()) {
            return ['open_betting' => false, 'close_betting' => false, 'label' => 'HOLIDAY'];
        }
        if ($this->schedule === 'Mon-Fri' && $now->isWeekend()) {
            return ['open_betting' => false, 'close_betting' => false, 'label' => 'HOLIDAY'];
        }

        try {
            $openAt = $this->open_time ? Carbon::parse($now->format('Y-m-d') . ' ' . $this->open_time) : null;
            $closeAt = $this->close_time ? Carbon::parse($now->format('Y-m-d') . ' ' . $this->close_time) : null;
            if ($openAt && $closeAt && $closeAt->lessThan($openAt)) {
                $closeAt->addDay();
            }

            if ($openAt && $now->lessThan($openAt)) {
                return ['open_betting' => true, 'close_betting' => true, 'label' => 'OPEN'];
            }
            if ($closeAt && $now->lessThan($closeAt)) {
                return ['open_betting' => false, 'close_betting' => true, 'label' => 'CLOSE ONLY'];
            }
            if ($closeAt && $now->greaterThanOrEqualTo($closeAt)) {
                return ['open_betting' => false, 'close_betting' => false, 'label' => 'CLOSED'];
            }
        } catch (\Throwable $e) {
            // Fallback to open if custom time string cannot be parsed
        }

        return ['open_betting' => true, 'close_betting' => true, 'label' => 'OPEN'];
    }
}
