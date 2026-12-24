<?php

namespace App\Http\Controllers;

use App\Models\LudoLedgerTransaction;
use App\Models\LudoSetting;
use App\Models\LudoUpiDeposit;
use App\Models\LudoWithdrawalRequest;
use App\Models\MatkaBet;
use App\Models\MatkaMarket;
use App\Services\MatkaService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MatkaPlayController extends Controller
{
    public function index(Request $request)
    {
        $markets = MatkaMarket::where('is_active', true)
            ->whereIn('category', ['mumbai', 'delhi'])
            ->orderBy('sort_order')
            ->get();

        $selectedSlug = $request->query('market');
        $selectedMarket = $selectedSlug
            ? $markets->firstWhere('slug', $selectedSlug)
            : $markets->first();

        $myBets = auth()->check()
            ? MatkaBet::with('market')->where('user_id', auth()->id())->orderByDesc('created_at')->take(30)->get()
            : collect();

        $payouts = MatkaService::GAME_PAYOUTS;

        return view('matka.play', compact('markets', 'selectedMarket', 'myBets', 'payouts'));
    }

    public function placeBet(Request $request)
    {
        if ((auth()->user()->status ?? 'active') !== 'active') {
            return back()->with('error', 'Your account has been deactivated by Admin.');
        }
        $data = $request->validate([
            'market_id' => 'required|exists:matka_markets,id',
            'session' => 'required|in:open,close,jodi,sangam',
            'game_type' => 'required|in:single_ank,jodi,single_patti,double_patti,triple_patti,half_sangam,full_sangam',
            'digit' => 'required|string|max:20',
            'amount' => 'required|numeric|min:10|max:50000',
        ]);

        $market = MatkaMarket::where('id', $data['market_id'])->where('is_active', true)->firstOrFail();
        $timeErr = $this->checkBettingTimeWindow($market, $data['session']);
        if ($timeErr) {
            return back()->with('error', $timeErr)->withInput();
        }
        $digit = trim($data['digit']);

        $validationError = $this->validateDigitForGameType($data['game_type'], $digit);
        if ($validationError) {
            return back()->withErrors(['digit' => $validationError])->withInput();
        }

        $multiplier = MatkaService::GAME_PAYOUTS[$data['game_type']] ?? 9.5;
        $amount = (float) $data['amount'];
        $potentialWin = round($amount * $multiplier, 2);

        $error = null;
        DB::transaction(function () use ($data, $market, $digit, $amount, $potentialWin, &$error) {
            $user = \App\Models\User::where('id', auth()->id())->lockForUpdate()->first();
            if (!$user || (float) $user->coins < $amount) {
                $error = 'Insufficient wallet balance. Please add points to your wallet first.';
                return;
            }

            $user->decrement('coins', $amount);

            MatkaBet::create([
                'user_id' => $user->id,
                'market_id' => $market->id,
                'bet_date' => Carbon::today(),
                'session' => $data['session'],
                'game_type' => $data['game_type'],
                'digit' => $digit,
                'amount' => $amount,
                'potential_win' => $potentialWin,
                'status' => 'pending',
            ]);
        });

        if ($error) {
            return back()->withErrors(['amount' => $error])->withInput();
        }

        return back()->with('success', "Bet placed on {$market->name} ({$digit}) for ₹{$amount}! Potential Win: ₹{$potentialWin}");
    }

    public function placeBatchBets(Request $request): JsonResponse
    {
        if ((auth()->user()->status ?? 'active') !== 'active') {
            return response()->json(['ok' => false, 'message' => 'Your account has been deactivated by Admin.'], 403);
        }
        $data = $request->validate([
            'items' => 'required|array|min:1|max:50',
            'items.*.market_id' => 'required|exists:matka_markets,id',
            'items.*.session' => 'required|in:open,close,jodi,sangam',
            'items.*.game_type' => 'required|in:single_ank,jodi,single_patti,double_patti,triple_patti,half_sangam,full_sangam',
            'items.*.digit' => 'required|string|max:20',
            'items.*.amount' => 'required|numeric|min:10|max:50000',
        ]);

        $totalStake = 0;
        foreach ($data['items'] as $idx => $item) {
            $marketObj = MatkaMarket::where('id', (int) $item['market_id'])->where('is_active', true)->first();
            if (!$marketObj) {
                return response()->json(['ok' => false, 'message' => 'Selected market is inactive.'], 422);
            }
            $timeErr = $this->checkBettingTimeWindow($marketObj, $item['session']);
            if ($timeErr) {
                return response()->json(['ok' => false, 'message' => $timeErr], 422);
            }
            $err = $this->validateDigitForGameType($item['game_type'], trim($item['digit']));
            if ($err) {
                return response()->json(['ok' => false, 'message' => "Item #" . ($idx + 1) . ": {$err}"], 422);
            }
            $totalStake += (float) $item['amount'];
        }

        $newBalance = 0;
        $created = [];
        $error = null;

        DB::transaction(function () use ($data, $totalStake, &$newBalance, &$created, &$error) {
            $user = \App\Models\User::where('id', auth()->id())->lockForUpdate()->first();
            if (!$user || (float) $user->coins < $totalStake) {
                $error = "Insufficient wallet balance. Need ₹{$totalStake}, available ₹" . ($user ? (float) $user->coins : 0);
                return;
            }

            $user->decrement('coins', $totalStake);
            $newBalance = (float) $user->fresh()->coins;

            foreach ($data['items'] as $item) {
                $mult = MatkaService::GAME_PAYOUTS[$item['game_type']] ?? 9.5;
                $amt = (float) $item['amount'];
                $bet = MatkaBet::create([
                    'user_id' => $user->id,
                    'market_id' => (int) $item['market_id'],
                    'bet_date' => Carbon::today(),
                    'session' => $item['session'],
                    'game_type' => $item['game_type'],
                    'digit' => trim($item['digit']),
                    'amount' => $amt,
                    'potential_win' => round($amt * $mult, 2),
                    'status' => 'pending',
                ]);
                $created[] = $bet->load('market');
            }
        });

        if ($error) {
            return response()->json(['ok' => false, 'message' => $error], 422);
        }

        return response()->json([
            'ok' => true,
            'message' => count($created) . " bets placed successfully! Total: ₹{$totalStake}",
            'balance' => $newBalance,
            'bets' => $created,
        ]);
    }

    public function cancelOwnBet(int $id)
    {
        $error = null;
        DB::transaction(function () use ($id, &$error) {
            $bet = MatkaBet::where('id', $id)
                ->where('user_id', auth()->id())
                ->lockForUpdate()
                ->firstOrFail();

            if ($bet->status !== 'pending') {
                $error = 'Only pending bets can be cancelled.';
                return;
            }

            $bet->update(['status' => 'cancelled']);
            if ($bet->user) {
                $bet->user->increment('coins', (float) $bet->amount);
            }
        });

        if ($error) {
            return back()->withErrors(['bet' => $error]);
        }

        return back()->with('success', 'Bet cancelled and points refunded to your wallet.');
    }

    public function wallet()
    {
        $user = auth()->user();
        $deposits = LudoUpiDeposit::where('user_id', $user->id)->orderByDesc('created_at')->take(15)->get();
        $withdrawals = LudoWithdrawalRequest::where('user_id', $user->id)->orderByDesc('created_at')->take(15)->get();
        $ledger = LudoLedgerTransaction::where('user_id', $user->id)->orderByDesc('created_at')->take(25)->get();

        $walletStats = [
            'total_deposited' => LudoUpiDeposit::where('user_id', $user->id)->where('status', 'approved')->sum('amount'),
            'total_withdrawn' => LudoWithdrawalRequest::where('user_id', $user->id)->where('status', 'approved')->sum('amount'),
            'total_won' => MatkaBet::where('user_id', $user->id)->where('status', 'won')->sum('win_amount'),
        ];

        $paymentSettings = [
            'upi_enabled' => LudoController::isUpiDepositsEnabled(),
            'upi_id' => LudoSetting::get('upi_id', 'goldenmorning@upi'),
            'upi_name' => LudoSetting::get('upi_name', 'Golden Morning Matka'),
            'min_deposit' => (int) LudoSetting::get('upi_min_deposit', 100),
            'max_deposit' => (int) LudoSetting::get('upi_max_deposit', 50000),
            'min_withdrawal' => (int) LudoSetting::get('min_withdrawal_amount', 100),
            'max_withdrawal' => (int) LudoSetting::get('max_withdrawal_amount', 50000),
        ];

        return view('matka.wallet', compact('user', 'deposits', 'withdrawals', 'ledger', 'walletStats', 'paymentSettings'));
    }

    public function profile()
    {
        $user = auth()->user();
        $recentBets = MatkaBet::with('market')->where('user_id', $user->id)->orderByDesc('created_at')->take(15)->get();

        return view('matka.profile', compact('user', 'recentBets'));
    }

    public function history(Request $request)
    {
        $user = auth()->user();
        $status = $request->query('status');
        $marketId = $request->query('market_id');
        $markets = MatkaMarket::where('is_active', true)->orderBy('sort_order')->get();

        $betsQuery = MatkaBet::with('market')->where('user_id', $user->id)->orderByDesc('created_at');
        if ($status) {
            $betsQuery->where('status', $status);
        }
        if ($marketId) {
            $betsQuery->where('market_id', (int) $marketId);
        }
        $bets = $betsQuery->paginate(20)->withQueryString();
        $ledger = LudoLedgerTransaction::where('user_id', $user->id)->orderByDesc('created_at')->take(25)->get();

        return view('matka.history', compact('user', 'bets', 'ledger', 'markets', 'status', 'marketId'));
    }

    public function subscribeVip(Request $request)
    {
        $data = $request->validate([
            'plan_index' => 'required|integer|min:0|max:10',
        ]);

        $plans = \App\Models\MatkaTip::where('tip_type', 'vip_plans')->first()?->payload['plans'] ?? [];
        $plan = $plans[$data['plan_index']] ?? null;
        if (!$plan) {
            return back()->withErrors(['plan' => 'Selected VIP plan not found.']);
        }

        $price = (int) preg_replace('/\D+/', '', (string) ($plan['price'] ?? '500'));
        $days = str_contains(strtolower($plan['name'] ?? ''), 'month') ? 30 : (str_contains(strtolower($plan['name'] ?? ''), 'week') ? 7 : 1);

        $error = null;
        DB::transaction(function () use ($plan, $price, $days, &$error) {
            $user = \App\Models\User::where('id', auth()->id())->lockForUpdate()->first();
            if (!$user || (float) $user->coins < $price) {
                $error = "Insufficient wallet balance. Need ₹{$price} to activate {$plan['name']}.";
                return;
            }

            $before = (float) $user->coins;
            $user->decrement('coins', $price);

            LudoLedgerTransaction::create([
                'tx_uid' => 'TX-' . strtoupper(\Illuminate\Support\Str::random(10)),
                'user_id' => $user->id,
                'type' => 'admin_adjustment',
                'points_delta' => -$price,
                'balance_before' => (int) $before,
                'balance_after' => (int) ($before - $price),
                'status' => 'successful',
                'description' => "VIP Membership Activated: {$plan['name']} ({$days}d)",
                'reason' => 'VIP Membership Subscription',
            ]);

            \App\Models\MatkaTip::updateOrCreate(
                ['tip_type' => 'vip_subscription', 'title' => 'user_' . $user->id],
                [
                    'tip_date' => Carbon::today(),
                    'payload' => [
                        'user_id' => $user->id,
                        'plan_name' => $plan['name'],
                        'price' => $plan['price'],
                        'expires_at' => now()->addDays($days)->toDateTimeString(),
                    ],
                    'is_active' => true,
                ]
            );
        });

        if ($error) {
            return back()->with('error', $error);
        }

        return back()->with('success', "💎 {$plan['name']} activated! Your VIP Leak Tips are now unlocked.");
    }

    private function checkBettingTimeWindow(MatkaMarket $market, string $session): ?string
    {
        if (LudoSetting::get('betting_time_lock', 'off') !== 'on') {
            return null;
        }
        $status = $market->bettingStatus();
        if (in_array($session, ['open', 'jodi', 'sangam'], true) && !$status['open_betting']) {
            return "{$market->name} Open/Jodi betting is currently {$status['label']} (Open Time: {$market->open_time}).";
        }
        if ($session === 'close' && !$status['close_betting']) {
            return "{$market->name} Close betting is currently {$status['label']} (Close Time: {$market->close_time}).";
        }
        return null;
    }

    private function validateDigitForGameType(string $gameType, string $digit): ?string
    {
        if ($gameType === 'single_ank' && !preg_match('/^\d$/', $digit)) {
            return 'Single Ank must be a single digit (0-9).';
        }
        if ($gameType === 'jodi' && !preg_match('/^\d{2}$/', $digit)) {
            return 'Jodi must be 2 digits (00-99).';
        }
        if (in_array($gameType, ['single_patti', 'double_patti', 'triple_patti'], true) && !preg_match('/^\d{3}$/', $digit)) {
            return 'Patti must be 3 digits (e.g. 123).';
        }
        if (in_array($gameType, ['half_sangam', 'full_sangam'], true) && !preg_match('/^\d{1,3}-\d{1,3}$/', $digit)) {
            return 'Sangam format must be like 160-3 (Half) or 160-689 (Full).';
        }
        return null;
    }
}
