<?php

namespace App\Http\Controllers;

use App\Models\ColorPredictionBet;
use App\Models\ColorPredictionRound;
use App\Models\LudoAdminAuditLog;
use App\Models\LudoSetting;
use App\Services\ColorPredictionService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use InvalidArgumentException;

class ColorPredictionAdminController extends Controller
{
    public function __construct(protected ColorPredictionService $game)
    {
    }

    /**
     * Live Control Console — Monitor active rounds, bet exposure, and set/override outcomes
     */
    public function control(Request $request)
    {
        $room = (string) $request->query('room', '1m');
        if (!$this->game->isValidRoom($room)) {
            $room = '1m';
        }

        $rounds = $this->game->syncAllRooms();
        $activeRound = $rounds[$room];
        $exposure = $this->game->getRoundExposure($activeRound);

        $recentSettled = ColorPredictionRound::with('setByAdmin')
            ->where('room', $room)
            ->where('status', 'settled')
            ->latest('id')
            ->take(15)
            ->get();

        $liveBets = ColorPredictionBet::with('user')
            ->where('round_id', $activeRound->id)
            ->latest('id')
            ->take(30)
            ->get();

        return view('admin.ludo.color_prediction.control', [
            'activeSection' => 'cp_control',
            'selectedRoom' => $room,
            'rooms' => ColorPredictionService::ROOMS,
            'allRounds' => $rounds,
            'activeRound' => $activeRound,
            'exposure' => $exposure,
            'recentSettled' => $recentSettled,
            'liveBets' => $liveBets,
            'autoMode' => $this->game->getAutoMode(),
            'lockSeconds' => $this->game->getLockSeconds(),
        ]);
    }

    /**
     * Live JSON polling endpoint for Admin Control Console
     */
    public function liveState(Request $request)
    {
        $room = (string) $request->query('room', '1m');
        if (!$this->game->isValidRoom($room)) {
            $room = '1m';
        }

        $rounds = $this->game->syncAllRooms();
        $now = Carbon::now();

        $roomTabs = [];
        foreach (ColorPredictionService::ROOMS as $key => $meta) {
            $r = $rounds[$key];
            $roomTabs[$key] = [
                'room' => $key,
                'label' => $meta['label'],
                'round_id' => $r->id,
                'period_number' => $r->period_number,
                'seconds_remaining' => max(0, $now->diffInSeconds($r->ends_at, false)),
                'status' => $r->status,
                'admin_preset_number' => $r->admin_preset_number,
                'total_bet_amount' => $r->total_bet_amount,
                'total_bets_count' => $r->total_bets_count,
            ];
        }

        $activeRound = $rounds[$room];
        $exposure = $this->game->getRoundExposure($activeRound);

        $liveBets = ColorPredictionBet::with('user')
            ->where('round_id', $activeRound->id)
            ->latest('id')
            ->take(25)
            ->get()
            ->map(fn (ColorPredictionBet $b) => [
                'bet_uid' => $b->bet_uid,
                'player' => $b->user?->name ?? 'Player #' . $b->user_id,
                'player_uid' => $b->user?->player_uid ?? '',
                'bet_type' => $b->bet_type,
                'bet_value' => $b->bet_value,
                'amount' => $b->amount,
                'created_at' => $b->created_at?->format('H:i:s'),
            ]);

        $recentSettled = ColorPredictionRound::where('room', $room)
            ->where('status', 'settled')
            ->latest('id')
            ->take(10)
            ->get()
            ->map(fn (ColorPredictionRound $r) => [
                'id' => $r->id,
                'period_number' => $r->period_number,
                'result_number' => $r->result_number,
                'result_color' => $r->result_color,
                'result_size' => $r->result_size,
                'result_source' => $r->result_source,
                'total_bet_amount' => $r->total_bet_amount,
                'total_payout_amount' => $r->total_payout_amount,
                'settled_at' => $r->settled_at?->format('H:i:s'),
            ]);

        return response()->json([
            'selected_room' => $room,
            'auto_mode' => $this->game->getAutoMode(),
            'room_tabs' => $roomTabs,
            'active_round' => $roomTabs[$room],
            'exposure' => $exposure,
            'live_bets' => $liveBets,
            'recent_settled' => $recentSettled,
        ]);
    }

    /**
     * Admin sets or clears the preset winning number (0-9) for an active round
     */
    public function setPreset(Request $request, int $roundId)
    {
        $validated = $request->validate([
            'preset_number' => ['nullable', 'integer', 'min:0', 'max:9'],
        ]);

        $number = isset($validated['preset_number']) && $validated['preset_number'] !== ''
            ? (int) $validated['preset_number']
            : null;

        try {
            $round = $this->game->setAdminPreset($roundId, $number, Auth::user(), $request->ip());
            $msg = $number !== null
                ? "Preset result for {$round->room} #{$round->period_number} set to {$number}."
                : "Manual preset cleared for {$round->room} #{$round->period_number} (Auto mode will apply).";

            if ($request->expectsJson()) {
                return response()->json(['success' => true, 'message' => $msg, 'admin_preset_number' => $round->admin_preset_number]);
            }

            return redirect()->back()->with('success', $msg);
        } catch (InvalidArgumentException $e) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
            }
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Toggle global auto-result mode between Random (Fair RNG) and Lowest Payout Protection
     */
    public function setAutoMode(Request $request)
    {
        $validated = $request->validate([
            'auto_mode' => ['required', 'string', 'in:random,lowest_payout'],
        ]);

        LudoSetting::set('color_prediction_auto_mode', $validated['auto_mode'], 'color_prediction');

        LudoAdminAuditLog::log(
            'color_prediction_auto_mode',
            'Updated Color Prediction auto-result mode to ' . $validated['auto_mode'],
            'LudoSetting'
        );

        $msg = 'Auto result mode updated to ' . ($validated['auto_mode'] === 'lowest_payout' ? 'Lowest Payout Protection' : 'Random Fair RNG') . '.';
        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'message' => $msg, 'auto_mode' => $validated['auto_mode']]);
        }

        return redirect()->back()->with('success', $msg);
    }

    /**
     * Paginated Round & Bet History Archive
     */
    public function rounds(Request $request)
    {
        $this->game->syncAllRooms();

        $query = ColorPredictionRound::with('setByAdmin')->latest('id');
        if ($request->filled('room') && $this->game->isValidRoom($request->room)) {
            $query->where('room', $request->room);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('search')) {
            $query->where('period_number', 'like', '%' . trim($request->search) . '%');
        }

        $rounds = $query->paginate(20)->withQueryString();

        $stats = [
            'total_rounds' => ColorPredictionRound::where('status', 'settled')->count(),
            'total_bet_volume' => (int) ColorPredictionRound::sum('total_bet_amount'),
            'total_payouts' => (int) ColorPredictionRound::sum('total_payout_amount'),
            'total_bets' => ColorPredictionBet::count(),
        ];

        return view('admin.ludo.color_prediction.rounds', [
            'activeSection' => 'cp_rounds',
            'rounds' => $rounds,
            'rooms' => ColorPredictionService::ROOMS,
            'stats' => $stats,
        ]);
    }

    /**
     * Detailed Round Audit View
     */
    public function roundShow(int $id)
    {
        $round = ColorPredictionRound::with('setByAdmin')->findOrFail($id);
        $bets = ColorPredictionBet::with('user')
            ->where('round_id', $round->id)
            ->latest('id')
            ->paginate(30);

        return view('admin.ludo.color_prediction.round_show', [
            'activeSection' => 'cp_rounds',
            'round' => $round,
            'bets' => $bets,
        ]);
    }
}
