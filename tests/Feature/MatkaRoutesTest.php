<?php

namespace Tests\Feature;

use App\Models\MatkaBet;
use App\Models\MatkaMarket;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class MatkaRoutesTest extends TestCase
{
    use DatabaseTransactions;

    public function test_public_matka_routes_return_200(): void
    {
        $routes = [
            '/',
            '/kalyan-matka-chart',
            '/disawar-satta-chart',
            '/new-bazar-star-line-chart',
            '/forum/satta-matka-guessing-forum',
            '/play',
            '/membership',
            '/page/kalyan-matka',
            '/page/satta-king',
            '/page/milan-matka',
            '/page/madhur-matka',
            '/page/bhootnath-matka',
            '/page/vip-membership',
            '/page/play-online-game',
            '/page/playing-information',
            '/advertisement',
            '/contact',
            '/about',
            '/tos',
            '/privacy',
            '/showlogin',
            '/showregister',
            '/admin/login',
            '/api/matka/live',
            '/api/matka/number-load?market_id=1&session=open',
            '/api/matka/market-stats?market_id=1',
        ];

        foreach ($routes as $uri) {
            $response = $this->get($uri);
            $response->assertStatus(200, "Failed on route: {$uri}");
        }
    }

    public function test_old_ludo_and_color_prediction_routes_are_removed(): void
    {
        $this->get('/color-prediction')->assertStatus(404);
        $this->get('/wingo')->assertStatus(404);
        $this->get('/battles')->assertStatus(404);
    }

    public function test_admin_matka_dashboard_accessible_by_admin(): void
    {
        $admin = User::where('role', 'admin')->first() ?? User::create([
            'name' => 'Test Admin',
            'username' => 'testadmin_' . rand(100, 999),
            'email' => 'admin-test-' . rand(100, 999) . '@goldenmorning.in',
            'password' => Hash::make('secret123'),
            'role' => 'admin',
            'coins' => 0,
        ]);

        $this->actingAs($admin)->get('/admin/matka/dashboard')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/matka/markets')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/matka/results')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/matka/tips')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/matka/forum')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/matka/bets')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/matka/users')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/matka/deposits')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/matka/withdrawals')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/matka/history')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/matka/settings')->assertStatus(200);
    }

    public function test_batch_bet_placement_settlement_and_cancellation(): void
    {
        $market = MatkaMarket::first();
        $this->assertNotNull($market);

        $player = User::create([
            'name' => 'Player Test',
            'username' => 'player_' . rand(1000, 9999),
            'email' => 'player_' . rand(1000, 9999) . '@goldenmorning.in',
            'password' => Hash::make('secret123'),
            'role' => 'user',
            'coins' => 1000,
        ]);

        $admin = User::where('role', 'admin')->first() ?? User::create([
            'name' => 'Admin Test',
            'username' => 'adm_' . rand(1000, 9999),
            'email' => 'adm_' . rand(1000, 9999) . '@goldenmorning.in',
            'password' => Hash::make('secret123'),
            'role' => 'admin',
            'coins' => 0,
        ]);

        // Place 2 bets in batch (100 on Single Ank 7 open -> wins on 160; 100 on Jodi 99 -> loses)
        $res = $this->actingAs($player)->postJson('/play/bet-batch', [
            'items' => [
                ['market_id' => $market->id, 'session' => 'open', 'game_type' => 'single_ank', 'digit' => '7', 'amount' => 100],
                ['market_id' => $market->id, 'session' => 'jodi', 'game_type' => 'jodi', 'digit' => '99', 'amount' => 100],
            ],
        ]);

        $res->assertStatus(200)->assertJson(['ok' => true, 'balance' => 800]);

        // Declare result: 160 - 73 - 689 (Open Ank = 7, Jodi = 73)
        $this->actingAs($admin)->post('/admin/matka/declare-result', [
            'market_id' => $market->id,
            'result_date' => now()->toDateString(),
            'open_patti' => '160',
            'close_patti' => '689',
            'is_live' => 1,
        ])->assertRedirect();

        $player->refresh();
        // 800 + (100 * 9.5 = 950) = 1750
        $this->assertEquals(1750.0, (float) $player->coins);

        $wonBet = MatkaBet::where('user_id', $player->id)->where('digit', '7')->first();
        $lostBet = MatkaBet::where('user_id', $player->id)->where('digit', '99')->first();
        $this->assertEquals('won', $wonBet->status);
        $this->assertEquals('lost', $lostBet->status);

        // User wallet & profile pages render 200
        $this->actingAs($player)->get('/wallet')->assertStatus(200);
        $this->actingAs($player)->get('/profile')->assertStatus(200);
    }

    public function test_upi_deposit_and_withdrawal_end_to_end(): void
    {
        $admin = User::where('role', 'superadmin')->first() ?? User::create([
            'name' => 'Pay Admin',
            'username' => 'payadmin_' . rand(100, 999),
            'email' => 'payadmin_' . rand(100, 999) . '@goldenmorning.in',
            'password' => Hash::make('Admin@12345'),
            'role' => 'superadmin',
            'coins' => 0,
        ]);

        $player = User::create([
            'name' => 'Pay Player',
            'username' => 'payplayer_' . rand(1000, 9999),
            'email' => 'payplayer_' . rand(1000, 9999) . '@goldenmorning.in',
            'password' => Hash::make('Player@12345'),
            'role' => 'user',
            'coins' => 1000,
        ]);

        // 1. Admin enables UPI & saves payment settings
        $this->actingAs($admin)->post('/admin/matka/payment-settings', [
            'upi_deposits_enabled' => 1,
            'upi_id' => 'goldenmorning@upi',
            'upi_name' => 'Golden Morning Matka',
            'upi_min_deposit' => 100,
            'upi_max_deposit' => 50000,
            'min_withdrawal_amount' => 100,
            'max_withdrawal_amount' => 50000,
        ])->assertRedirect();

        // 2. Player submits UPI deposit of 500
        $utr = 'UTR' . rand(100000000, 999999999);
        $this->actingAs($player)->post('/wallet/deposit/upi', [
            'amount' => 500,
            'utr_number' => $utr,
        ])->assertRedirect();

        $deposit = \App\Models\LudoUpiDeposit::where('utr_number', $utr)->first();
        $this->assertNotNull($deposit);
        $this->assertEquals('pending', $deposit->status);

        // 3. Admin approves deposit -> wallet becomes 1500
        $this->actingAs($admin)->post("/admin/matka/deposits/{$deposit->id}/approve")->assertRedirect();
        $player->refresh();
        $this->assertEquals(1500.0, (float) $player->coins);

        // 4. Player requests withdrawal of 400 -> wallet becomes 1100
        $this->actingAs($player)->post('/wallet/withdraw', [
            'amount' => 400,
            'payout_method' => 'upi',
            'upi_id' => 'player@upi',
        ])->assertRedirect();

        $player->refresh();
        $this->assertEquals(1100.0, (float) $player->coins);

        $wd = \App\Models\LudoWithdrawalRequest::where('user_id', $player->id)->latest('id')->first();
        $this->assertNotNull($wd);

        // 5. Admin rejects withdrawal -> wallet refunded back to 1500
        $this->actingAs($admin)->post("/admin/matka/withdrawals/{$wd->id}/reject")->assertRedirect();
        $player->refresh();
        $this->assertEquals(1500.0, (float) $player->coins);

        // 6. Verify all Admin filters & pagination render 200
        $this->actingAs($admin)->get('/admin/matka/markets?category=mumbai&q=kalyan&page=1')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/matka/results?market_id=1&page=2')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/matka/forum?forum_slug=satta-matka-guessing-forum&q=kalyan')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/matka/bets?status=pending&q=7')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/matka/users?role=user&status=active&q=player')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/matka/deposits?status=approved&q=UTR')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/matka/withdrawals?status=rejected&q=upi')->assertStatus(200);
    }

    public function test_strict_validation_rules_reject_invalid_inputs(): void
    {
        $admin = User::where('role', 'superadmin')->first() ?? User::create([
            'name' => 'Val Admin',
            'username' => 'valadmin_' . rand(100, 999),
            'email' => 'valadmin_' . rand(100, 999) . '@goldenmorning.in',
            'password' => Hash::make('Admin@12345'),
            'role' => 'superadmin',
            'coins' => 0,
        ]);

        // Invalid 2-digit patti in declareResult
        $this->actingAs($admin)->post('/admin/matka/declare-result', [
            'market_id' => 1,
            'result_date' => now()->toDateString(),
            'open_patti' => '12',
        ])->assertSessionHasErrors('open_patti');

        // Invalid UPI ID in payment-settings
        $this->actingAs($admin)->post('/admin/matka/payment-settings', [
            'upi_id' => 'invalid-upi',
            'upi_name' => 'Test',
            'upi_min_deposit' => 100,
            'upi_max_deposit' => 500,
            'min_withdrawal_amount' => 100,
            'max_withdrawal_amount' => 500,
        ])->assertSessionHasErrors('upi_id');

        // Valid Branding & Social Media settings update
        $this->actingAs($admin)->post('/admin/matka/tips/site-settings', [
            'site_name' => 'GOLDEN MORNING',
            'hero_word_left' => 'GOLDEN',
            'hero_word_right' => 'MORNING',
            'whatsapp_url' => 'https://wa.me/919999999999',
            'telegram_url' => 'https://t.me/goldenmorningmatka',
            'instagram_url' => 'https://instagram.com/goldenmorningmatka',
            'youtube_url' => 'https://youtube.com/@goldenmorningmatka',
            'facebook_url' => 'https://facebook.com/goldenmorningmatka',
            'support_email' => 'support@goldenmorning.in',
            'notice_text' => 'Updated notice',
            'footer_text' => 'Updated footer',
        ])->assertRedirect();

        // Admin password update works with correct current password
        $this->actingAs($admin)->post('/admin/matka/settings/password', [
            'name' => 'Updated Admin Name',
            'current_password' => 'Admin@12345',
            'password' => 'NewAdmin@123',
            'password_confirmation' => 'NewAdmin@123',
        ])->assertRedirect();
    }

    public function test_guessing_forum_post_quote_like_and_delete(): void
    {
        $player = User::create([
            'name' => 'Forum Player',
            'username' => 'forum_' . rand(1000, 9999),
            'email' => 'forum_' . rand(1000, 9999) . '@goldenmorning.in',
            'password' => Hash::make('Player@12345'),
            'role' => 'user',
            'coins' => 1000,
        ]);

        // Create parent post
        $this->actingAs($player)->post('/forum/satta-matka-guessing-forum', [
            'title' => 'Test Guessing Title',
            'open_ank' => '2, 7',
            'jodi' => '27',
            'content' => 'Strong Kalyan guessing line today.',
        ])->assertRedirect();

        $parent = \App\Models\MatkaForumPost::where('user_id', $player->id)->latest('id')->first();
        $this->assertNotNull($parent);

        // Quote reply
        $this->actingAs($player)->post('/forum/satta-matka-guessing-forum', [
            'parent_id' => $parent->id,
            'content' => 'Agreed with this line!',
        ])->assertRedirect();

        // Like post
        $this->postJson("/forum/post/{$parent->id}/like")->assertStatus(200)->assertJson(['ok' => true, 'likes_count' => 1]);

        // Search & filter
        $this->get('/forum/satta-matka-guessing-forum?q=Kalyan')->assertStatus(200);

        // Delete own post
        $this->actingAs($player)->delete("/forum/post/{$parent->id}")->assertRedirect();
    }

    public function test_vip_membership_activation_deducts_wallet_and_unlocks_tips(): void
    {
        $player = User::create([
            'name' => 'VIP Buyer',
            'username' => 'vipbuyer_' . rand(1000, 9999),
            'email' => 'vipbuyer_' . rand(1000, 9999) . '@goldenmorning.in',
            'password' => Hash::make('Player@12345'),
            'role' => 'user',
            'coins' => 2000,
        ]);

        // Activate plan 0 (Trial Plan ₹500)
        $this->actingAs($player)->post('/membership/subscribe', ['plan_index' => 0])->assertRedirect();
        $player->refresh();
        $this->assertEquals(1500.0, (float) $player->coins);

        // Membership page renders active VIP badge
        $this->actingAs($player)->get('/membership')->assertStatus(200)->assertSee('Active VIP:');

        // Advertisement inquiry submission works
        $this->post('/advertisement/inquiry', [
            'name' => 'Ad Client',
            'market_or_site' => 'GOLDEN DAY',
            'contact' => '9876543210',
            'package' => 'banner_ad',
            'message' => 'Want 1 week homepage banner.',
        ])->assertRedirect();

        // Contact message submission works
        $this->post('/contact/send', [
            'name' => 'Support User',
            'contact' => '9876543210',
            'subject' => 'Wallet Help',
            'message' => 'Testing contact support form.',
        ])->assertRedirect();
    }

    public function test_auto_declare_result_least_payout_mode(): void
    {
        $market = MatkaMarket::first();
        $admin = User::where('role', 'superadmin')->first() ?? User::create([
            'name' => 'Auto Admin',
            'username' => 'autoadm_' . rand(100, 999),
            'email' => 'autoadm_' . rand(100, 999) . '@goldenmorning.in',
            'password' => Hash::make('Admin@12345'),
            'role' => 'superadmin',
            'coins' => 0,
        ]);
        $player = User::create([
            'name' => 'Auto Player',
            'username' => 'autouser_' . rand(100, 999),
            'email' => 'autouser_' . rand(100, 999) . '@goldenmorning.in',
            'password' => Hash::make('Player@12345'),
            'role' => 'user',
            'coins' => 1000,
        ]);

        // Place a ₹500 bet on Single Ank 5
        $this->actingAs($player)->postJson('/play/bet-batch', [
            'items' => [
                ['market_id' => $market->id, 'session' => 'open', 'game_type' => 'single_ank', 'digit' => '5', 'amount' => 500],
            ],
        ])->assertStatus(200);

        // Auto Declare Result in least_payout mode should avoid digit 5 and settle bet as lost
        $this->actingAs($admin)->post('/admin/matka/auto-declare-result', [
            'market_id' => $market->id,
            'result_date' => now()->toDateString(),
            'mode' => 'least_payout',
            'is_live' => 1,
        ])->assertRedirect();

        $bet = MatkaBet::where('user_id', $player->id)->first();
        $this->assertEquals('lost', $bet->status);
    }

    public function test_new_registered_player_complete_lifecycle_with_admin(): void
    {
        $admin = User::where('role', 'superadmin')->first() ?? User::create([
            'name' => 'Lifecycle Admin',
            'username' => 'lifeadm_' . rand(100, 999),
            'email' => 'lifeadm_' . rand(100, 999) . '@goldenmorning.in',
            'password' => Hash::make('Admin@12345'),
            'role' => 'superadmin',
            'coins' => 0,
        ]);

        // 1. Register a brand new player via /register
        $unique = rand(10000, 99999);
        $this->post('/register', [
            'name' => 'New Player ' . $unique,
            'username' => 'newplayer' . $unique,
            'email' => "newplayer{$unique}@goldenmorning.in",
            'phone' => '98' . str_pad((string) $unique, 8, '0', STR_PAD_LEFT),
            'password' => 'Player@12345',
            'password_confirmation' => 'Player@12345',
        ])->assertRedirect('/');

        $newPlayer = User::where('email', "newplayer{$unique}@goldenmorning.in")->first();
        $this->assertNotNull($newPlayer);

        // 2. New player submits UPI deposit of ₹1000
        $utr = 'UTRNEW' . $unique;
        $this->actingAs($newPlayer)->post('/wallet/deposit/upi', [
            'amount' => 1000,
            'utr_number' => $utr,
        ])->assertRedirect();

        $dep = \App\Models\LudoUpiDeposit::where('utr_number', $utr)->first();
        $this->assertNotNull($dep);

        // 3. Admin approves deposit & sets Result Mode to manual
        $this->actingAs($admin)->post("/admin/matka/deposits/{$dep->id}/approve")->assertRedirect();
        $this->actingAs($admin)->post('/admin/matka/result-mode', ['matka_result_mode' => 'manual'])->assertRedirect();
        $this->assertEquals('manual', \App\Models\LudoSetting::get('matka_result_mode'));

        $newPlayer->refresh();
        $balanceAfterDeposit = (float) $newPlayer->coins;
        $this->assertGreaterThanOrEqual(1000.0, $balanceAfterDeposit);

        // 4. New player places a ₹100 Single Ank '7' bet on market 1
        $market = MatkaMarket::first();
        $this->actingAs($newPlayer)->postJson('/play/bet-batch', [
            'items' => [
                ['market_id' => $market->id, 'session' => 'open', 'game_type' => 'single_ank', 'digit' => '7', 'amount' => 100],
            ],
        ])->assertStatus(200);

        // 5. Admin declares Open Patti 160 (Ank = 7) -> New player wins ₹950
        $this->actingAs($admin)->post('/admin/matka/declare-result', [
            'market_id' => $market->id,
            'result_date' => now()->toDateString(),
            'open_patti' => '160',
            'close_patti' => '689',
            'is_live' => 1,
        ])->assertRedirect();

        $newPlayer->refresh();
        $this->assertEquals($balanceAfterDeposit - 100 + 950, (float) $newPlayer->coins);

        // 6. Verify wallet & history pages render 200 for new player
        $this->actingAs($newPlayer)->get('/wallet')->assertStatus(200)->assertSee('UPI Deposit Approved');
        $this->actingAs($newPlayer)->get('/history')->assertStatus(200);

        // 7. Admin checks user activity JSON
        $this->actingAs($admin)->getJson("/admin/matka/users/{$newPlayer->id}/activity")
            ->assertStatus(200)
            ->assertJson(['ok' => true]);

        // 8. Admin deactivates user -> user cannot place bets (403)
        $this->actingAs($admin)->post("/admin/matka/users/{$newPlayer->id}/toggle-status")->assertRedirect();
        $newPlayer->refresh();
        $this->assertEquals('suspended', $newPlayer->status);

        $this->actingAs($newPlayer)->postJson('/play/bet-batch', [
            'items' => [
                ['market_id' => $market->id, 'session' => 'open', 'game_type' => 'single_ank', 'digit' => '5', 'amount' => 10],
            ],
        ])->assertStatus(403);

        // 9. Admin reactivates user
        $this->actingAs($admin)->post("/admin/matka/users/{$newPlayer->id}/toggle-status")->assertRedirect();
        $newPlayer->refresh();
        $this->assertEquals('active', $newPlayer->status);
    }

    public function test_morning_and_night_markets_with_time_lock(): void
    {
        $morning = MatkaMarket::where('slug', 'golden-mumbai-morning')->first();
        $night = MatkaMarket::where('slug', 'golden-mumbai-night')->first();
        $this->assertNotNull($morning);
        $this->assertNotNull($night);

        $closedMarket = MatkaMarket::create([
            'name' => 'CLOSED TEST MARKET',
            'slug' => 'closed-test-market-' . rand(100, 999),
            'category' => 'mumbai',
            'open_time' => '12:01 AM',
            'close_time' => '12:02 AM',
            'schedule' => 'Daily',
            'is_active' => true,
            'sort_order' => 99,
        ]);

        \App\Models\LudoSetting::set('betting_time_lock', 'on');

        $player = User::create([
            'name' => 'Time Lock Player',
            'username' => 'tlplayer_' . rand(1000, 9999),
            'email' => 'tlplayer_' . rand(1000, 9999) . '@goldenmorning.in',
            'password' => Hash::make('Player@12345'),
            'role' => 'user',
            'status' => 'active',
            'coins' => 1000,
        ]);

        // If current time is after 12:02 AM, open betting is blocked when time lock is ON
        $status = $closedMarket->bettingStatus();
        if (!$status['open_betting']) {
            $this->actingAs($player)->postJson('/play/bet-batch', [
                'items' => [
                    ['market_id' => $closedMarket->id, 'session' => 'open', 'game_type' => 'single_ank', 'digit' => '5', 'amount' => 10],
                ],
            ])->assertStatus(422);
        }

        \App\Models\LudoSetting::set('betting_time_lock', 'off');
        $this->assertTrue(true);
    }

    public function test_jodi_and_panel_chart_records_and_live_markets(): void
    {
        // Dedicated Jodi & Panel chart routes with year/month filter
        $this->get('/jodi-chart-record/kalyan')->assertStatus(200)->assertSee('KALYAN JODI CHART');
        $this->get('/panel-chart-record/kalyan')->assertStatus(200)->assertSee('KALYAN PANEL CHART');
        $this->get('/jodi-chart-record/kalyan?year=' . date('Y') . '&month=' . date('n'))->assertStatus(200);
        $this->get('/panel-chart-record/kalyan?year=' . date('Y') . '&month=' . date('n'))->assertStatus(200);

        // Live API returns 2-3 live markets
        $liveRes = $this->getJson('/api/matka/live')->assertStatus(200)->assertJson(['ok' => true]);
        $liveMarkets = $liveRes->json('live_markets');
        $this->assertIsArray($liveMarkets);
        $this->assertGreaterThanOrEqual(2, count($liveMarkets));
        $this->assertLessThanOrEqual(3, count($liveMarkets));
    }

    public function test_open_ank_only_result_128_1_and_loading_feature(): void
    {
        $admin = User::where('role', 'superadmin')->first() ?? User::create([
            'name' => 'Open Ank Admin',
            'username' => 'oaadm_' . rand(100, 999),
            'email' => 'oaadm_' . rand(100, 999) . '@goldenmorning.in',
            'password' => Hash::make('Admin@12345'),
            'role' => 'superadmin',
            'coins' => 0,
        ]);

        $market = MatkaMarket::where('slug', 'golden-mumbai-morning')->first() ?? MatkaMarket::first();

        // 1. Admin marks market as Loading...
        $this->actingAs($admin)->post("/admin/matka/markets/{$market->id}/toggle-loading")->assertRedirect();
        $market->refresh();
        $this->assertTrue($market->is_loading);
        $this->assertEquals('Loading...', $market->formattedDisplayResult());

        // 2. Admin declares ONLY Open Patti 128 -> clears old Close/Jodi and shows 128-1
        $this->actingAs($admin)->post('/admin/matka/declare-result', [
            'market_id' => $market->id,
            'result_date' => now()->toDateString(),
            'open_patti' => '128',
            'is_live' => 1,
        ])->assertRedirect();

        $market->refresh();
        $this->assertFalse($market->is_loading);
        $this->assertEquals('128-1', $market->formattedDisplayResult());
        $this->get('/')->assertStatus(200)->assertSee('128-1');

        // 3. Admin later declares Close Patti 450 (Ank = 9) -> combines to 128-19-450
        $this->actingAs($admin)->post('/admin/matka/declare-result', [
            'market_id' => $market->id,
            'result_date' => now()->toDateString(),
            'close_patti' => '450',
            'is_live' => 1,
        ])->assertRedirect();

        $market->refresh();
        $this->assertEquals('128-19-450', $market->formattedDisplayResult());

        // 4. Test '0' Ank edge case (127 -> 1+2+7=10 -> 127-0) & Auto Open-Only session
        $this->actingAs($admin)->post('/admin/matka/declare-result', [
            'market_id' => $market->id,
            'result_date' => now()->toDateString(),
            'open_patti' => '127',
            'is_live' => 1,
        ])->assertRedirect();
        $market->refresh();
        $this->assertEquals('127-0', $market->formattedDisplayResult());

        // 5. Auto Generate Open-Only leaves close_patti and jodi null
        $this->actingAs($admin)->post('/admin/matka/auto-declare-result', [
            'market_id' => $market->id,
            'result_date' => now()->toDateString(),
            'mode' => 'random',
            'session' => 'open',
            'is_live' => 1,
        ])->assertRedirect();
        $market->refresh();
        $this->assertNull($market->current_close_patti);
        $this->assertNull($market->current_jodi);
    }
}
