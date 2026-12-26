<?php

namespace Database\Seeders;

use App\Models\MatkaForumPost;
use App\Models\MatkaMarket;
use App\Models\MatkaResult;
use App\Models\MatkaTip;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class MatkaSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedDefaultUsers();
        $this->call(MatkaDynamicContentSeeder::class);

        if (MatkaMarket::count() > 0) {
            return;
        }

        $today = Carbon::today();

        $mumbaiMarkets = [
            ['GOLDEN MUMBAI MORNING', 'golden-mumbai-morning', '09:15 AM', '10:15 AM', 'Daily', true, true, '258', '57', '160', '5'],
            ['KARNATAKA DAY', 'karnataka-day', '10:00 AM', '11:00 AM', 'Daily', false, false, '346', '38', '279', '3'],
            ['KALYAN MORNING', 'kalyan-morning', '11:00 AM', '12:02 PM', 'Daily', false, false, '148', '36', '123', '6'],
            ['SRIDEVI', 'sridevi', '11:35 AM', '12:35 PM', 'Daily', false, false, '249', '59', '450', '9'],
            ['TIME BAZAR', 'time-bazar', '01:00 PM', '02:00 PM', 'Mon-Sat', false, false, '135', '94', '680', '4'],
            ['MADHUR DAY', 'madhur-day', '01:30 PM', '02:30 PM', 'Daily', false, false, '268', '62', '390', '2'],
            ['MILAN DAY', 'milan-day', '03:00 PM', '05:00 PM', 'Mon-Sat', true, false, '478', '91', '560', '1'],
            ['RAJDHANI DAY', 'rajdhani-day', '03:10 PM', '05:10 PM', 'Mon-Sat', false, false, '179', '74', '239', '4'],
            ['SUPREME DAY', 'supreme-day', '03:35 PM', '05:35 PM', 'Mon-Sat', false, false, '359', '70', '190', '0'],
            ['KALYAN', 'kalyan', '04:15 PM', '06:15 PM', 'Mon-Sat', true, true, '160', '73', '689', '5'],
            ['SRIDEVI NIGHT', 'sridevi-night', '07:00 PM', '08:00 PM', 'Daily', false, false, '237', '28', '189', '8'],
            ['MADHUR NIGHT', 'madhur-night', '08:30 PM', '10:30 PM', 'Daily', false, false, '149', '45', '258', '5'],
            ['SUPREME NIGHT', 'supreme-night', '08:45 PM', '10:45 PM', 'Mon-Sat', false, false, '369', '82', '129', '2'],
            ['MILAN NIGHT', 'milan-night', '09:00 PM', '11:00 PM', 'Mon-Sat', true, false, '458', '76', '349', '6'],
            ['KALYAN NIGHT', 'kalyan-night', '09:25 PM', '11:30 PM', 'Mon-Fri', true, false, '240', '64', '590', '4'],
            ['RAJDHANI NIGHT', 'rajdhani-night', '09:35 PM', '11:45 PM', 'Mon-Fri', false, false, '156', '27', '340', '7'],
            ['MAIN BAZAR', 'main-bazar', '09:40 PM', '12:05 AM', 'Mon-Fri', true, false, '378', '85', '230', '8'],
            ['GOLDEN MUMBAI NIGHT', 'golden-mumbai-night', '09:00 PM', '11:00 PM', 'Daily', true, false, '127', '09', '450', '9'],
            ['BHOOTNATH DAY', 'bhootnath-day', '12:15 PM', '01:15 PM', 'Daily', false, false, '138', '21', '470', '1'],
            ['BHOOTNATH NIGHT', 'bhootnath-night', '08:15 PM', '09:45 PM', 'Daily', false, false, '260', '83', '148', '3'],
        ];

        $order = 1;
        $marketMap = [];
        foreach ($mumbaiMarkets as $m) {
            $market = MatkaMarket::create([
                'name' => $m[0],
                'slug' => $m[1],
                'category' => 'mumbai',
                'open_time' => $m[2],
                'close_time' => $m[3],
                'schedule' => $m[4],
                'is_highlighted' => $m[5],
                'is_live' => $m[6],
                'is_active' => true,
                'sort_order' => $order++,
                'current_open_patti' => $m[7],
                'current_jodi' => $m[8],
                'current_close_patti' => $m[9],
                'final_ank' => $m[10],
                'last_result_date' => $today,
            ]);
            $marketMap[$m[1]] = $market;
        }

        $delhiMarkets = [
            ['DELHI BAZAR', 'delhi-bazar', '03:00 PM', 'Daily', '41', '78', false],
            ['SHRI GANESH', 'shri-ganesh', '04:30 PM', 'Daily', '19', '64', false],
            ['FARIDABAD', 'faridabad', '06:00 PM', 'Daily', '82', '35', false],
            ['GHAZIABAD', 'ghaziabad', '09:30 PM', 'Daily', '27', '91', false],
            ['GALI', 'gali', '11:30 PM', 'Daily', '60', '14', false],
            ['DISAWAR', 'disawar', '05:00 AM', 'Daily', '38', '53', true],
        ];

        foreach ($delhiMarkets as $d) {
            $market = MatkaMarket::create([
                'name' => $d[0],
                'slug' => $d[1],
                'category' => 'delhi',
                'open_time' => $d[2],
                'close_time' => $d[2],
                'schedule' => $d[3],
                'is_highlighted' => $d[6],
                'is_live' => $d[6],
                'is_active' => true,
                'sort_order' => $order++,
                'prev_jodi' => $d[4],
                'current_jodi' => $d[5],
                'last_result_date' => $today,
            ]);
            $marketMap[$d[1]] = $market;
        }

        $starlineMarkets = [
            ['NEW BAZAR STAR LINE', 'new-bazar-star-line', '09:30 AM', '08:27 PM', 'Daily'],
            ['RENUKA LINE', 'renuka-line', '10:18 AM', '07:01 PM', 'Mon-Sat'],
        ];

        foreach ($starlineMarkets as $s) {
            $market = MatkaMarket::create([
                'name' => $s[0],
                'slug' => $s[1],
                'category' => 'starline',
                'open_time' => $s[2],
                'close_time' => $s[3],
                'schedule' => $s[4],
                'is_highlighted' => false,
                'is_live' => false,
                'is_active' => true,
                'sort_order' => $order++,
                'last_result_date' => $today,
            ]);
            $marketMap[$s[1]] = $market;
        }

        // Seed 60 days of historical results for Mumbai & Delhi markets
        $samplePattis = [
            '120', '134', '145', '158', '160', '179', '180', '190',
            '224', '236', '248', '250', '269', '278', '289', '290',
            '335', '347', '358', '360', '379', '388', '390', '446',
            '457', '468', '470', '489', '556', '567', '578', '589',
            '668', '679', '680', '778', '789', '880', '890', '118',
        ];

        foreach ($marketMap as $slug => $market) {
            if ($market->category === 'starline') {
                $slots = $slug === 'new-bazar-star-line'
                    ? ['09:30 AM', '10:30 AM', '11:30 AM', '12:30 PM', '01:30 PM', '02:30 PM', '03:30 PM', '04:30 PM', '05:30 PM', '06:30 PM', '07:30 PM', '08:27 PM']
                    : ['10:18 AM', '11:18 AM', '12:18 PM', '01:18 PM', '02:18 PM', '03:18 PM', '04:18 PM', '05:18 PM', '06:18 PM', '07:01 PM'];

                for ($d = 0; $d < 14; $d++) {
                    $date = $today->copy()->subDays($d);
                    foreach ($slots as $idx => $slot) {
                        $patti = $samplePattis[($d * 7 + $idx * 3 + $market->id) % count($samplePattis)];
                        $ank = (string) (array_sum(str_split($patti)) % 10);
                        MatkaResult::create([
                            'market_id' => $market->id,
                            'result_date' => $date,
                            'slot_label' => $slot,
                            'open_patti' => $patti,
                            'open_ank' => $ank,
                        ]);
                    }
                }
                continue;
            }

            $historyDays = str_contains($slug, 'golden') ? 365 : 60;
            for ($d = 0; $d < $historyDays; $d++) {
                $date = $today->copy()->subDays($d);
                if ($market->category === 'mumbai' && $market->schedule === 'Mon-Sat' && $date->isSunday()) {
                    continue;
                }
                if ($market->category === 'mumbai' && $market->schedule === 'Mon-Fri' && $date->isWeekend()) {
                    continue;
                }

                if ($d === 0 && $market->current_jodi) {
                    $openPatti = $market->current_open_patti;
                    $closePatti = $market->current_close_patti;
                    $jodi = $market->current_jodi;
                    $openAnk = $openPatti ? (string) (array_sum(str_split($openPatti)) % 10) : substr($jodi, 0, 1);
                    $closeAnk = $closePatti ? (string) (array_sum(str_split($closePatti)) % 10) : substr($jodi, 1, 1);
                } else {
                    $openPatti = $market->category === 'mumbai' ? $samplePattis[($d * 3 + $market->id) % count($samplePattis)] : null;
                    $closePatti = $market->category === 'mumbai' ? $samplePattis[($d * 5 + $market->id + 7) % count($samplePattis)] : null;
                    $openAnk = $openPatti ? (string) (array_sum(str_split($openPatti)) % 10) : (string) (($d * 3 + $market->id) % 10);
                    $closeAnk = $closePatti ? (string) (array_sum(str_split($closePatti)) % 10) : (string) (($d * 7 + $market->id + 2) % 10);
                    $jodi = $openAnk . $closeAnk;
                }

                MatkaResult::create([
                    'market_id' => $market->id,
                    'result_date' => $date,
                    'open_patti' => $openPatti,
                    'open_ank' => $openAnk,
                    'jodi' => $jodi,
                    'close_patti' => $closePatti,
                    'close_ank' => $closeAnk,
                ]);
            }
        }

        // Seed Tips & Charts
        MatkaTip::create([
            'tip_type' => 'golden_ank',
            'title' => 'Today Golden Ank',
            'tip_date' => $today,
            'payload' => ['digits' => ['2', '3', '6', '1']],
            'sort_order' => 1,
        ]);

        MatkaTip::create([
            'tip_type' => 'week_raja',
            'title' => 'Week Ka Raja',
            'tip_date' => $today,
            'payload' => ['jodis' => ['42', '47'], 'ank' => '4', 'pattis' => ['338', '699']],
            'sort_order' => 1,
        ]);

        MatkaTip::create([
            'tip_type' => 'week_rajkumar',
            'title' => 'Week Ka Rajkumar',
            'tip_date' => $today,
            'payload' => ['jodis' => ['81', '86'], 'ank' => '8', 'pattis' => ['260', '350']],
            'sort_order' => 2,
        ]);

        $leakMarkets = [
            ['golden-morning', '5', '258', '7', '160'],
            ['kalyan', '7', '160', '3', '689'],
            ['kalyan-night', '6', '240', '4', '590'],
            ['main-bazar', '8', '378', '5', '230'],
        ];
        foreach ($leakMarkets as $idx => $lm) {
            MatkaTip::create([
                'tip_type' => 'leak_prediction',
                'market_id' => $marketMap[$lm[0]]->id ?? null,
                'title' => strtoupper(str_replace('-', ' ', $lm[0])),
                'tip_date' => $today,
                'payload' => [
                    'open_ank' => $lm[1],
                    'open_patti' => $lm[2],
                    'close_ank' => $lm[3],
                    'close_patti' => $lm[4],
                ],
                'sort_order' => $idx + 1,
            ]);
        }

        $dailyTipSlugs = ['golden-morning', 'sridevi', 'time-bazar', 'madhur-day', 'milan-day', 'kalyan', 'madhur-night', 'milan-night', 'main-bazar'];
        foreach ($dailyTipSlugs as $idx => $slug) {
            $d1 = ($idx + 2) % 10;
            $d2 = ($idx + 5) % 10;
            $d3 = ($idx + 8) % 10;
            MatkaTip::create([
                'tip_type' => 'daily_chart',
                'market_id' => $marketMap[$slug]->id ?? null,
                'title' => $marketMap[$slug]->name ?? strtoupper($slug),
                'tip_date' => $today,
                'payload' => [
                    'otc' => [$d1, $d2, $d3],
                    'pattis' => ['129', '230', '348', '140', '258', '366', '170', '288', '396'],
                    'jodis' => [$d1 . $d2, $d2 . $d1, $d1 . $d3, $d3 . $d1, $d2 . $d3, $d3 . $d2],
                    'pass_badge' => $idx % 2 === 0 ? "Single Open {$d1} Pass" : "Achuk Jodi {$d1}{$d2} Pass",
                ],
                'sort_order' => $idx + 1,
            ]);
        }

        MatkaTip::create([
            'tip_type' => 'weekly_chart',
            'title' => 'Weekly Matka Chart (Mon - Sat)',
            'tip_date' => $today,
            'payload' => [
                'weekly_open' => '2 - 5 - 7 - 9',
                'weekly_close' => '1 - 3 - 6 - 8',
                'weekly_motor' => '1234678',
                'weekly_series' => '25-57-79-92',
                'days' => [
                    ['day' => 'Mon', 'kalyan' => '2-7 | 27, 72 | 156, 340', 'main' => '3-8 | 38, 83 | 120, 440'],
                    ['day' => 'Tue', 'kalyan' => '4-9 | 49, 94 | 239, 450', 'main' => '1-6 | 16, 61 | 146, 240'],
                    ['day' => 'Wed', 'kalyan' => '5-0 | 50, 05 | 140, 280', 'main' => '4-9 | 49, 94 | 158, 360'],
                    ['day' => 'Thu', 'kalyan' => '1-6 | 16, 61 | 128, 358', 'main' => '2-7 | 27, 72 | 138, 250'],
                    ['day' => 'Fri', 'kalyan' => '3-8 | 38, 83 | 139, 260', 'main' => '5-0 | 50, 05 | 168, 370'],
                    ['day' => 'Sat', 'kalyan' => '2-7 | 27, 72 | 147, 250', 'main' => 'Holiday / Special'],
                ],
            ],
            'sort_order' => 1,
        ]);

        MatkaTip::create([
            'tip_type' => 'monthly_chart',
            'title' => 'Golden Morning Monthly Special Report',
            'tip_date' => $today,
            'payload' => [
                'specials' => [
                    ['label' => 'सोम में विस्फोट (Mon Blast)', 'ank' => '2 - 7', 'jodi' => '24, 29, 74, 79', 'patti' => '129, 345, 578'],
                    ['label' => 'बुध धमाका (Wed Dhamaka)', 'ank' => '5 - 0', 'jodi' => '51, 56, 01, 06', 'patti' => '140, 230, 550'],
                    ['label' => 'गुरुवार स्पेशल (Thu Special)', 'ank' => '3 - 8', 'jodi' => '33, 38, 83, 88', 'patti' => '139, 260, 440'],
                    ['label' => 'शुक्र चैलेंज (Fri Challenge)', 'ank' => '4 - 9', 'jodi' => '42, 47, 92, 97', 'patti' => '158, 270, 360'],
                ],
            ],
            'sort_order' => 1,
        ]);

        // Ensure at least one user exists for forum posts
        $user = User::first() ?? User::create([
            'name' => 'Prof. Golden Master',
            'username' => 'goldenmaster',
            'email' => 'master@goldenmorning.in',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'coins' => 10000,
        ]);

        $forumSamples = [
            ['satta-matka-guessing-forum', 'kalyan', 'Kalyan Today Strong OTC', 'Kalyan strong open today: 2 - 7 - 5. Jodi 27, 72, 57. Play safe with patti 160, 258.', '2, 7, 5', '27, 72, 57', '160, 258', 24, true],
            ['satta-matka-guessing-forum', 'golden-morning', 'Golden Morning Fix Line', 'Morning chart line se aaj 5 aur 0 strong hai. Open patti 258 check karein.', '5, 0', '57, 05, 50', '258, 140', 18, false],
            ['satta-king-guessing-forum', 'disawar', 'Disawar & Gali Leak Jodi', 'Disawar single shot 53, 35 aur support mein 58, 85 rakhein.', '5, 3', '53, 35, 58', '---', 31, true],
            ['experts-guessing-forum', 'main-bazar', 'Main Bazar Expert Calculation', 'Weekly motor line se aaj 8 aur 3 solid ban raha hai. Panel 378 - 230.', '8, 3', '85, 35, 80', '378, 230', 15, true],
        ];

        foreach ($forumSamples as $fs) {
            MatkaForumPost::create([
                'user_id' => $user->id,
                'forum_slug' => $fs[0],
                'market_id' => $marketMap[$fs[1]]->id ?? null,
                'title' => $fs[2],
                'content' => $fs[3],
                'open_ank' => $fs[4],
                'jodi' => $fs[5],
                'patti' => $fs[6],
                'likes_count' => $fs[7],
                'is_pinned' => $fs[8],
                'is_approved' => true,
            ]);
        }

        $this->call(MatkaDynamicContentSeeder::class);
    }

    private function seedDefaultUsers(): void
    {
        $accounts = [
            [
                'email' => 'admin@goldenmorning.in',
                'name' => 'Golden Morning Super Admin',
                'username' => 'gmadmin',
                'phone' => '9999900001',
                'password' => 'Admin@12345',
                'role' => 'superadmin',
                'coins' => 50000,
            ],
            [
                'email' => 'moderator@goldenmorning.in',
                'name' => 'Golden Morning Moderator',
                'username' => 'gmmoderator',
                'phone' => '9999900002',
                'password' => 'Mod@12345',
                'role' => 'moderator',
                'coins' => 10000,
            ],
            [
                'email' => 'player@goldenmorning.in',
                'name' => 'Demo Customer',
                'username' => 'demoplayer',
                'phone' => '9999900003',
                'password' => 'Player@12345',
                'role' => 'user',
                'coins' => 10000,
            ],
            [
                'email' => 'vip@goldenmorning.in',
                'name' => 'VIP Customer',
                'username' => 'vipplayer',
                'phone' => '9999900004',
                'password' => 'Vip@12345',
                'role' => 'user',
                'coins' => 25000,
            ],
        ];

        foreach ($accounts as $acc) {
            User::updateOrCreate(
                ['email' => $acc['email']],
                [
                    'name' => $acc['name'],
                    'username' => $acc['username'],
                    'phone' => $acc['phone'],
                    'password' => Hash::make($acc['password']),
                    'role' => $acc['role'],
                    'status' => 'active',
                    'coins' => $acc['coins'],
                ]
            );
        }
    }
}
