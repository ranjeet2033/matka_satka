<?php

namespace App\Services;

use App\Models\LudoSetting;
use App\Models\MatkaBet;
use App\Models\MatkaMarket;
use App\Models\MatkaResult;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class MatkaService
{
    public const GAME_PAYOUTS = [
        'single_ank' => 9.5,
        'jodi' => 95.0,
        'single_patti' => 140.0,
        'double_patti' => 280.0,
        'triple_patti' => 700.0,
        'half_sangam' => 1000.0,
        'full_sangam' => 10000.0,
    ];

    public function calculateAnkFromPatti(?string $patti): ?string
    {
        if (!$patti) {
            return null;
        }
        $digits = preg_replace('/\D+/', '', $patti);
        if (strlen($digits) !== 3) {
            return null;
        }
        $sum = array_sum(str_split($digits));
        return (string) ($sum % 10);
    }

    public function getNumberLoad(int $marketId, string $session = 'open'): array
    {
        $digits = ['1', '2', '3', '4', '5', '6', '7', '8', '9', '0'];
        $bucket = (int) floor(now()->timestamp / 300); // rotates every 5 minutes
        $weights = [];

        $todayBets = MatkaBet::where('market_id', $marketId)
            ->whereDate('bet_date', Carbon::today())
            ->where('session', $session === 'close' ? 'close' : 'open')
            ->select('digit', DB::raw('SUM(amount) as total'))
            ->groupBy('digit')
            ->pluck('total', 'digit')
            ->toArray();

        $totalReal = array_sum($todayBets);
        $totalWeight = 0;
        foreach ($digits as $d) {
            if ($totalReal > 0) {
                $w = (float) ($todayBets[$d] ?? 0);
            } else {
                $seed = crc32("{$marketId}-{$session}-{$d}-{$bucket}");
                $w = 5 + ($seed % 16);
            }
            $weights[$d] = $w;
            $totalWeight += $w;
        }

        $result = [];
        foreach ($digits as $d) {
            $pct = $totalWeight > 0 ? round(($weights[$d] / $totalWeight) * 100, 1) : 10.0;
            $result[] = [
                'digit' => $d,
                'percent' => $pct,
            ];
        }

        return $result;
    }

    public function getFavoriteAndBandStats(int $marketId): array
    {
        $results = MatkaResult::where('market_id', $marketId)
            ->orderByDesc('result_date')
            ->get();

        $jodiCounts = [];
        $panelCounts = [];
        $jodiLastSeen = [];
        $panelLastSeen = [];
        $today = Carbon::today();

        foreach ($results as $r) {
            $daysAgo = $r->result_date ? $r->result_date->diffInDays($today) : 0;
            if ($r->jodi && preg_match('/^\d{2}$/', $r->jodi)) {
                $jodiCounts[$r->jodi] = ($jodiCounts[$r->jodi] ?? 0) + 1;
                if (!isset($jodiLastSeen[$r->jodi])) {
                    $jodiLastSeen[$r->jodi] = $daysAgo;
                }
            }
            foreach ([$r->open_patti, $r->close_patti] as $p) {
                if ($p && preg_match('/^\d{3}$/', $p)) {
                    $panelCounts[$p] = ($panelCounts[$p] ?? 0) + 1;
                    if (!isset($panelLastSeen[$p])) {
                        $panelLastSeen[$p] = $daysAgo;
                    }
                }
            }
        }

        arsort($jodiCounts);
        arsort($panelCounts);

        $favJodis = [];
        foreach (array_slice($jodiCounts, 0, 10, true) as $j => $c) {
            $favJodis[] = ['value' => $j, 'count' => $c];
        }

        $favPanels = [];
        foreach (array_slice($panelCounts, 0, 16, true) as $p => $c) {
            $favPanels[] = ['value' => $p, 'count' => $c];
        }

        // Band (overdue) Jodis from 00..99
        $bandJodis = [];
        for ($i = 0; $i < 100; $i++) {
            $j = str_pad((string) $i, 2, '0', STR_PAD_LEFT);
            $bandJodis[$j] = $jodiLastSeen[$j] ?? 90 + ($i % 35);
        }
        arsort($bandJodis);
        $topBandJodis = [];
        foreach (array_slice($bandJodis, 0, 10, true) as $j => $days) {
            $topBandJodis[] = ['value' => $j, 'days' => $days];
        }

        // Band (overdue) Panels (sample non-triple pattis)
        $samplePattis = [
            '120', '128', '136', '145', '159', '168', '170', '189', '235', '246',
            '257', '269', '278', '280', '347', '359', '368', '370', '389', '456',
            '469', '478', '480', '567', '579', '580', '678', '689', '780', '890',
        ];
        $bandPanels = [];
        foreach ($samplePattis as $idx => $p) {
            $bandPanels[$p] = $panelLastSeen[$p] ?? 75 + (($idx * 7) % 60);
        }
        arsort($bandPanels);
        $topBandPanels = [];
        foreach (array_slice($bandPanels, 0, 16, true) as $p => $days) {
            $topBandPanels[] = ['value' => $p, 'days' => $days];
        }

        return [
            'fav_jodis' => $favJodis,
            'fav_panels' => $favPanels,
            'band_jodis' => $topBandJodis,
            'band_panels' => $topBandPanels,
        ];
    }

    public function isSpecialRedJodi(?string $jodi): bool
    {
        if (!$jodi || !preg_match('/^\d{2}$/', $jodi)) {
            return false;
        }
        $a = (int) $jodi[0];
        $b = (int) $jodi[1];
        // Doubles (00, 11..99) or 5-cut pairs (05, 50, 16, 61, 27, 72, 38, 83, 49, 94)
        return $a === $b || abs($a - $b) === 5;
    }

    public function buildWeeklyChartRows(MatkaMarket $market, ?int $year = null, ?int $month = null): array
    {
        $query = MatkaResult::where('market_id', $market->id)->orderBy('result_date');
        if ($year) {
            $query->whereYear('result_date', $year);
        }
        if ($month) {
            $query->whereMonth('result_date', $month);
        }
        $results = $query->get();

        $weeks = [];
        foreach ($results as $r) {
            $date = $r->result_date;
            if (!$date) {
                continue;
            }
            $weekStart = $date->copy()->startOfWeek(Carbon::MONDAY);
            $weekEnd = $weekStart->copy()->addDays(6);

            $key = $weekStart->format('Y-m-d');
            if (!isset($weeks[$key])) {
                $weeks[$key] = [
                    'range' => $weekStart->format('d/m/y') . ' to ' . $weekEnd->format('d/m/y'),
                    'year' => $weekStart->year,
                    'days' => [],
                ];
            }
            $dayNum = $date->dayOfWeekIso; // 1=Mon .. 7=Sun
            $weeks[$key]['days'][$dayNum] = $r;
        }

        return array_values($weeks);
    }

    public function buildStarlineChartRows(MatkaMarket $market): array
    {
        $results = MatkaResult::where('market_id', $market->id)
            ->orderByDesc('result_date')
            ->orderBy('id')
            ->get();

        $grouped = [];
        $slots = [];
        foreach ($results as $r) {
            $d = $r->result_date ? $r->result_date->format('d-m-Y') : '';
            if (!$d) {
                continue;
            }
            if ($r->slot_label && !in_array($r->slot_label, $slots, true)) {
                $slots[] = $r->slot_label;
            }
            $grouped[$d][$r->slot_label ?? 'Slot'] = $r;
        }

        return [
            'slots' => $slots,
            'rows' => $grouped,
        ];
    }

    public function settleMarketBets(MatkaMarket $market, string $date, ?string $openPatti, ?string $closePatti, ?string $jodi): int
    {
        $openAnk = $this->calculateAnkFromPatti($openPatti);
        $closeAnk = $this->calculateAnkFromPatti($closePatti);
        if ($openAnk === null && $jodi !== null && strlen($jodi) >= 1) {
            $openAnk = substr($jodi, 0, 1);
        }
        if ($closeAnk === null && $jodi !== null && strlen($jodi) >= 2) {
            $closeAnk = substr($jodi, 1, 1);
        }

        $settledCount = 0;

        DB::transaction(function () use ($market, $date, $openPatti, $closePatti, $jodi, $openAnk, $closeAnk, &$settledCount) {
            $bets = MatkaBet::where('market_id', $market->id)
                ->whereDate('bet_date', $date)
                ->where('status', 'pending')
                ->lockForUpdate()
                ->get();

            foreach ($bets as $bet) {
                $won = null;

                if ($bet->game_type === 'single_ank') {
                    if ($bet->session === 'open' && $openAnk !== null) {
                        $won = ($bet->digit === $openAnk);
                    } elseif ($bet->session === 'close' && $closeAnk !== null) {
                        $won = ($bet->digit === $closeAnk);
                    }
                } elseif (in_array($bet->game_type, ['single_patti', 'double_patti', 'triple_patti'], true)) {
                    if ($bet->session === 'open' && $openPatti) {
                        $won = ($bet->digit === $openPatti);
                    } elseif ($bet->session === 'close' && $closePatti) {
                        $won = ($bet->digit === $closePatti);
                    }
                } elseif ($bet->game_type === 'jodi' && $jodi) {
                    $won = ($bet->digit === $jodi);
                } elseif ($bet->game_type === 'half_sangam' && $openPatti && $closeAnk !== null && $jodi) {
                    $won = ($bet->digit === "{$openPatti}-{$closeAnk}" || $bet->digit === "{$openAnk}-{$closePatti}");
                } elseif ($bet->game_type === 'full_sangam' && $openPatti && $closePatti) {
                    $won = ($bet->digit === "{$openPatti}-{$closePatti}");
                }

                if ($won === null) {
                    continue; // result for this session not declared yet
                }

                if ($won) {
                    $payout = $bet->potential_win > 0
                        ? (float) $bet->potential_win
                        : (float) $bet->amount * (self::GAME_PAYOUTS[$bet->game_type] ?? 9.0);

                    $bet->update([
                        'status' => 'won',
                        'win_amount' => $payout,
                    ]);

                    if ($bet->user) {
                        $bet->user->increment('coins', $payout);
                    }
                } else {
                    $bet->update([
                        'status' => 'lost',
                        'win_amount' => 0,
                    ]);
                }

                $settledCount++;
            }
        });

        return $settledCount;
    }

    public function getPattiPool(): array
    {
        return [
            '127', '136', '145', '235', '550', // Ank 0
            '128', '137', '146', '236', '100', // Ank 1
            '129', '138', '147', '237', '200', // Ank 2
            '120', '139', '148', '238', '300', // Ank 3
            '130', '149', '158', '239', '400', // Ank 4
            '140', '159', '168', '258', '500', // Ank 5
            '123', '150', '169', '240', '600', // Ank 6
            '124', '160', '179', '250', '700', // Ank 7
            '125', '170', '189', '260', '800', // Ank 8
            '126', '180', '190', '270', '900', // Ank 9
        ];
    }

    public function generateAutoResult(MatkaMarket $market, string $date, string $mode = 'least_payout', string $session = 'full'): array
    {
        $pattiPool = $this->getPattiPool();

        $byAnk = [];
        foreach ($pattiPool as $p) {
            $ank = $this->calculateAnkFromPatti($p);
            $byAnk[$ank][] = $p;
        }

        if ($session === 'open' && $market->category !== 'delhi') {
            $pendingBets = $mode === 'least_payout'
                ? MatkaBet::where('market_id', $market->id)->whereDate('bet_date', $date)->where('status', 'pending')->where('session', 'open')->get()
                : collect();

            $bestAnks = ['0','1','2','3','4','5','6','7','8','9'];
            if ($pendingBets->isNotEmpty()) {
                $bestPay = PHP_FLOAT_MAX;
                $bestAnks = [];
                for ($oa = 0; $oa <= 9; $oa++) {
                    $pay = 0.0;
                    foreach ($pendingBets as $b) {
                        if ($b->game_type === 'single_ank' && $b->digit === (string) $oa) {
                            $pay += (float) ($b->potential_win ?: $b->amount * 9.5);
                        }
                    }
                    if ($pay < $bestPay) {
                        $bestPay = $pay;
                        $bestAnks = [(string) $oa];
                    } elseif ($pay === $bestPay) {
                        $bestAnks[] = (string) $oa;
                    }
                }
            }
            $chosenAnk = $bestAnks[array_rand($bestAnks)];
            $op = $byAnk[$chosenAnk][array_rand($byAnk[$chosenAnk])];
            return [
                'open_patti' => $market->category === 'delhi' ? null : $op,
                'close_patti' => null,
                'jodi' => null,
                'open_ank' => $chosenAnk,
            ];
        }

        if ($mode === 'random') {
            $op = $pattiPool[array_rand($pattiPool)];
            $cp = $pattiPool[array_rand($pattiPool)];
            $oa = $this->calculateAnkFromPatti($op);
            $ca = $this->calculateAnkFromPatti($cp);
            return [
                'open_patti' => $market->category === 'delhi' ? null : $op,
                'close_patti' => $market->category === 'delhi' ? null : $cp,
                'jodi' => $oa . $ca,
            ];
        }

        // Least Payout mode: evaluate pending bets for this market/date
        $pendingBets = MatkaBet::where('market_id', $market->id)
            ->whereDate('bet_date', $date)
            ->where('status', 'pending')
            ->get();

        if ($pendingBets->isEmpty()) {
            $op = $pattiPool[array_rand($pattiPool)];
            $cp = $pattiPool[array_rand($pattiPool)];
            $oa = $this->calculateAnkFromPatti($op);
            $ca = $this->calculateAnkFromPatti($cp);
            return [
                'open_patti' => $market->category === 'delhi' ? null : $op,
                'close_patti' => $market->category === 'delhi' ? null : $cp,
                'jodi' => $oa . $ca,
            ];
        }

        // Score every (openAnk, closeAnk) pair and pick best pattis
        $bestPayout = PHP_FLOAT_MAX;
        $bestCandidates = [];

        for ($oa = 0; $oa <= 9; $oa++) {
            for ($ca = 0; $ca <= 9; $ca++) {
                $op = $byAnk[(string) $oa][array_rand($byAnk[(string) $oa])];
                $cp = $byAnk[(string) $ca][array_rand($byAnk[(string) $ca])];
                $jodi = "{$oa}{$ca}";

                $payout = 0.0;
                foreach ($pendingBets as $bet) {
                    $win = (float) ($bet->potential_win > 0 ? $bet->potential_win : $bet->amount * (self::GAME_PAYOUTS[$bet->game_type] ?? 9.5));
                    if ($bet->game_type === 'single_ank') {
                        if (($bet->session === 'open' && $bet->digit === (string) $oa) || ($bet->session === 'close' && $bet->digit === (string) $ca)) {
                            $payout += $win;
                        }
                    } elseif ($bet->game_type === 'jodi' && $bet->digit === $jodi) {
                        $payout += $win;
                    } elseif (in_array($bet->game_type, ['single_patti', 'double_patti', 'triple_patti'], true)) {
                        if (($bet->session === 'open' && $bet->digit === $op) || ($bet->session === 'close' && $bet->digit === $cp)) {
                            $payout += $win;
                        }
                    } elseif ($bet->game_type === 'half_sangam' && ($bet->digit === "{$op}-{$ca}" || $bet->digit === "{$oa}-{$cp}")) {
                        $payout += $win;
                    } elseif ($bet->game_type === 'full_sangam' && $bet->digit === "{$op}-{$cp}") {
                        $payout += $win;
                    }
                }

                if ($payout < $bestPayout) {
                    $bestPayout = $payout;
                    $bestCandidates = [['op' => $op, 'cp' => $cp, 'jodi' => $jodi]];
                } elseif ($payout === $bestPayout) {
                    $bestCandidates[] = ['op' => $op, 'cp' => $cp, 'jodi' => $jodi];
                }
            }
        }

        $chosen = $bestCandidates[array_rand($bestCandidates)];
        return [
            'open_patti' => $market->category === 'delhi' ? null : $chosen['op'],
            'close_patti' => $market->category === 'delhi' ? null : $chosen['cp'],
            'jodi' => $chosen['jodi'],
        ];
    }

    public function generateCloseAutoResult(MatkaMarket $market, string $date, string $mode = 'least_payout', ?string $openPatti = null): array
    {
        $pattiPool = $this->getPattiPool();
        $byAnk = [];
        foreach ($pattiPool as $p) {
            $byAnk[$this->calculateAnkFromPatti($p)][] = $p;
        }

        $openPatti = $openPatti ?: ($market->current_open_patti ?: $pattiPool[array_rand($pattiPool)]);
        $oa = $this->calculateAnkFromPatti($openPatti) ?? '0';

        if ($mode === 'random') {
            $cp = $pattiPool[array_rand($pattiPool)];
            $ca = $this->calculateAnkFromPatti($cp) ?? '0';
            return [
                'open_patti' => $openPatti,
                'close_patti' => $cp,
                'jodi' => $oa . $ca,
            ];
        }

        $pendingBets = MatkaBet::where('market_id', $market->id)
            ->whereDate('bet_date', $date)
            ->where('status', 'pending')
            ->get();

        if ($pendingBets->isEmpty()) {
            $cp = $pattiPool[array_rand($pattiPool)];
            $ca = $this->calculateAnkFromPatti($cp) ?? '0';
            return [
                'open_patti' => $openPatti,
                'close_patti' => $cp,
                'jodi' => $oa . $ca,
            ];
        }

        $bestPayout = PHP_FLOAT_MAX;
        $bestCandidates = [];

        for ($ca = 0; $ca <= 9; $ca++) {
            $cp = $byAnk[(string) $ca][array_rand($byAnk[(string) $ca])];
            $jodi = "{$oa}{$ca}";

            $payout = 0.0;
            foreach ($pendingBets as $bet) {
                $win = (float) ($bet->potential_win > 0 ? $bet->potential_win : $bet->amount * (self::GAME_PAYOUTS[$bet->game_type] ?? 9.5));
                if ($bet->game_type === 'single_ank' && $bet->session === 'close' && $bet->digit === (string) $ca) {
                    $payout += $win;
                } elseif ($bet->game_type === 'jodi' && $bet->digit === $jodi) {
                    $payout += $win;
                } elseif (in_array($bet->game_type, ['single_patti', 'double_patti', 'triple_patti'], true) && $bet->session === 'close' && $bet->digit === $cp) {
                    $payout += $win;
                } elseif ($bet->game_type === 'half_sangam' && ($bet->digit === "{$openPatti}-{$ca}" || $bet->digit === "{$oa}-{$cp}")) {
                    $payout += $win;
                } elseif ($bet->game_type === 'full_sangam' && $bet->digit === "{$openPatti}-{$cp}") {
                    $payout += $win;
                }
            }

            if ($payout < $bestPayout) {
                $bestPayout = $payout;
                $bestCandidates = [['cp' => $cp, 'jodi' => $jodi]];
            } elseif ($payout === $bestPayout) {
                $bestCandidates[] = ['cp' => $cp, 'jodi' => $jodi];
            }
        }

        $chosen = $bestCandidates[array_rand($bestCandidates)];
        return [
            'open_patti' => $openPatti,
            'close_patti' => $chosen['cp'],
            'jodi' => $chosen['jodi'],
        ];
    }

    /**
     * Automatically mark markets as Loading before result time and declare results when time is reached.
     */
    public function processScheduledAutoResults(?Carbon $now = null): array
    {
        $now = $now ?? Carbon::now();
        $mode = LudoSetting::get('matka_result_mode', 'least_payout');
        if ($mode === 'manual') {
            return ['loading' => 0, 'declared' => 0];
        }

        $loadingCount = 0;
        $declaredCount = 0;
        $markets = MatkaMarket::where('is_active', true)->orderBy('sort_order')->get();

        foreach ($markets as $market) {
            if ($market->schedule === 'Mon-Sat' && $now->isSunday()) {
                continue;
            }
            if ($market->schedule === 'Mon-Fri' && $now->isWeekend()) {
                continue;
            }

            if ($market->category === 'starline') {
                $res = $this->processStarlineAuto($market, $now, $mode);
                $loadingCount += $res['loading'];
                $declaredCount += $res['declared'];
                continue;
            }

            try {
                $openAt = $market->open_time ? Carbon::parse($now->format('Y-m-d') . ' ' . $market->open_time) : null;
                $closeAt = $market->close_time ? Carbon::parse($now->format('Y-m-d') . ' ' . $market->close_time) : null;
            } catch (\Throwable $e) {
                continue;
            }

            if (!$openAt) {
                continue;
            }

            if ($closeAt && $closeAt->lessThan($openAt)) {
                $closeAt->addDay();
            }

            $todayStr = $now->format('Y-m-d');

            if ($market->category === 'delhi') {
                $existing = MatkaResult::where('market_id', $market->id)
                    ->whereDate('result_date', $todayStr)
                    ->whereNotNull('jodi')
                    ->first();

                if ($existing) {
                    continue;
                }

                if ($now->greaterThanOrEqualTo($openAt)) {
                    $generated = $this->generateAutoResult($market, $todayStr, $mode, 'full');
                    $jodi = $generated['jodi'];
                    if ($jodi && $jodi !== $market->current_jodi) {
                        $market->prev_jodi = $market->current_jodi ?? $market->prev_jodi;
                    }
                    $market->current_jodi = $jodi;
                    $market->is_loading = false;
                    $market->is_live = true;
                    $market->last_result_date = $todayStr;
                    $market->save();

                    MatkaResult::updateOrCreate(
                        ['market_id' => $market->id, 'result_date' => $todayStr, 'slot_label' => null],
                        [
                            'open_ank' => substr($jodi, 0, 1),
                            'jodi' => $jodi,
                            'close_ank' => substr($jodi, 1, 1),
                        ]
                    );
                    $this->settleMarketBets($market, $todayStr, null, null, $jodi);
                    $declaredCount++;
                } elseif ($now->greaterThanOrEqualTo($openAt->copy()->subMinutes(10))) {
                    if (!$market->is_loading) {
                        $market->update(['is_loading' => true, 'is_live' => true]);
                        $loadingCount++;
                    }
                }
                continue;
            }

            // Mumbai Side Market: Open & Close sessions
            $todayResult = MatkaResult::where('market_id', $market->id)
                ->whereDate('result_date', $todayStr)
                ->whereNull('slot_label')
                ->first();

            // 1) Open session
            if (!$todayResult || empty($todayResult->open_patti)) {
                if ($now->greaterThanOrEqualTo($openAt) && (!$closeAt || $now->lessThan($closeAt))) {
                    $generated = $this->generateAutoResult($market, $todayStr, $mode, 'open');
                    $op = $generated['open_patti'];
                    $oa = $this->calculateAnkFromPatti($op);

                    $market->current_open_patti = $op;
                    $market->current_jodi = null;
                    $market->current_close_patti = null;
                    $market->final_ank = $oa;
                    $market->is_loading = false;
                    $market->is_live = true;
                    $market->last_result_date = $todayStr;
                    $market->save();

                    $todayResult = MatkaResult::updateOrCreate(
                        ['market_id' => $market->id, 'result_date' => $todayStr, 'slot_label' => null],
                        ['open_patti' => $op, 'open_ank' => $oa]
                    );
                    $this->settleMarketBets($market, $todayStr, $op, null, null);
                    $declaredCount++;
                } elseif ($now->greaterThanOrEqualTo($openAt->copy()->subMinutes(10)) && $now->lessThan($openAt)) {
                    if (!$market->is_loading) {
                        $market->update(['is_loading' => true, 'is_live' => true]);
                        $loadingCount++;
                    }
                }
            }

            // 2) Close session
            if ($closeAt && (!$todayResult || empty($todayResult->close_patti))) {
                if ($now->greaterThanOrEqualTo($closeAt)) {
                    if ($todayResult && !empty($todayResult->open_patti)) {
                        $generated = $this->generateCloseAutoResult($market, $todayStr, $mode, $todayResult->open_patti);
                    } else {
                        $generated = $this->generateAutoResult($market, $todayStr, $mode, 'full');
                    }

                    $op = $generated['open_patti'];
                    $cp = $generated['close_patti'];
                    $jodi = $generated['jodi'];
                    $oa = $this->calculateAnkFromPatti($op);
                    $ca = $this->calculateAnkFromPatti($cp);

                    $market->current_open_patti = $op;
                    $market->current_jodi = $jodi;
                    $market->current_close_patti = $cp;
                    $market->final_ank = $ca ?? $oa;
                    $market->is_loading = false;
                    $market->is_live = true;
                    $market->last_result_date = $todayStr;
                    $market->save();

                    MatkaResult::updateOrCreate(
                        ['market_id' => $market->id, 'result_date' => $todayStr, 'slot_label' => null],
                        [
                            'open_patti' => $op,
                            'open_ank' => $oa,
                            'jodi' => $jodi,
                            'close_patti' => $cp,
                            'close_ank' => $ca,
                        ]
                    );
                    $this->settleMarketBets($market, $todayStr, $op, $cp, $jodi);
                    $declaredCount++;
                } elseif ($now->greaterThanOrEqualTo($closeAt->copy()->subMinutes(10))) {
                    if (!$market->is_loading) {
                        $market->update(['is_loading' => true, 'is_live' => true]);
                        $loadingCount++;
                    }
                }
            }
        }

        return ['loading' => $loadingCount, 'declared' => $declaredCount];
    }

    private function processStarlineAuto(MatkaMarket $market, Carbon $now, string $mode): array
    {
        $loading = 0;
        $declared = 0;
        $todayStr = $now->format('Y-m-d');

        $slots = MatkaResult::where('market_id', $market->id)
            ->whereNotNull('slot_label')
            ->select('slot_label')
            ->distinct()
            ->pluck('slot_label')
            ->toArray();

        if (empty($slots)) {
            $slots = ['09:30 AM', '10:30 AM', '11:30 AM', '12:30 PM', '01:30 PM', '02:30 PM', '03:30 PM', '04:30 PM', '05:30 PM', '06:30 PM', '07:30 PM', '08:30 PM'];
        }

        $anyLoading = false;
        foreach ($slots as $slotLabel) {
            try {
                $slotAt = Carbon::parse($todayStr . ' ' . $slotLabel);
            } catch (\Throwable $e) {
                continue;
            }

            $exists = MatkaResult::where('market_id', $market->id)
                ->whereDate('result_date', $todayStr)
                ->where('slot_label', $slotLabel)
                ->exists();

            if ($exists) {
                continue;
            }

            if ($now->greaterThanOrEqualTo($slotAt)) {
                $generated = $this->generateAutoResult($market, $todayStr, $mode, 'open');
                $op = $generated['open_patti'];
                $oa = $this->calculateAnkFromPatti($op);

                MatkaResult::updateOrCreate(
                    ['market_id' => $market->id, 'result_date' => $todayStr, 'slot_label' => $slotLabel],
                    ['open_patti' => $op, 'open_ank' => $oa]
                );
                $market->current_open_patti = $op;
                $market->final_ank = $oa;
                $market->is_loading = false;
                $market->last_result_date = $todayStr;
                $market->save();

                $this->settleMarketBets($market, $todayStr, $op, null, null);
                $declared++;
            } elseif ($now->greaterThanOrEqualTo($slotAt->copy()->subMinutes(5))) {
                $anyLoading = true;
            }
        }

        if ($anyLoading && !$market->is_loading) {
            $market->update(['is_loading' => true]);
            $loading++;
        }

        return ['loading' => $loading, 'declared' => $declared];
    }

    /**
     * Populate 1 year (or N days) of random Jodi & Panel chart results for a market.
     */
    public function generateYearlyChart(MatkaMarket $market, int $days = 365, bool $overwrite = true): int
    {
        $pattiPool = $this->getPattiPool();
        $today = Carbon::today();
        $count = 0;

        for ($d = $days - 1; $d >= 0; $d--) {
            $date = $today->copy()->subDays($d);
            if ($market->category === 'mumbai' && $market->schedule === 'Mon-Sat' && $date->isSunday()) {
                continue;
            }
            if ($market->category === 'mumbai' && $market->schedule === 'Mon-Fri' && $date->isWeekend()) {
                continue;
            }

            $dateStr = $date->format('Y-m-d');
            if (!$overwrite && MatkaResult::where('market_id', $market->id)->whereDate('result_date', $dateStr)->exists()) {
                continue;
            }

            if ($market->category === 'delhi') {
                $oa = (string) random_int(0, 9);
                $ca = (string) random_int(0, 9);
                $jodi = $oa . $ca;
                MatkaResult::updateOrCreate(
                    ['market_id' => $market->id, 'result_date' => $dateStr, 'slot_label' => null],
                    ['open_ank' => $oa, 'jodi' => $jodi, 'close_ank' => $ca]
                );
            } else {
                $openPatti = $pattiPool[array_rand($pattiPool)];
                $closePatti = $pattiPool[array_rand($pattiPool)];
                $openAnk = $this->calculateAnkFromPatti($openPatti);
                $closeAnk = $this->calculateAnkFromPatti($closePatti);
                $jodi = $openAnk . $closeAnk;

                MatkaResult::updateOrCreate(
                    ['market_id' => $market->id, 'result_date' => $dateStr, 'slot_label' => null],
                    [
                        'open_patti' => $openPatti,
                        'open_ank' => $openAnk,
                        'jodi' => $jodi,
                        'close_patti' => $closePatti,
                        'close_ank' => $closeAnk,
                    ]
                );
            }
            $count++;
        }

        // Sync market's current display result to the latest record
        $latest = MatkaResult::where('market_id', $market->id)
            ->whereNull('slot_label')
            ->orderByDesc('result_date')
            ->first();

        if ($latest) {
            $market->update([
                'current_open_patti' => $latest->open_patti,
                'current_jodi' => $latest->jodi,
                'current_close_patti' => $latest->close_patti,
                'final_ank' => $latest->close_ank ?? $latest->open_ank,
                'last_result_date' => $latest->result_date,
                'is_loading' => false,
            ]);
        }

        return $count;
    }
}
