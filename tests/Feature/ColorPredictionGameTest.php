<?php

namespace Tests\Feature;

use App\Models\ColorPredictionBet;
use App\Models\ColorPredictionRound;
use App\Models\LudoLedgerTransaction;
use App\Models\LudoSetting;
use App\Models\User;
use App\Services\ColorPredictionService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ColorPredictionGameTest extends TestCase
{
    use DatabaseTransactions;

    protected User $player;
    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->player = User::create([
            'name' => 'Color Player Test',
            'username' => 'cp_player_' . uniqid(),
            'email' => 'cp_player_' . uniqid() . '@fsaludoclub.test',
            'phone' => '9' . random_int(100000000, 999999999),
            'password' => Hash::make('Secret@1234'),
            'role' => 'normal',
            'status' => 'active',
            'coins' => 5000,
            'player_uid' => 'CP' . random_int(10000, 99999),
            'referral_code' => 'CP' . random_int(1000, 9999),
        ]);

        $this->admin = User::create([
            'name' => 'Color Admin Test',
            'username' => 'cp_admin_' . uniqid(),
            'email' => 'cp_admin_' . uniqid() . '@fsaludoclub.test',
            'phone' => '8' . random_int(100000000, 999999999),
            'password' => Hash::make('Admin@1234'),
            'role' => 'superadmin',
            'status' => 'active',
            'coins' => 0,
            'player_uid' => 'CPA' . random_int(10000, 99999),
            'referral_code' => 'CPA' . random_int(1000, 9999),
        ]);

        LudoSetting::set('color_prediction_fee_percent', '2', 'color_prediction');
        LudoSetting::set('color_prediction_min_bet', '10', 'color_prediction');
        LudoSetting::set('color_prediction_lock_seconds', '5', 'color_prediction');
    }

    public function test_public_lobby_and_play_arena_render_color_prediction_ui(): void
    {
        $this->get('/')->assertStatus(200)->assertSee('Color Prediction Game');
        $this->get('/play?room=1m')->assertStatus(200)->assertSee('WinGo 1Min');
        $this->get('/color-prediction?room=30s')->assertStatus(200)->assertSee('WinGo 30s');
        $this->get('/battles')->assertStatus(200)->assertSee('Big');
        $this->get('/rules')->assertStatus(200)->assertSee('WinGo Rules');

        $state = $this->getJson('/color-prediction/state?room=1m');
        $state->assertStatus(200)
            ->assertJsonStructure([
                'room',
                'balance',
                'round' => ['id', 'period_number', 'seconds_remaining', 'betting_locked'],
                'recent_rounds',
                'trends',
            ]);
    }

    public function test_player_can_place_bets_and_settle_with_admin_preset_and_payout_rules(): void
    {
        // Freeze time to second 10 of a minute so betting is guaranteed unlocked (50s left > 5s lock)
        Carbon::setTestNow(Carbon::create(2026, 12, 9, 14, 0, 10));

        try {
            $service = app(ColorPredictionService::class);
            $round = $service->syncRoom('1m');

            // 1. Place bets: Green (100), Violet (100), Number 5 (100), Big (100) => Total 400 coins
            $this->actingAs($this->player);

            $this->postJson('/color-prediction/bet', [
                'room' => '1m',
                'bet_type' => 'color',
                'bet_value' => 'green',
                'amount' => 100,
            ])->assertStatus(200)->assertJson(['success' => true, 'balance' => 4900]);

            $this->postJson('/color-prediction/bet', [
                'room' => '1m',
                'bet_type' => 'color',
                'bet_value' => 'violet',
                'amount' => 100,
            ])->assertStatus(200)->assertJson(['success' => true, 'balance' => 4800]);

            $this->postJson('/color-prediction/bet', [
                'room' => '1m',
                'bet_type' => 'number',
                'bet_value' => '5',
                'amount' => 100,
            ])->assertStatus(200)->assertJson(['success' => true, 'balance' => 4700]);

            $this->postJson('/color-prediction/bet', [
                'room' => '1m',
                'bet_type' => 'size',
                'bet_value' => 'big',
                'amount' => 100,
            ])->assertStatus(200)->assertJson(['success' => true, 'balance' => 4600]);

            // 2. Non-admin cannot set preset
            $this->actingAs($this->player)
                ->postJson("/admin/ludo/color-prediction/rounds/{$round->id}/preset", ['preset_number' => 5])
                ->assertStatus(403);

            // 3. Admin sets preset number to 5 (Green + Violet + Big)
            $this->actingAs($this->admin)
                ->postJson("/admin/ludo/color-prediction/rounds/{$round->id}/preset", ['preset_number' => 5])
                ->assertStatus(200)
                ->assertJson(['success' => true, 'admin_preset_number' => 5]);

            // 4. Advance time past ends_at and settle
            Carbon::setTestNow(Carbon::create(2026, 12, 9, 14, 1, 2));
            $settled = $service->settleRound($round->id);

            $this->assertEquals('settled', $settled->status);
            $this->assertEquals(5, $settled->result_number);
            $this->assertEquals('green_violet', $settled->result_color);
            $this->assertEquals('big', $settled->result_size);
            $this->assertEquals('admin_manual', $settled->result_source);

            // With 2% fee on 100 => effective = 98:
            // Green on 5 => 1.5x = 147
            // Violet on 5 => 4.5x = 441
            // Number 5 => 9.0x = 882
            // Big on 5 => 2.0x = 196
            // Total Payout = 147 + 441 + 882 + 196 = 1666
            $this->assertEquals(1666, $settled->total_payout_amount);
            $this->assertEquals(4600 + 1666, $this->player->fresh()->coins);

            // 5. Idempotency check: settling again does not double credit
            $service->settleRound($round->id);
            $this->assertEquals(4600 + 1666, $this->player->fresh()->coins);

            // 6. Player history & profile render cleanly with settled bets
            $this->actingAs($this->player)->get('/history?tab=game')->assertStatus(200)->assertSee('WON');
            $this->actingAs($this->player)->get('/profile')->assertStatus(200)->assertSee('BETS PLAYED');
        } finally {
            Carbon::setTestNow();
        }
    }

    public function test_betting_is_rejected_during_lock_window_and_on_insufficient_balance(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 12, 9, 14, 5, 57)); // 3s left in 1m round (lock is 5s)

        try {
            $this->actingAs($this->player);
            $this->postJson('/color-prediction/bet', [
                'room' => '1m',
                'bet_type' => 'color',
                'bet_value' => 'red',
                'amount' => 100,
            ])->assertStatus(422);

            // Move to open window and test insufficient balance
            Carbon::setTestNow(Carbon::create(2026, 12, 9, 14, 6, 10));
            $this->postJson('/color-prediction/bet', [
                'room' => '1m',
                'bet_type' => 'color',
                'bet_value' => 'red',
                'amount' => 999999,
            ])->assertStatus(422);
        } finally {
            Carbon::setTestNow();
        }
    }

    public function test_admin_console_dashboard_rounds_and_reports_render(): void
    {
        $this->actingAs($this->admin);

        $this->get('/admin/ludo/dashboard')->assertStatus(200)->assertSee('Live WinGo Rooms');
        $this->get('/admin/ludo/color-prediction')->assertStatus(200)->assertSee('Outcome Simulator');
        $this->getJson('/admin/ludo/color-prediction/live?room=1m')->assertStatus(200)->assertJsonStructure([
            'selected_room',
            'auto_mode',
            'room_tabs',
            'active_round',
            'exposure',
            'live_bets',
            'recent_settled',
        ]);
        $this->get('/admin/ludo/color-prediction/rounds')->assertStatus(200);
        $this->get('/admin/ludo/settings')->assertStatus(200)->assertSee('Color Prediction (WinGo) Game Rules');
        $this->get('/admin/ludo/reports')->assertStatus(200)->assertSee('Color Rounds CSV');

        $this->postJson('/admin/ludo/color-prediction/auto-mode', ['auto_mode' => 'lowest_payout'])
            ->assertStatus(200)
            ->assertJson(['success' => true, 'auto_mode' => 'lowest_payout']);
    }
}
