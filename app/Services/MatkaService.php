<?php

namespace App\Services;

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

    public function generateAutoResult(MatkaMarket $market, string $date, string $mode = 'least_payout', string $session = 'full'): array
    {
        // Standard Matka pattis covering all digits 0-9
        $pattiPool = [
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

        $byAnk = [];
        foreach ($pattiPool as $p) {
            $ank = $this->calculateAnkFromPatti($p);
            $byAnk[$ank][] = $p;
        }

        if ($session === 'open') {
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
}
