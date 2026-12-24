<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class MatkaRoutesTest extends TestCase
{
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
            '/api/matka/live',
            '/api/matka/number-load?market_id=1&session=open',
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
        $admin = User::where('role', 'admin')->first() ?? new User([
            'name' => 'Test Admin',
            'email' => 'admin-test@goldenmorning.in',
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
    }
}
