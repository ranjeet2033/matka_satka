<?php

namespace App\Http\Controllers;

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
        $data = $request->validate([
            'market_id' => 'required|exists:matka_markets,id',
            'session' => 'required|in:open,close,jodi,sangam',
            'game_type' => 'required|in:single_ank,jodi,single_patti,double_patti,triple_patti,half_sangam,full_sangam',
            'digit' => 'required|string|max:20',
            'amount' => 'required|numeric|min:10|max:50000',
        ]);

        $market = MatkaMarket::where('id', $data['market_id'])->where('is_active', true)->firstOrFail();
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
