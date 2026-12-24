<?php

namespace App\Http\Controllers;

use App\Models\ColorPredictionBet;
use App\Models\ColorPredictionRound;
use App\Models\LudoSetting;
use App\Services\ColorPredictionService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use InvalidArgumentException;

class ColorPredictionController extends Controller
{
    public function __construct(protected ColorPredictionService $game)
    {
    }

    /**
     * Color Prediction Home / Lobby
     */
    public function home()
    {
        $user = Auth::user();
        $coins = $user ? $user->fresh()->coins : 0;
        $referral = $user ? $user->fresh()->referral_balance : 0.00;
        $announcement = LudoSetting::get(
            'announcement_hi',
            '⭐ 🎉 📢 Fsaludoclub Color Prediction में आप सभी प्लेयरों का स्वागत है! 30s, 1Min, 3Min और 5Min राउंड खेलें और तुरंत जीतें!'
        );

        $rounds = $this->game->syncAllRooms();
        $now = Carbon::now();

        $roomSummaries = [];
        foreach (ColorPredictionService::ROOMS as $key => $meta) {
            $round = $rounds[$key];
            $latestSettled = ColorPredictionRound::where('room', $key)
                ->where('status', 'settled')
                ->latest('id')
                ->first();

            $roomSummaries[$key] = [
                'key' => $key,
                'label' => $meta['label'],
                'short' => $meta['short'],
                'duration' => $meta['duration'],
                'period_number' => $round->period_number,
                'seconds_remaining' => max(0, $now->diffInSeconds($round->ends_at, false)),
                'last_number' => $latestSettled?->result_number,
                'last_color' => $latestSettled?->result_color,
                'last_size' => $latestSettled?->result_size,
            ];
        }

        return view('ludo.home', [
            'coins' => $coins,
            'referral' => $referral,
            'announcement' => $announcement,
            'roomSummaries' => $roomSummaries,
            'activeTab' => 'home',
        ]);
    }

    /**
     * Main Color Prediction Game Arena (WinGo 30s / 1m / 3m / 5m)
     */
    public function index(Request $request)
    {
        $room = (string) $request->query('room', '1m');
        if (!$this->game->isValidRoom($room)) {
            $room = '1m';
        }

        $activeRound = $this->game->syncRoom($room);
        $user = Auth::user();
        $coins = $user ? $user->fresh()->coins : 0;
        $referral = $user ? $user->fresh()->referral_balance : 0.00;

        $statePayload = $this->buildStatePayload($room, $activeRound, $user);

        return view('color_prediction.play', [
            'coins' => $coins,
            'referral' => $referral,
            'activeTab' => 'home',
            'room' => $room,
            'rooms' => ColorPredictionService::ROOMS,
            'minBet' => $this->game->getMinBet(),
            'maxBet' => $this->game->getMaxBet(),
            'feePercent' => $this->game->getFeePercent(),
            'lockSeconds' => $this->game->getLockSeconds(),
            'initialState' => $statePayload,
            'announcement' => LudoSetting::get(
                'announcement_hi',
                '⭐ 🎉 📢 Fsaludoclub WinGo Live: अपना पसंदीदा कलर, नंबर (0-9) या Big/Small चुनें और हर राउंड में जीतें!'
            ),
        ]);
    }

    /**
     * Live JSON State Endpoint for Timer Sync, Recent Results & My Bets
     */
    public function state(Request $request)
    {
        $room = (string) $request->query('room', '1m');
        if (!$this->game->isValidRoom($room)) {
            $room = '1m';
        }

        $activeRound = $this->game->syncRoom($room);
        $user = Auth::user();
        $lastSettledId = $request->filled('last_settled_id') ? (int) $request->query('last_settled_id') : null;

        return response()->json($this->buildStatePayload($room, $activeRound, $user, $lastSettledId));
    }

    /**
     * Place a Color / Number / Big-Small Bet
     */
    public function placeBet(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Please log in to place bets.',
                'redirect' => route('login'),
            ], 401);
        }

        $validated = $request->validate([
            'room' => ['required', 'string', 'in:30s,1m,3m,5m'],
            'bet_type' => ['required', 'string', 'in:color,number,size'],
            'bet_value' => ['required', 'string', 'max:16'],
            'amount' => ['required', 'integer', 'min:1', 'max:1000000'],
        ]);

        try {
            $bet = $this->game->placeBet(
                $user,
                $validated['room'],
                $validated['bet_type'],
                $validated['bet_value'],
                (int) $validated['amount']
            );

            return response()->json([
                'success' => true,
                'message' => 'Bet placed successfully on ' . strtoupper($bet->bet_value) . ' (' . number_format($bet->amount) . ' coins)!',
                'balance' => $user->fresh()->coins,
                'bet' => [
                    'id' => $bet->id,
                    'bet_uid' => $bet->bet_uid,
                    'bet_type' => $bet->bet_type,
                    'bet_value' => $bet->bet_value,
                    'amount' => $bet->amount,
                    'status' => $bet->status,
                ],
            ]);
        } catch (InvalidArgumentException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'balance' => $user->fresh()->coins,
            ], 422);
        }
    }

    protected function buildStatePayload(string $room, ColorPredictionRound $activeRound, $user = null, ?int $lastSettledId = null): array
    {
        $now = Carbon::now();
        $lockSeconds = $this->game->getLockSeconds();
        $secondsRemaining = max(0, $now->diffInSeconds($activeRound->ends_at, false));
        $bettingLocked = $activeRound->status !== 'betting' || $secondsRemaining <= $lockSeconds;

        $recentRounds = ColorPredictionRound::where('room', $room)
            ->where('status', 'settled')
            ->latest('id')
            ->take(20)
            ->get()
            ->map(fn (ColorPredictionRound $r) => [
                'id' => $r->id,
                'period_number' => $r->period_number,
                'result_number' => $r->result_number,
                'result_color' => $r->result_color,
                'result_size' => $r->result_size,
                'settled_at' => $r->settled_at?->format('H:i:s'),
            ])
            ->values();

        // Trend statistics from last 20 settled rounds
        $freq = array_fill(0, 10, 0);
        $bigCount = 0;
        $smallCount = 0;
        $greenCount = 0;
        $redCount = 0;
        $violetCount = 0;

        foreach ($recentRounds as $rr) {
            $num = (int) $rr['result_number'];
            $freq[$num]++;
            if ($rr['result_size'] === 'big') {
                $bigCount++;
            } else {
                $smallCount++;
            }
            if (str_contains((string) $rr['result_color'], 'green')) {
                $greenCount++;
            }
            if (str_contains((string) $rr['result_color'], 'red')) {
                $redCount++;
            }
            if (str_contains((string) $rr['result_color'], 'violet')) {
                $violetCount++;
            }
        }

        $myBets = [];
        $activeRoundBets = [];
        $settledPopup = null;

        if ($user) {
            $userBets = ColorPredictionBet::with('round')
                ->where('user_id', $user->id)
                ->where('room', $room)
                ->latest('id')
                ->take(20)
                ->get();

            $myBets = $userBets->map(fn (ColorPredictionBet $b) => [
                'id' => $b->id,
                'bet_uid' => $b->bet_uid,
                'round_id' => $b->round_id,
                'period_number' => $b->round?->period_number ?? '-',
                'bet_type' => $b->bet_type,
                'bet_value' => $b->bet_value,
                'amount' => $b->amount,
                'payout_amount' => $b->payout_amount,
                'status' => $b->status,
                'result_number' => $b->round?->result_number,
                'result_color' => $b->round?->result_color,
                'created_at' => $b->created_at?->format('d M H:i:s'),
            ])->values();

            $activeRoundBets = $userBets
                ->where('round_id', $activeRound->id)
                ->map(fn (ColorPredictionBet $b) => [
                    'bet_type' => $b->bet_type,
                    'bet_value' => $b->bet_value,
                    'amount' => $b->amount,
                ])
                ->values();

            // Check if a round newer than lastSettledId settled with bets from this user
            $latestSettledRound = $recentRounds->first();
            if ($lastSettledId && $latestSettledRound && $latestSettledRound['id'] > $lastSettledId) {
                $settledRoundBets = ColorPredictionBet::where('user_id', $user->id)
                    ->where('round_id', $latestSettledRound['id'])
                    ->whereIn('status', ['won', 'lost'])
                    ->get();

                if ($settledRoundBets->isNotEmpty()) {
                    $totalStake = $settledRoundBets->sum('amount');
                    $totalPayout = $settledRoundBets->sum('payout_amount');
                    $settledPopup = [
                        'round_id' => $latestSettledRound['id'],
                        'period_number' => $latestSettledRound['period_number'],
                        'result_number' => $latestSettledRound['result_number'],
                        'result_color' => $latestSettledRound['result_color'],
                        'result_size' => $latestSettledRound['result_size'],
                        'total_stake' => $totalStake,
                        'total_payout' => $totalPayout,
                        'outcome' => $totalPayout > 0 ? 'won' : 'lost',
                    ];
                }
            }
        }

        return [
            'room' => $room,
            'server_time' => $now->toIso8601String(),
            'balance' => $user ? $user->fresh()->coins : 0,
            'round' => [
                'id' => $activeRound->id,
                'period_number' => $activeRound->period_number,
                'duration_seconds' => $activeRound->duration_seconds,
                'status' => $activeRound->status,
                'seconds_remaining' => $secondsRemaining,
                'betting_locked' => $bettingLocked,
                'lock_seconds' => $lockSeconds,
            ],
            'latest_settled_id' => $recentRounds->first()['id'] ?? null,
            'recent_rounds' => $recentRounds,
            'trends' => [
                'sample_size' => $recentRounds->count(),
                'frequencies' => $freq,
                'big' => $bigCount,
                'small' => $smallCount,
                'green' => $greenCount,
                'red' => $redCount,
                'violet' => $violetCount,
            ],
            'my_bets' => $myBets,
            'active_round_bets' => $activeRoundBets,
            'settled_popup' => $settledPopup,
        ];
    }
}
