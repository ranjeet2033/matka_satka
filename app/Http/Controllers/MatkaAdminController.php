<?php

namespace App\Http\Controllers;

use App\Models\LudoUpiDeposit;
use App\Models\LudoWithdrawalRequest;
use App\Models\MatkaBet;
use App\Models\MatkaForumPost;
use App\Models\MatkaMarket;
use App\Models\MatkaResult;
use App\Models\MatkaTip;
use App\Models\User;
use App\Services\MatkaService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class MatkaAdminController extends Controller
{
    public function __construct(private MatkaService $matkaService)
    {
    }

    public function dashboard()
    {
        $stats = [
            'total_markets' => MatkaMarket::count(),
            'active_markets' => MatkaMarket::where('is_active', true)->count(),
            'today_results' => MatkaResult::whereDate('result_date', Carbon::today())->count(),
            'pending_bets' => MatkaBet::where('status', 'pending')->count(),
            'total_bet_volume' => MatkaBet::sum('amount'),
            'forum_posts' => MatkaForumPost::count(),
            'total_users' => User::count(),
            'pending_deposits' => LudoUpiDeposit::where('status', 'pending')->count(),
            'pending_withdrawals' => LudoWithdrawalRequest::where('status', 'pending')->count(),
        ];

        $markets = MatkaMarket::orderBy('sort_order')->get();
        $recentBets = MatkaBet::with(['user', 'market'])->orderByDesc('created_at')->take(12)->get();
        $todayResults = MatkaResult::with('market')->whereDate('result_date', Carbon::today())->orderByDesc('id')->take(15)->get();

        return view('matka.admin.dashboard', compact('stats', 'markets', 'recentBets', 'todayResults'));
    }

    public function markets()
    {
        $markets = MatkaMarket::orderBy('sort_order')->get();
        return view('matka.admin.markets', compact('markets'));
    }

    public function storeMarket(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'category' => 'required|in:mumbai,delhi,starline',
            'open_time' => 'nullable|string|max:30',
            'close_time' => 'nullable|string|max:30',
            'schedule' => 'required|string|max:40',
            'sort_order' => 'nullable|integer',
            'final_ank' => 'nullable|string|max:5',
        ]);

        $slug = Str::slug($data['name']);
        if (MatkaMarket::where('slug', $slug)->exists()) {
            $slug .= '-' . rand(10, 99);
        }

        MatkaMarket::create([
            'name' => strtoupper(trim($data['name'])),
            'slug' => $slug,
            'category' => $data['category'],
            'open_time' => $data['open_time'] ?? null,
            'close_time' => $data['close_time'] ?? null,
            'schedule' => $data['schedule'],
            'sort_order' => (int) ($data['sort_order'] ?? 99),
            'final_ank' => $data['final_ank'] ?? null,
            'is_highlighted' => $request->boolean('is_highlighted'),
            'is_active' => true,
        ]);

        return back()->with('success', 'Market created successfully.');
    }

    public function updateMarket(Request $request, int $id)
    {
        $market = MatkaMarket::findOrFail($id);
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'category' => 'required|in:mumbai,delhi,starline',
            'open_time' => 'nullable|string|max:30',
            'close_time' => 'nullable|string|max:30',
            'schedule' => 'required|string|max:40',
            'sort_order' => 'nullable|integer',
            'final_ank' => 'nullable|string|max:5',
        ]);

        if ($request->boolean('is_live')) {
            MatkaMarket::where('id', '!=', $id)->update(['is_live' => false]);
        }

        $market->update([
            'name' => strtoupper(trim($data['name'])),
            'category' => $data['category'],
            'open_time' => $data['open_time'] ?? null,
            'close_time' => $data['close_time'] ?? null,
            'schedule' => $data['schedule'],
            'sort_order' => (int) ($data['sort_order'] ?? $market->sort_order),
            'final_ank' => $data['final_ank'] ?? $market->final_ank,
            'is_highlighted' => $request->boolean('is_highlighted'),
            'is_live' => $request->boolean('is_live'),
        ]);

        return back()->with('success', "{$market->name} updated successfully.");
    }

    public function toggleMarket(int $id)
    {
        $market = MatkaMarket::findOrFail($id);
        $market->update(['is_active' => !$market->is_active]);
        return back()->with('success', "{$market->name} status updated.");
    }

    public function deleteMarket(int $id)
    {
        $market = MatkaMarket::findOrFail($id);
        $name = $market->name;
        $market->delete();
        return back()->with('success', "{$name} deleted.");
    }

    public function declareResult(Request $request)
    {
        $data = $request->validate([
            'market_id' => 'required|exists:matka_markets,id',
            'result_date' => 'required|date',
            'open_patti' => 'nullable|string|max:10',
            'jodi' => 'nullable|string|max:10',
            'close_patti' => 'nullable|string|max:10',
            'slot_label' => 'nullable|string|max:30',
            'is_live' => 'nullable|boolean',
        ]);

        $market = MatkaMarket::findOrFail($data['market_id']);
        $openPatti = $data['open_patti'] ? preg_replace('/\D+/', '', $data['open_patti']) : null;
        $closePatti = $data['close_patti'] ? preg_replace('/\D+/', '', $data['close_patti']) : null;
        $jodi = $data['jodi'] ? preg_replace('/\D+/', '', $data['jodi']) : null;

        $openAnk = $this->matkaService->calculateAnkFromPatti($openPatti);
        $closeAnk = $this->matkaService->calculateAnkFromPatti($closePatti);

        if (!$jodi && $openAnk !== null && $closeAnk !== null) {
            $jodi = $openAnk . $closeAnk;
        }

        if ($market->category === 'delhi' && $jodi && $jodi !== $market->current_jodi) {
            $market->prev_jodi = $market->current_jodi ?? $market->prev_jodi;
        }

        if ($request->boolean('is_live')) {
            MatkaMarket::where('is_live', true)->update(['is_live' => false]);
            $market->is_live = true;
        }

        $market->current_open_patti = $openPatti ?? $market->current_open_patti;
        $market->current_jodi = $jodi ?? $market->current_jodi;
        $market->current_close_patti = $closePatti ?? $market->current_close_patti;
        $market->final_ank = $closeAnk ?? $openAnk ?? $market->final_ank;
        $market->last_result_date = $data['result_date'];
        $market->save();

        MatkaResult::updateOrCreate(
            [
                'market_id' => $market->id,
                'result_date' => $data['result_date'],
                'slot_label' => $data['slot_label'] ?? null,
            ],
            [
                'open_patti' => $openPatti,
                'open_ank' => $openAnk ?? ($jodi ? substr($jodi, 0, 1) : null),
                'jodi' => $jodi,
                'close_patti' => $closePatti,
                'close_ank' => $closeAnk ?? ($jodi && strlen($jodi) >= 2 ? substr($jodi, 1, 1) : null),
            ]
        );

        $settled = $this->matkaService->settleMarketBets(
            $market,
            $data['result_date'],
            $openPatti,
            $closePatti,
            $jodi
        );

        return back()->with('success', "Result declared for {$market->name}! ({$settled} bets settled)");
    }

    public function results(Request $request)
    {
        $markets = MatkaMarket::orderBy('sort_order')->get();
        $marketId = $request->query('market_id');

        $query = MatkaResult::with('market')->orderByDesc('result_date')->orderByDesc('id');
        if ($marketId) {
            $query->where('market_id', (int) $marketId);
        }
        $results = $query->paginate(35)->withQueryString();

        return view('matka.admin.results', compact('markets', 'results', 'marketId'));
    }

    public function deleteResult(int $id)
    {
        MatkaResult::findOrFail($id)->delete();
        return back()->with('success', 'Chart result entry deleted.');
    }

    public function tips()
    {
        $tips = MatkaTip::with('market')->orderBy('tip_type')->orderBy('sort_order')->get();
        $markets = MatkaMarket::where('is_active', true)->orderBy('sort_order')->get();
        return view('matka.admin.tips', compact('tips', 'markets'));
    }

    public function updateGoldenAnk(Request $request)
    {
        $digits = array_map('trim', explode(',', $request->input('digits', '2,3,6,1')));
        $tip = MatkaTip::firstOrNew(['tip_type' => 'golden_ank']);
        $tip->title = 'Today Golden Ank';
        $tip->tip_date = Carbon::today();
        $tip->payload = ['digits' => array_slice($digits, 0, 4)];
        $tip->is_active = true;
        $tip->save();

        return back()->with('success', 'Golden Ank updated.');
    }

    public function updateWeekRoyal(Request $request)
    {
        $data = $request->validate([
            'tip_type' => 'required|in:week_raja,week_rajkumar',
            'jodis' => 'required|string|max:40',
            'ank' => 'required|string|max:5',
            'pattis' => 'required|string|max:40',
        ]);

        $title = $data['tip_type'] === 'week_raja' ? 'Week Ka Raja' : 'Week Ka Rajkumar';
        MatkaTip::updateOrCreate(
            ['tip_type' => $data['tip_type']],
            [
                'title' => $title,
                'tip_date' => Carbon::today(),
                'payload' => [
                    'jodis' => array_map('trim', explode(',', $data['jodis'])),
                    'ank' => trim($data['ank']),
                    'pattis' => array_map('trim', explode(',', $data['pattis'])),
                ],
                'is_active' => true,
            ]
        );

        return back()->with('success', "{$title} updated.");
    }

    public function storeLeakTip(Request $request)
    {
        $data = $request->validate([
            'market_id' => 'required|exists:matka_markets,id',
            'open_ank' => 'required|string|max:5',
            'open_patti' => 'required|string|max:10',
            'close_ank' => 'required|string|max:5',
            'close_patti' => 'required|string|max:10',
        ]);
        $market = MatkaMarket::findOrFail($data['market_id']);

        MatkaTip::updateOrCreate(
            ['tip_type' => 'leak_prediction', 'market_id' => $market->id],
            [
                'title' => $market->name,
                'tip_date' => Carbon::today(),
                'payload' => [
                    'open_ank' => $data['open_ank'],
                    'open_patti' => $data['open_patti'],
                    'close_ank' => $data['close_ank'],
                    'close_patti' => $data['close_patti'],
                ],
                'is_active' => true,
            ]
        );

        return back()->with('success', "Leak prediction updated for {$market->name}.");
    }

    public function storeDailyTip(Request $request)
    {
        $data = $request->validate([
            'market_id' => 'required|exists:matka_markets,id',
            'otc' => 'required|string|max:30',
            'pattis' => 'required|string|max:120',
            'jodis' => 'required|string|max:80',
            'pass_badge' => 'nullable|string|max:60',
        ]);
        $market = MatkaMarket::findOrFail($data['market_id']);

        MatkaTip::updateOrCreate(
            ['tip_type' => 'daily_chart', 'market_id' => $market->id],
            [
                'title' => $market->name,
                'tip_date' => Carbon::today(),
                'payload' => [
                    'otc' => array_map('trim', explode(',', $data['otc'])),
                    'pattis' => array_map('trim', explode(',', $data['pattis'])),
                    'jodis' => array_map('trim', explode(',', $data['jodis'])),
                    'pass_badge' => $data['pass_badge'] ? trim($data['pass_badge']) : null,
                ],
                'is_active' => true,
            ]
        );

        return back()->with('success', "Daily Chart tip updated for {$market->name}.");
    }

    public function deleteTip(int $id)
    {
        MatkaTip::findOrFail($id)->delete();
        return back()->with('success', 'Tip deleted.');
    }

    public function forum()
    {
        $posts = MatkaForumPost::with(['user', 'market'])->orderByDesc('created_at')->paginate(30);
        return view('matka.admin.forum', compact('posts'));
    }

    public function togglePinPost(int $id)
    {
        $post = MatkaForumPost::findOrFail($id);
        $post->update(['is_pinned' => !$post->is_pinned]);
        return back()->with('success', 'Post pin status updated.');
    }

    public function toggleApprovePost(int $id)
    {
        $post = MatkaForumPost::findOrFail($id);
        $post->update(['is_approved' => !$post->is_approved]);
        return back()->with('success', 'Post visibility updated.');
    }

    public function deleteForumPost(int $id)
    {
        MatkaForumPost::findOrFail($id)->delete();
        return back()->with('success', 'Forum post deleted.');
    }

    public function bets(Request $request)
    {
        $markets = MatkaMarket::orderBy('sort_order')->get();
        $status = $request->query('status');
        $marketId = $request->query('market_id');

        $query = MatkaBet::with(['user', 'market'])->orderByDesc('created_at');
        if ($status) {
            $query->where('status', $status);
        }
        if ($marketId) {
            $query->where('market_id', (int) $marketId);
        }
        $bets = $query->paginate(40)->withQueryString();

        return view('matka.admin.bets', compact('bets', 'markets', 'status', 'marketId'));
    }

    public function cancelBet(int $id)
    {
        DB::transaction(function () use ($id) {
            $bet = MatkaBet::where('id', $id)->where('status', 'pending')->lockForUpdate()->firstOrFail();
            $bet->update(['status' => 'cancelled']);
            if ($bet->user) {
                $bet->user->increment('coins', (float) $bet->amount);
            }
        });

        return back()->with('success', 'Bet cancelled and points refunded to user wallet.');
    }

    public function users(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $query = User::orderByDesc('id');
        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('username', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%");
            });
        }
        $users = $query->paginate(30)->withQueryString();
        return view('matka.admin.users', compact('users', 'q'));
    }

    public function adjustUserCoins(Request $request, int $id)
    {
        $data = $request->validate([
            'action' => 'required|in:add,deduct',
            'amount' => 'required|numeric|min:1|max:1000000',
        ]);

        DB::transaction(function () use ($id, $data) {
            $user = User::where('id', $id)->lockForUpdate()->firstOrFail();
            $amt = (float) $data['amount'];
            if ($data['action'] === 'add') {
                $user->increment('coins', $amt);
            } else {
                $user->coins = max(0, (float) $user->coins - $amt);
                $user->save();
            }
        });

        return back()->with('success', 'User wallet balance updated.');
    }

    public function deposits()
    {
        $deposits = LudoUpiDeposit::with('user')->orderByDesc('created_at')->paginate(30);
        return view('matka.admin.deposits', compact('deposits'));
    }

    public function approveDeposit(int $id)
    {
        DB::transaction(function () use ($id) {
            $dep = LudoUpiDeposit::where('id', $id)->where('status', 'pending')->lockForUpdate()->firstOrFail();
            $dep->update([
                'status' => 'approved',
                'approved_by' => auth()->id(),
                'approved_at' => now(),
            ]);
            if ($dep->user) {
                $dep->user->increment('coins', (float) $dep->amount);
            }
        });

        return back()->with('success', 'Deposit approved and wallet credited.');
    }

    public function rejectDeposit(int $id)
    {
        $dep = LudoUpiDeposit::where('id', $id)->where('status', 'pending')->firstOrFail();
        $dep->update([
            'status' => 'rejected',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        return back()->with('success', 'Deposit rejected.');
    }

    public function withdrawals()
    {
        $withdrawals = LudoWithdrawalRequest::with('user')->orderByDesc('created_at')->paginate(30);
        return view('matka.admin.withdrawals', compact('withdrawals'));
    }

    public function approveWithdrawal(int $id)
    {
        $wd = LudoWithdrawalRequest::where('id', $id)->where('status', 'pending')->firstOrFail();
        $wd->update([
            'status' => 'approved',
            'processed_by' => auth()->id(),
            'processed_at' => now(),
        ]);

        return back()->with('success', 'Withdrawal marked approved.');
    }

    public function rejectWithdrawal(int $id)
    {
        DB::transaction(function () use ($id) {
            $wd = LudoWithdrawalRequest::where('id', $id)->where('status', 'pending')->lockForUpdate()->firstOrFail();
            $wd->update([
                'status' => 'rejected',
                'processed_by' => auth()->id(),
                'processed_at' => now(),
            ]);
            if ($wd->user) {
                $wd->user->increment('coins', (float) $wd->amount);
            }
        });

        return back()->with('success', 'Withdrawal rejected and points refunded.');
    }
}
