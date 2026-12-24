<?php

namespace App\Services;

use App\Models\ColorPredictionBet;
use App\Models\ColorPredictionRound;
use App\Models\LudoAdminAuditLog;
use App\Models\LudoLedgerTransaction;
use App\Models\LudoSetting;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use InvalidArgumentException;

class ColorPredictionService
{
    public const ROOMS = [
        '30s' => ['label' => 'WinGo 30s', 'short' => '30 Sec', 'duration' => 30, 'code' => '01'],
        '1m'  => ['label' => 'WinGo 1Min', 'short' => '1 Min', 'duration' => 60, 'code' => '02'],
        '3m'  => ['label' => 'WinGo 3Min', 'short' => '3 Min', 'duration' => 180, 'code' => '03'],
        '5m'  => ['label' => 'WinGo 5Min', 'short' => '5 Min', 'duration' => 300, 'code' => '04'],
    ];

    public function isValidRoom(string $room): bool
    {
        return array_key_exists($room, self::ROOMS);
    }

    public function getLockSeconds(): int
    {
        return max(3, min(15, (int) LudoSetting::get('color_prediction_lock_seconds', 5)));
    }

    public function getFeePercent(): float
    {
        return max(0.0, min(10.0, (float) LudoSetting::get('color_prediction_fee_percent', 2)));
    }

    public function getMinBet(): int
    {
        return max(1, (int) LudoSetting::get('color_prediction_min_bet', 10));
    }

    public function getMaxBet(): int
    {
        return max($this->getMinBet(), (int) LudoSetting::get('color_prediction_max_bet', 50000));
    }

    public function getAutoMode(): string
    {
        $mode = LudoSetting::get('color_prediction_auto_mode', 'random');
        return in_array($mode, ['random', 'lowest_payout'], true) ? $mode : 'random';
    }

    /**
     * Settle any past-due rounds for a room (or all rooms) and return the current active round.
     */
    public function syncRoom(string $room): ColorPredictionRound
    {
        if (!$this->isValidRoom($room)) {
            throw new InvalidArgumentException("Invalid room: {$room}");
        }

        $now = Carbon::now();

        // Settle all expired unsettled rounds in chronological order
        $expiredIds = ColorPredictionRound::where('room', $room)
            ->where('status', '!=', 'settled')
            ->where('ends_at', '<=', $now)
            ->orderBy('ends_at')
            ->pluck('id');

        foreach ($expiredIds as $roundId) {
            $this->settleRound($roundId);
        }

        $config = self::ROOMS[$room];
        $duration = $config['duration'];
        $timestamp = $now->timestamp;
        $slotIndex = intdiv($timestamp, $duration);

        $round = ColorPredictionRound::where('room', $room)
            ->where('slot_index', $slotIndex)
            ->first();

        if (!$round) {
            $startedAt = Carbon::createFromTimestamp($slotIndex * $duration);
            $endsAt = $startedAt->copy()->addSeconds($duration);
            $dayStartSlot = intdiv($startedAt->copy()->startOfDay()->timestamp, $duration);
            $dailySeq = ($slotIndex - $dayStartSlot) + 1;
            $periodNumber = $startedAt->format('Ymd') . $config['code'] . str_pad((string) $dailySeq, 4, '0', STR_PAD_LEFT);

            try {
                $round = ColorPredictionRound::create([
                    'room' => $room,
                    'period_number' => $periodNumber,
                    'slot_index' => $slotIndex,
                    'duration_seconds' => $duration,
                    'started_at' => $startedAt,
                    'ends_at' => $endsAt,
                    'status' => 'betting',
                ]);
            } catch (QueryException $e) {
                $round = ColorPredictionRound::where('room', $room)
                    ->where('slot_index', $slotIndex)
                    ->firstOrFail();
            }
        }

        $secondsRemaining = max(0, $now->diffInSeconds($round->ends_at, false));
        $lockSeconds = $this->getLockSeconds();

        if ($round->status === 'betting' && $secondsRemaining <= $lockSeconds) {
            $round->status = 'locked';
            $round->save();
        }

        return $round->fresh();
    }

    /**
     * Sync all 4 rooms and return their current active rounds keyed by room.
     */
    public function syncAllRooms(): array
    {
        $rounds = [];
        foreach (array_keys(self::ROOMS) as $room) {
            $rounds[$room] = $this->syncRoom($room);
        }
        return $rounds;
    }

    /**
     * Place a bet atomically for an authenticated player.
     */
    public function placeBet(User $user, string $room, string $betType, string $betValue, int $amount): ColorPredictionBet
    {
        if (!$this->isValidRoom($room)) {
            throw new InvalidArgumentException('Invalid game room selected.');
        }

        $betValue = strtolower(trim($betValue));
        $this->validateSelection($betType, $betValue);

        $minBet = $this->getMinBet();
        $maxBet = $this->getMaxBet();
        if ($amount < $minBet || $amount > $maxBet) {
            throw new InvalidArgumentException("Bet amount must be between {$minBet} and {$maxBet} coins.");
        }

        if ($user->status === 'suspended') {
            throw new InvalidArgumentException('Your account is suspended from placing bets.');
        }

        // Sync room first so expired rounds settle and current round is open
        $activeRound = $this->syncRoom($room);

        return DB::transaction(function () use ($user, $activeRound, $room, $betType, $betValue, $amount) {
            $round = ColorPredictionRound::where('id', $activeRound->id)->lockForUpdate()->firstOrFail();
            $now = Carbon::now();
            $secondsLeft = $now->diffInSeconds($round->ends_at, false);

            if ($round->status !== 'betting' || $secondsLeft <= $this->getLockSeconds()) {
                throw new InvalidArgumentException('Betting is locked for this round! Please wait for the next period.');
            }

            $feePercent = $this->getFeePercent();
            $feeAmount = (int) floor($amount * ($feePercent / 100));
            $effectiveAmount = max(1, $amount - $feeAmount);
            $displayMultiplier = $this->getDisplayMultiplier($betType, $betValue);

            LudoLedgerTransaction::recordAdjustment(
                $user,
                -$amount,
                'entry_fee',
                "WinGo {$room} #{$round->period_number} bet on " . strtoupper($betValue),
                'successful'
            );

            $bet = ColorPredictionBet::create([
                'bet_uid' => 'CPB-' . strtoupper(Str::random(10)),
                'round_id' => $round->id,
                'user_id' => $user->id,
                'room' => $room,
                'bet_type' => $betType,
                'bet_value' => $betValue,
                'amount' => $amount,
                'fee_amount' => $feeAmount,
                'effective_amount' => $effectiveAmount,
                'multiplier' => $displayMultiplier,
                'payout_amount' => 0,
                'status' => 'pending',
            ]);

            $round->increment('total_bets_count');
            $round->increment('total_bet_amount', $amount);

            return $bet;
        });
    }

    /**
     * Atomically settle a round, apply admin preset or auto result, and credit all winning bets.
     */
    public function settleRound(int $roundId): ColorPredictionRound
    {
        return DB::transaction(function () use ($roundId) {
            $round = ColorPredictionRound::where('id', $roundId)
                ->lockForUpdate()
                ->firstOrFail();

            if ($round->status === 'settled') {
                return $round;
            }

            $bets = ColorPredictionBet::where('round_id', $round->id)
                ->where('status', 'pending')
                ->lockForUpdate()
                ->get();

            if ($round->admin_preset_number !== null) {
                $winningNumber = (int) $round->admin_preset_number;
                $source = 'admin_manual';
            } elseif ($this->getAutoMode() === 'lowest_payout' && $bets->isNotEmpty()) {
                $winningNumber = $this->pickLowestPayoutNumber($bets);
                $source = 'auto_lowest_payout';
            } else {
                $winningNumber = random_int(0, 9);
                $source = 'auto';
            }

            $outcome = ColorPredictionRound::resolveOutcomeAttributes($winningNumber);
            $now = Carbon::now();
            $totalPayout = 0;

            foreach ($bets as $bet) {
                $payout = $this->calculateBetPayout($bet, $winningNumber);
                if ($payout > 0) {
                    $bet->status = 'won';
                    $bet->payout_amount = $payout;
                    $bet->settled_at = $now;
                    $bet->save();

                    $totalPayout += $payout;

                    $betUser = User::find($bet->user_id);
                    if ($betUser) {
                        LudoLedgerTransaction::recordAdjustment(
                            $betUser,
                            $payout,
                            'prize_payout',
                            "WinGo {$round->room} #{$round->period_number} WIN (Result {$winningNumber} • Bet " . strtoupper($bet->bet_value) . ")",
                            'successful'
                        );
                    }
                } else {
                    $bet->status = 'lost';
                    $bet->payout_amount = 0;
                    $bet->settled_at = $now;
                    $bet->save();
                }
            }

            $round->update([
                'status' => 'settled',
                'settled_at' => $now,
                'result_number' => $outcome['number'],
                'result_color' => $outcome['color'],
                'result_size' => $outcome['size'],
                'result_source' => $source,
                'total_payout_amount' => $totalPayout,
            ]);

            return $round->fresh();
        });
    }

    /**
     * Admin sets or clears the preset result number (0-9) for an unsettled round.
     */
    public function setAdminPreset(int $roundId, ?int $number, User $admin, ?string $ip = null): ColorPredictionRound
    {
        if ($number !== null && ($number < 0 || $number > 9)) {
            throw new InvalidArgumentException('Preset number must be between 0 and 9.');
        }

        return DB::transaction(function () use ($roundId, $number, $admin, $ip) {
            $round = ColorPredictionRound::where('id', $roundId)->lockForUpdate()->firstOrFail();

            if ($round->status === 'settled') {
                throw new InvalidArgumentException('This round has already settled and cannot be modified.');
            }

            $round->admin_preset_number = $number;
            $round->set_by_admin_id = $number !== null ? $admin->id : null;
            $round->save();

            LudoAdminAuditLog::log(
                $number !== null ? 'color_prediction_preset_set' : 'color_prediction_preset_cleared',
                $number !== null
                    ? "Preset WinGo {$round->room} #{$round->period_number} result to number {$number}"
                    : "Cleared manual result preset for WinGo {$round->room} #{$round->period_number}",
                'ColorPredictionRound',
                $round->id
            );

            return $round->fresh();
        });
    }

    /**
     * Compute live exposure & projected payout per color, size, and number (0-9) for Admin Live Control.
     */
    public function getRoundExposure(ColorPredictionRound $round): array
    {
        $bets = ColorPredictionBet::where('round_id', $round->id)
            ->where('status', 'pending')
            ->get();

        $colors = ['green' => 0, 'violet' => 0, 'red' => 0];
        $sizes = ['big' => 0, 'small' => 0];
        $numbers = array_fill(0, 10, 0);

        foreach ($bets as $bet) {
            if ($bet->bet_type === 'color' && isset($colors[$bet->bet_value])) {
                $colors[$bet->bet_value] += $bet->amount;
            } elseif ($bet->bet_type === 'size' && isset($sizes[$bet->bet_value])) {
                $sizes[$bet->bet_value] += $bet->amount;
            } elseif ($bet->bet_type === 'number') {
                $num = (int) $bet->bet_value;
                if ($num >= 0 && $num <= 9) {
                    $numbers[$num] += $bet->amount;
                }
            }
        }

        $totalStake = $bets->sum('amount');
        $simulatedByNumber = [];
        for ($n = 0; $n <= 9; $n++) {
            $payout = 0;
            foreach ($bets as $bet) {
                $payout += $this->calculateBetPayout($bet, $n);
            }
            $attr = ColorPredictionRound::resolveOutcomeAttributes($n);
            $simulatedByNumber[$n] = [
                'number' => $n,
                'color' => $attr['color'],
                'size' => $attr['size'],
                'direct_bet_amount' => $numbers[$n],
                'projected_payout' => $payout,
                'net_house_profit' => $totalStake - $payout,
            ];
        }

        return [
            'total_bets' => $bets->count(),
            'total_stake' => $totalStake,
            'colors' => $colors,
            'sizes' => $sizes,
            'numbers' => $simulatedByNumber,
        ];
    }

    public function calculateBetPayout(ColorPredictionBet $bet, int $winningNumber): int
    {
        $multiplier = $this->resolveWinningMultiplier($bet->bet_type, $bet->bet_value, $winningNumber);
        if ($multiplier <= 0) {
            return 0;
        }
        return (int) round($bet->effective_amount * $multiplier);
    }

    public function resolveWinningMultiplier(string $betType, string $betValue, int $winningNumber): float
    {
        if ($betType === 'number') {
            return ((int) $betValue === $winningNumber) ? 9.0 : 0.0;
        }

        if ($betType === 'size') {
            $winningSize = $winningNumber >= 5 ? 'big' : 'small';
            return ($betValue === $winningSize) ? 2.0 : 0.0;
        }

        if ($betType === 'color') {
            if ($betValue === 'green') {
                if (in_array($winningNumber, [1, 3, 7, 9], true)) {
                    return 2.0;
                }
                if ($winningNumber === 5) {
                    return 1.5;
                }
                return 0.0;
            }
            if ($betValue === 'red') {
                if (in_array($winningNumber, [2, 4, 6, 8], true)) {
                    return 2.0;
                }
                if ($winningNumber === 0) {
                    return 1.5;
                }
                return 0.0;
            }
            if ($betValue === 'violet') {
                return in_array($winningNumber, [0, 5], true) ? 4.5 : 0.0;
            }
        }

        return 0.0;
    }

    public function getDisplayMultiplier(string $betType, string $betValue): float
    {
        return match ($betType) {
            'number' => 9.0,
            'size' => 2.0,
            'color' => $betValue === 'violet' ? 4.5 : 2.0,
            default => 2.0,
        };
    }

    protected function validateSelection(string $betType, string $betValue): void
    {
        if ($betType === 'color' && in_array($betValue, ['green', 'red', 'violet'], true)) {
            return;
        }
        if ($betType === 'size' && in_array($betValue, ['big', 'small'], true)) {
            return;
        }
        if ($betType === 'number' && ctype_digit($betValue) && (int) $betValue >= 0 && (int) $betValue <= 9 && strlen($betValue) === 1) {
            return;
        }

        throw new InvalidArgumentException('Invalid bet selection.');
    }

    protected function pickLowestPayoutNumber($bets): int
    {
        $payouts = [];
        for ($n = 0; $n <= 9; $n++) {
            $sum = 0;
            foreach ($bets as $bet) {
                $sum += $this->calculateBetPayout($bet, $n);
            }
            $payouts[$n] = $sum;
        }

        $minPayout = min($payouts);
        $candidates = array_keys(array_filter($payouts, fn ($v) => $v === $minPayout));

        return (int) $candidates[random_int(0, count($candidates) - 1)];
    }
}
