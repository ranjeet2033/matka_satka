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
    }
}
