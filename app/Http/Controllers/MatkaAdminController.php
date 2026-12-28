<?php

namespace App\Http\Controllers;

use App\Models\LudoLedgerTransaction;
use App\Models\LudoSetting;
use App\Models\LudoUpiDeposit;
use App\Models\LudoWithdrawalRequest;
use App\Models\MatkaBet;
use App\Models\MatkaForumPost;
use App\Models\MatkaMarket;
use App\Models\MatkaResult;
use App\Models\MatkaTip;
use App\Models\User;
use App\Services\MatkaService;
use App\Services\MatkaSoftwareApiService;
use App\Services\SattaApiService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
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
        $resultMode = LudoSetting::get('matka_result_mode', 'manual');

        return view('matka.admin.dashboard', compact('stats', 'markets', 'recentBets', 'todayResults', 'resultMode'));
    }

    public function clearCache()
    {
        Artisan::call('optimize:clear');

        return response()->json([
            'ok' => true,
            'message' => 'Config, route, view, and application cache cleared successfully!',
            'timezone' => config('app.timezone'),
        ]);
    }

    public function setResultMode(Request $request)
    {
        $data = $request->validate([
            'matka_result_mode' => 'required|in:manual,least_payout,random',
        ]);
        LudoSetting::set('matka_result_mode', $data['matka_result_mode']);

        return back()->with('success', 'Platform Result Mode set to: ' . strtoupper(str_replace('_', ' ', $data['matka_result_mode'])));
    }

    public function markets(Request $request)
    {
        $category = $request->query('category');
        $q = trim((string) $request->query('q', ''));

        $query = MatkaMarket::orderBy('sort_order');
        if ($category) {
            $query->where('category', $category);
        }
        if ($q !== '') {
            $query->where('name', 'like', "%{$q}%");
        }
        $markets = $query->paginate(25)->withQueryString();

        return view('matka.admin.markets', compact('markets', 'category', 'q'));
    }

    public function storeMarket(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100|unique:matka_markets,name',
            'category' => 'required|in:mumbai,delhi,starline',
            'open_time' => 'nullable|string|max:30',
            'close_time' => 'nullable|string|max:30',
            'schedule' => 'required|string|max:40',
            'sort_order' => 'nullable|integer|min:0|max:9999',
            'final_ank' => 'nullable|regex:/^\d$/',
        ], [
            'name.unique' => 'A market with this name already exists.',
            'final_ank.regex' => 'Final Ank must be a single digit (0-9).',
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
            'name' => 'required|string|max:100|unique:matka_markets,name,' . $id,
            'category' => 'required|in:mumbai,delhi,starline',
            'open_time' => 'nullable|string|max:30',
            'close_time' => 'nullable|string|max:30',
            'schedule' => 'required|string|max:40',
            'sort_order' => 'nullable|integer|min:0|max:9999',
            'final_ank' => 'nullable|regex:/^\d$/',
        ], [
            'final_ank.regex' => 'Final Ank must be a single digit (0-9).',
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

    public function toggleLiveMarket(int $id)
    {
        $market = MatkaMarket::findOrFail($id);
        $market->update(['is_live' => !$market->is_live]);
        $state = $market->is_live ? 'added to' : 'removed from';
        return back()->with('success', "{$market->name} {$state} Live Matka Results (2-3 Markets).");
    }

    public function toggleLoadingMarket(int $id)
    {
        $market = MatkaMarket::findOrFail($id);
        $newLoading = !$market->is_loading;
        $market->update([
            'is_loading' => $newLoading,
            'is_live' => $newLoading ? true : $market->is_live,
        ]);
        return back()->with('success', "{$market->name} " . ($newLoading ? 'marked as Loading...' : 'Loading cleared.'));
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
            'open_patti' => 'nullable|regex:/^\d{3}$/',
            'jodi' => 'nullable|regex:/^\d{2}$/',
            'close_patti' => 'nullable|regex:/^\d{3}$/',
            'slot_label' => 'nullable|string|max:30',
            'is_live' => 'nullable|boolean',
        ], [
            'open_patti.regex' => 'Open Patti must be exactly 3 digits (e.g. 160).',
            'close_patti.regex' => 'Close Patti must be exactly 3 digits (e.g. 689).',
            'jodi.regex' => 'Jodi must be exactly 2 digits (e.g. 73).',
        ]);

        if (empty($data['open_patti']) && empty($data['close_patti']) && empty($data['jodi'])) {
            return back()->withErrors(['open_patti' => 'Please enter at least Open Patti, Close Patti, or Jodi.'])->withInput();
        }

        $market = MatkaMarket::findOrFail($data['market_id']);
        $openPatti = !empty($data['open_patti']) ? preg_replace('/\D+/', '', $data['open_patti']) : null;
        $closePatti = !empty($data['close_patti']) ? preg_replace('/\D+/', '', $data['close_patti']) : null;
        $jodi = !empty($data['jodi']) ? preg_replace('/\D+/', '', $data['jodi']) : null;

        $openAnk = $this->matkaService->calculateAnkFromPatti($openPatti);
        $closeAnk = $this->matkaService->calculateAnkFromPatti($closePatti);

        if ($market->category === 'delhi') {
            if ($jodi && $jodi !== $market->current_jodi) {
                $market->prev_jodi = $market->current_jodi ?? $market->prev_jodi;
            }
            $market->current_jodi = $jodi ?? $market->current_jodi;
        } else {
            // Case 1: Only Open Patti declared (e.g. 128 -> 128-1)
            if ($openPatti && !$closePatti && !$jodi) {
                $market->current_open_patti = $openPatti;
                $market->current_jodi = null;
                $market->current_close_patti = null;
                $market->final_ank = $openAnk;
            }
            // Case 2: Only Close Patti declared after Open Patti (e.g. 450 -> 128-19-450)
            elseif (!$openPatti && $closePatti) {
                $openPatti = $market->current_open_patti;
                $openAnk = $this->matkaService->calculateAnkFromPatti($openPatti);
                if (!$jodi && $openAnk !== null && $closeAnk !== null) {
                    $jodi = $openAnk . $closeAnk;
                }
                $market->current_close_patti = $closePatti;
                $market->current_jodi = $jodi;
                $market->final_ank = $closeAnk ?? $market->final_ank;
            }
            // Case 3: Both Open & Close (or full Jodi) declared
            else {
                if (!$jodi && $openAnk !== null && $closeAnk !== null) {
                    $jodi = $openAnk . $closeAnk;
                }
                $market->current_open_patti = $openPatti ?? $market->current_open_patti;
                $market->current_jodi = $jodi ?? $market->current_jodi;
                $market->current_close_patti = $closePatti ?? $market->current_close_patti;
                $market->final_ank = $closeAnk ?? $openAnk ?? $market->final_ank;
            }
        }

        if ($request->boolean('is_live')) {
            $market->is_live = true;
        }
        $market->is_loading = false;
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

    public function autoDeclareResult(Request $request)
    {
        $data = $request->validate([
            'market_id' => 'required|exists:matka_markets,id',
            'result_date' => 'required|date',
            'mode' => 'required|in:least_payout,random',
            'session' => 'nullable|in:open,full',
            'slot_label' => 'nullable|string|max:30',
        ]);

        $session = $data['session'] ?? 'full';
        $market = MatkaMarket::findOrFail($data['market_id']);
        $generated = $this->matkaService->generateAutoResult($market, $data['result_date'], $data['mode'], $session);

        $openPatti = $generated['open_patti'];
        $closePatti = $generated['close_patti'];
        $jodi = $generated['jodi'];
        $openAnk = $this->matkaService->calculateAnkFromPatti($openPatti) ?? ($jodi ? substr($jodi, 0, 1) : null);
        $closeAnk = $this->matkaService->calculateAnkFromPatti($closePatti) ?? ($jodi && strlen($jodi) >= 2 ? substr($jodi, 1, 1) : null);

        if ($market->category === 'delhi' && $jodi && $jodi !== $market->current_jodi) {
            $market->prev_jodi = $market->current_jodi ?? $market->prev_jodi;
        }

        if ($request->boolean('is_live')) {
            $market->is_live = true;
        }
        $market->is_loading = false;

        if ($session === 'open' && $market->category !== 'delhi') {
            $market->current_open_patti = $openPatti;
            $market->current_jodi = null;
            $market->current_close_patti = null;
            $market->final_ank = $openAnk;
        } else {
            $market->current_open_patti = $openPatti ?? $market->current_open_patti;
            $market->current_jodi = $jodi;
            $market->current_close_patti = $closePatti ?? $market->current_close_patti;
            $market->final_ank = $closeAnk ?? $openAnk ?? $market->final_ank;
        }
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
                'open_ank' => $openAnk,
                'jodi' => $jodi,
                'close_patti' => $closePatti,
                'close_ank' => $closeAnk,
            ]
        );

        $settled = $this->matkaService->settleMarketBets($market, $data['result_date'], $openPatti, $closePatti, $jodi);
        $label = $market->formattedDisplayResult();

        return back()->with('success', "🤖 Auto Result ({$data['mode']}) declared for {$market->name}: {$label} ({$settled} bets settled)");
    }

    public function results(Request $request)
    {
        $markets = MatkaMarket::orderBy('sort_order')->get();
        $marketId = $request->query('market_id');
        $date = $request->query('date');

        $query = MatkaResult::with('market')->orderByDesc('result_date')->orderByDesc('id');
        if ($marketId) {
            $query->where('market_id', (int) $marketId);
        }
        if ($date) {
            $query->whereDate('result_date', $date);
        }
        $results = $query->paginate(30)->withQueryString();

        return view('matka.admin.results', compact('markets', 'results', 'marketId', 'date'));
    }

    public function deleteResult(int $id)
    {
        MatkaResult::findOrFail($id)->delete();
        return back()->with('success', 'Chart result entry deleted.');
    }

    public function generateYearlyChart(Request $request)
    {
        $data = $request->validate([
            'target' => 'required|string',
            'days' => 'nullable|integer|min:1|max:730',
        ]);

        $days = (int) ($data['days'] ?? 365);

        if ($data['target'] === 'golden') {
            $markets = MatkaMarket::where(function ($q) {
                $q->whereIn('slug', ['golden-morning', 'golden-mumbai-morning', 'golden-night', 'golden-mumbai-night'])
                    ->orWhere('name', 'like', '%GOLDEN%MORNING%')
                    ->orWhere('name', 'like', '%GOLDEN%NIGHT%');
            })->get();
        } else {
            $markets = MatkaMarket::where('id', (int) $data['target'])->get();
        }

        if ($markets->isEmpty()) {
            return back()->withErrors(['target' => 'No matching market found for yearly chart update.']);
        }

        $totalRows = 0;
        $names = [];
        foreach ($markets as $market) {
            $totalRows += $this->matkaService->generateYearlyChart($market, $days, true);
            $names[] = $market->name;
        }

        return back()->with('success', "Updated {$days}-day random Jodi & Panel chart ({$totalRows} entries) for: " . implode(', ', $names));
    }

    public function updateResult(Request $request, int $id)
    {
        $result = MatkaResult::findOrFail($id);
        $data = $request->validate([
            'open_patti' => 'nullable|regex:/^\d{3}$/',
            'jodi' => 'nullable|regex:/^\d{2}$/',
            'close_patti' => 'nullable|regex:/^\d{3}$/',
            'slot_label' => 'nullable|string|max:30',
        ], [
            'open_patti.regex' => 'Open Patti must be 3 digits.',
            'close_patti.regex' => 'Close Patti must be 3 digits.',
            'jodi.regex' => 'Jodi must be 2 digits.',
        ]);

        $openPatti = !empty($data['open_patti']) ? preg_replace('/\D+/', '', $data['open_patti']) : null;
        $closePatti = !empty($data['close_patti']) ? preg_replace('/\D+/', '', $data['close_patti']) : null;
        $openAnk = $this->matkaService->calculateAnkFromPatti($openPatti);
        $closeAnk = $this->matkaService->calculateAnkFromPatti($closePatti);
        $jodi = !empty($data['jodi']) ? preg_replace('/\D+/', '', $data['jodi']) : (($openAnk !== null && $closeAnk !== null) ? $openAnk . $closeAnk : $result->jodi);

        $result->update([
            'open_patti' => $openPatti,
            'open_ank' => $openAnk ?? ($jodi ? substr($jodi, 0, 1) : null),
            'jodi' => $jodi,
            'close_patti' => $closePatti,
            'close_ank' => $closeAnk ?? ($jodi && strlen($jodi) >= 2 ? substr($jodi, 1, 1) : null),
            'slot_label' => $data['slot_label'] ?? $result->slot_label,
        ]);

        return back()->with('success', 'Chart result updated.');
    }

    public function tips()
    {
        $tips = MatkaTip::with('market')->orderBy('tip_type')->orderBy('sort_order')->get();
        $markets = MatkaMarket::where('is_active', true)->orderBy('sort_order')->get();
        return view('matka.admin.tips', compact('tips', 'markets'));
    }

    public function updateGoldenAnk(Request $request)
    {
        $request->validate([
            'digits' => ['required', 'regex:/^\s*\d\s*(,\s*\d\s*){3}$/'],
        ], [
            'digits.regex' => 'Golden Ank must be 4 single digits separated by commas (e.g. 2,3,6,1).',
        ]);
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
            'open_ank' => 'required|regex:/^\d$/',
            'open_patti' => 'required|regex:/^\d{3}$/',
            'close_ank' => 'required|regex:/^\d$/',
            'close_patti' => 'required|regex:/^\d{3}$/',
        ], [
            'open_ank.regex' => 'Open Ank must be a single digit (0-9).',
            'close_ank.regex' => 'Close Ank must be a single digit (0-9).',
            'open_patti.regex' => 'Open Patti must be 3 digits.',
            'close_patti.regex' => 'Close Patti must be 3 digits.',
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

    public function updateSiteSettings(Request $request)
    {
        $data = $request->validate([
            'site_name' => 'required|string|max:80',
            'hero_word_left' => 'required|string|max:30',
            'hero_word_right' => 'required|string|max:30',
            'whatsapp_url' => 'required|url|max:255',
            'telegram_url' => 'required|url|max:255',
            'instagram_url' => 'nullable|url|max:255',
            'youtube_url' => 'nullable|url|max:255',
            'facebook_url' => 'nullable|url|max:255',
            'support_email' => 'required|email|max:140',
            'notice_text' => 'required|string|max:500',
            'footer_text' => 'nullable|string|max:500',
            'logo' => 'nullable|image|mimes:png,jpg,jpeg,webp,svg|max:2048',
        ]);

        $existing = MatkaTip::where('tip_type', 'site_settings')->first()?->payload ?? [];
        $logoUrl = $existing['logo_url'] ?? null;

        if ($request->hasFile('logo')) {
            $dir = public_path('uploads/matka');
            if (!is_dir($dir)) {
                @mkdir($dir, 0755, true);
            }
            $file = $request->file('logo');
            $filename = 'logo-' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $filename);
            $logoUrl = 'uploads/matka/' . $filename;
        }

        unset($data['logo']);
        $data['logo_url'] = $logoUrl;

        MatkaTip::updateOrCreate(
            ['tip_type' => 'site_settings'],
            [
                'title' => 'Golden Morning Site Settings',
                'tip_date' => Carbon::today(),
                'payload' => $data,
                'is_active' => true,
            ]
        );

        return back()->with('success', 'Site Branding, Logo & Social Media links updated.');
    }

    public function storeFaq(Request $request)
    {
        $data = $request->validate([
            'question' => 'required|string|max:240',
            'answer' => 'required|string|max:1000',
        ]);

        MatkaTip::create([
            'tip_type' => 'faq',
            'title' => $data['question'],
            'tip_date' => Carbon::today(),
            'payload' => $data,
            'is_active' => true,
            'sort_order' => MatkaTip::where('tip_type', 'faq')->count() + 1,
        ]);

        return back()->with('success', 'FAQ added.');
    }

    public function updateWeeklyChart(Request $request)
    {
        $data = $request->validate([
            'weekly_open' => 'required|string|max:60',
            'weekly_close' => 'required|string|max:60',
            'weekly_motor' => 'required|string|max:40',
        ]);

        $tip = MatkaTip::firstOrNew(['tip_type' => 'weekly_chart']);
        $payload = $tip->payload ?? [];
        $payload['weekly_open'] = $data['weekly_open'];
        $payload['weekly_close'] = $data['weekly_close'];
        $payload['weekly_motor'] = $data['weekly_motor'];

        $tip->title = $tip->title ?: 'Weekly Matka Chart (Mon - Sat)';
        $tip->tip_date = Carbon::today();
        $tip->payload = $payload;
        $tip->is_active = true;
        $tip->save();

        return back()->with('success', 'Weekly Chart header updated.');
    }

    public function updateVipPlans(Request $request)
    {
        $names = $request->input('name', []);
        $prices = $request->input('price', []);
        $descs = $request->input('desc', []);
        $plans = [];
        foreach ($names as $idx => $name) {
            if (trim((string) $name) === '') {
                continue;
            }
            $plans[] = [
                'name' => trim((string) $name),
                'price' => trim((string) ($prices[$idx] ?? '₹500')),
                'desc' => trim((string) ($descs[$idx] ?? '')),
            ];
        }

        MatkaTip::updateOrCreate(
            ['tip_type' => 'vip_plans'],
            [
                'title' => 'VIP Membership Plans',
                'tip_date' => Carbon::today(),
                'payload' => ['plans' => $plans],
                'is_active' => true,
            ]
        );

        return back()->with('success', 'VIP Plans updated.');
    }

    public function updateMonthlyChart(Request $request)
    {
        $labels = $request->input('label', []);
        $anks = $request->input('ank', []);
        $jodis = $request->input('jodi', []);
        $pattis = $request->input('patti', []);
        $specials = [];
        foreach ($labels as $idx => $label) {
            if (trim((string) $label) === '') {
                continue;
            }
            $specials[] = [
                'label' => trim((string) $label),
                'ank' => trim((string) ($anks[$idx] ?? '')),
                'jodi' => trim((string) ($jodis[$idx] ?? '')),
                'patti' => trim((string) ($pattis[$idx] ?? '')),
            ];
        }

        MatkaTip::updateOrCreate(
            ['tip_type' => 'monthly_chart'],
            [
                'title' => 'Golden Morning Monthly Special Report',
                'tip_date' => Carbon::today(),
                'payload' => ['specials' => $specials],
                'is_active' => true,
            ]
        );

        return back()->with('success', 'Monthly Special Report updated.');
    }

    public function deleteTip(int $id)
    {
        MatkaTip::findOrFail($id)->delete();
        return back()->with('success', 'Tip deleted.');
    }

    public function forum(Request $request)
    {
        $markets = MatkaMarket::orderBy('sort_order')->get();
        $forumSlug = $request->query('forum_slug');
        $marketId = $request->query('market_id');
        $q = trim((string) $request->query('q', ''));

        $query = MatkaForumPost::with(['user', 'market'])->orderByDesc('created_at');
        if ($forumSlug) {
            $query->where('forum_slug', $forumSlug);
        }
        if ($marketId) {
            $query->where('market_id', (int) $marketId);
        }
        if ($q !== '') {
            $query->where('content', 'like', "%{$q}%");
        }
        $posts = $query->paginate(25)->withQueryString();

        return view('matka.admin.forum', compact('posts', 'markets', 'forumSlug', 'marketId', 'q'));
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
        $date = $request->query('date');
        $q = trim((string) $request->query('q', ''));

        $query = MatkaBet::with(['user', 'market'])->orderByDesc('created_at');
        if ($status) {
            $query->where('status', $status);
        }
        if ($marketId) {
            $query->where('market_id', (int) $marketId);
        }
        if ($date) {
            $query->whereDate('bet_date', $date);
        }
        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('digit', 'like', "%{$q}%")
                    ->orWhereHas('user', function ($uq) use ($q) {
                        $uq->where('name', 'like', "%{$q}%")->orWhere('username', 'like', "%{$q}%");
                    });
            });
        }
        $bets = $query->paginate(30)->withQueryString();

        return view('matka.admin.bets', compact('bets', 'markets', 'status', 'marketId', 'date', 'q'));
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

    public function settleSingleBet(Request $request, int $id)
    {
        $data = $request->validate(['outcome' => 'required|in:won,lost']);
        DB::transaction(function () use ($id, $data) {
            $bet = MatkaBet::where('id', $id)->where('status', 'pending')->lockForUpdate()->firstOrFail();
            if ($data['outcome'] === 'won') {
                $payout = (float) ($bet->potential_win > 0 ? $bet->potential_win : $bet->amount * 9.5);
                $bet->update(['status' => 'won', 'win_amount' => $payout]);
                if ($bet->user) {
                    $bet->user->increment('coins', $payout);
                }
            } else {
                $bet->update(['status' => 'lost', 'win_amount' => 0]);
            }
        });

        return back()->with('success', "Bet marked as {$data['outcome']}.");
    }

    public function users(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $role = $request->query('role');
        $status = $request->query('status');

        $query = User::orderByDesc('id');
        if ($role) {
            $query->where('role', $role);
        }
        if ($status) {
            $query->where('status', $status);
        }
        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('username', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%");
            });
        }
        $users = $query->paginate(25)->withQueryString();
        return view('matka.admin.users', compact('users', 'q', 'role', 'status'));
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
            $before = (float) $user->coins;
            if ($data['action'] === 'add') {
                $user->increment('coins', $amt);
                $delta = (int) $amt;
                $after = $before + $amt;
            } else {
                $after = max(0, $before - $amt);
                $delta = (int) ($after - $before);
                $user->coins = $after;
                $user->save();
            }

            LudoLedgerTransaction::create([
                'tx_uid' => 'TX-' . strtoupper(Str::random(10)),
                'user_id' => $user->id,
                'type' => 'admin_adjustment',
                'points_delta' => $delta,
                'balance_before' => (int) $before,
                'balance_after' => (int) $after,
                'status' => 'successful',
                'description' => 'Admin wallet adjustment (' . $data['action'] . ' ₹' . $amt . ')',
                'reason' => 'Admin manual adjustment',
                'created_by_admin_id' => auth()->id(),
            ]);
        });

        return back()->with('success', 'User wallet balance updated.');
    }

    public function updateUserRoleStatus(Request $request, int $id)
    {
        $data = $request->validate([
            'role' => 'required|in:user,moderator,admin,superadmin',
            'status' => 'required|in:active,suspended',
        ]);

        $user = User::findOrFail($id);
        $user->update([
            'role' => $data['role'],
            'status' => $data['status'],
        ]);

        return back()->with('success', "{$user->name} role & status updated.");
    }

    public function toggleUserStatus(int $id)
    {
        if (auth()->id() === $id) {
            return back()->withErrors(['user' => 'You cannot deactivate your own admin account.']);
        }
        $user = User::findOrFail($id);
        $newStatus = ($user->status ?? 'active') === 'active' ? 'suspended' : 'active';
        $user->update(['status' => $newStatus]);
        $label = $newStatus === 'active' ? 'activated' : 'deactivated';

        return back()->with('success', "{$user->name} has been {$label}.");
    }

    public function userActivity(int $id)
    {
        $user = User::findOrFail($id);

        $summary = [
            'name' => $user->name,
            'username' => $user->username,
            'email' => $user->email,
            'phone' => $user->phone,
            'status' => strtoupper($user->status ?? 'active'),
            'role' => strtoupper($user->role ?? 'user'),
            'coins' => (float) $user->coins,
            'total_bets' => MatkaBet::where('user_id', $user->id)->count(),
            'total_won' => (float) MatkaBet::where('user_id', $user->id)->where('status', 'won')->sum('win_amount'),
            'total_deposited' => (float) LudoUpiDeposit::where('user_id', $user->id)->where('status', 'approved')->sum('amount'),
            'total_withdrawn' => (float) LudoWithdrawalRequest::where('user_id', $user->id)->where('status', 'approved')->sum('amount'),
            'forum_posts' => MatkaForumPost::where('user_id', $user->id)->count(),
        ];

        $bets = MatkaBet::with('market')->where('user_id', $user->id)->orderByDesc('created_at')->take(10)->get()->map(fn ($b) => [
            'market' => $b->market->name ?? '-',
            'game' => strtoupper($b->game_type) . " ({$b->session})",
            'digit' => $b->digit,
            'amount' => (float) $b->amount,
            'status' => strtoupper($b->status),
            'win_amount' => (float) $b->win_amount,
            'date' => $b->created_at?->format('d-m-Y H:i'),
        ]);

        $ledger = LudoLedgerTransaction::where('user_id', $user->id)->orderByDesc('created_at')->take(10)->get()->map(fn ($tx) => [
            'description' => $tx->description,
            'delta' => (int) $tx->points_delta,
            'balance_after' => (int) $tx->balance_after,
            'date' => $tx->created_at?->format('d-m-Y H:i'),
        ]);

        return response()->json([
            'ok' => true,
            'summary' => $summary,
            'bets' => $bets,
            'ledger' => $ledger,
        ]);
    }

    public function history(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $type = $request->query('type');
        $date = $request->query('date');

        $query = LudoLedgerTransaction::with('user')->orderByDesc('created_at');
        if ($type) {
            $query->where('type', $type);
        }
        if ($date) {
            $query->whereDate('created_at', $date);
        }
        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('description', 'like', "%{$q}%")
                    ->orWhere('tx_uid', 'like', "%{$q}%")
                    ->orWhereHas('user', fn ($uq) => $uq->where('name', 'like', "%{$q}%")->orWhere('username', 'like', "%{$q}%"));
            });
        }

        $transactions = $query->paginate(30)->withQueryString();

        return view('matka.admin.history', compact('transactions', 'q', 'type', 'date'));
    }

    public function deleteUser(int $id)
    {
        if (auth()->id() === $id) {
            return back()->withErrors(['user' => 'You cannot delete your own admin account.']);
        }
        User::findOrFail($id)->delete();
        return back()->with('success', 'User deleted.');
    }

    public function deposits(Request $request)
    {
        $status = $request->query('status');
        $q = trim((string) $request->query('q', ''));

        $query = LudoUpiDeposit::with('user')->orderByDesc('created_at');
        if ($status) {
            $query->where('status', $status);
        }
        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('utr_number', 'like', "%{$q}%")
                    ->orWhereHas('user', fn ($uq) => $uq->where('name', 'like', "%{$q}%")->orWhere('username', 'like', "%{$q}%"));
            });
        }
        $deposits = $query->paginate(25)->withQueryString();

        $paymentSettings = [
            'upi_deposits_enabled' => LudoSetting::get('upi_deposits_enabled', 'on') === 'on',
            'upi_id' => LudoSetting::get('upi_id', 'goldenmorning@upi'),
            'upi_name' => LudoSetting::get('upi_name', 'Golden Morning Matka'),
            'upi_min_deposit' => LudoSetting::get('upi_min_deposit', '100'),
            'upi_max_deposit' => LudoSetting::get('upi_max_deposit', '50000'),
            'min_withdrawal_amount' => LudoSetting::get('min_withdrawal_amount', '100'),
            'max_withdrawal_amount' => LudoSetting::get('max_withdrawal_amount', '50000'),
            'welcome_bonus_points' => LudoSetting::get('welcome_bonus_points', '100'),
            'betting_time_lock' => LudoSetting::get('betting_time_lock', 'off') === 'on',
        ];

        return view('matka.admin.deposits', compact('deposits', 'paymentSettings', 'status', 'q'));
    }

    public function updatePaymentSettings(Request $request)
    {
        $data = $request->validate([
            'upi_id' => ['required', 'string', 'max:120', 'regex:/^[a-zA-Z0-9.\-_]{2,256}@[a-zA-Z]{2,64}$/'],
            'upi_name' => 'required|string|min:2|max:120',
            'upi_min_deposit' => 'required|integer|min:10|max:100000',
            'upi_max_deposit' => 'required|integer|gte:upi_min_deposit|max:500000',
            'min_withdrawal_amount' => 'required|integer|min:10|max:100000',
            'max_withdrawal_amount' => 'required|integer|gte:min_withdrawal_amount|max:500000',
            'welcome_bonus_points' => 'nullable|integer|min:0|max:100000',
        ], [
            'upi_id.regex' => 'Enter a valid UPI ID (e.g. goldenmorning@upi).',
            'upi_max_deposit.gte' => 'Max Deposit must be greater than or equal to Min Deposit.',
            'max_withdrawal_amount.gte' => 'Max Withdrawal must be greater than or equal to Min Withdrawal.',
        ]);

        LudoSetting::set('upi_deposits_enabled', $request->boolean('upi_deposits_enabled') ? 'on' : 'off');
        LudoSetting::set('betting_time_lock', $request->boolean('betting_time_lock') ? 'on' : 'off');
        foreach ($data as $k => $v) {
            LudoSetting::set($k, (string) $v);
        }

        return back()->with('success', 'Payment & UPI settings updated successfully.');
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
                $before = (float) $dep->user->coins;
                $dep->user->increment('coins', (float) $dep->amount);
                LudoLedgerTransaction::create([
                    'tx_uid' => 'TX-' . strtoupper(Str::random(10)),
                    'user_id' => $dep->user->id,
                    'type' => 'admin_adjustment',
                    'points_delta' => (int) $dep->amount,
                    'balance_before' => (int) $before,
                    'balance_after' => (int) ($before + (float) $dep->amount),
                    'status' => 'successful',
                    'description' => "UPI Deposit Approved (UTR: {$dep->utr_number})",
                    'reason' => 'UPI Deposit Approved',
                    'created_by_admin_id' => auth()->id(),
                ]);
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

    public function withdrawals(Request $request)
    {
        $status = $request->query('status');
        $q = trim((string) $request->query('q', ''));

        $query = LudoWithdrawalRequest::with('user')->orderByDesc('created_at');
        if ($status) {
            $query->where('status', $status);
        }
        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('upi_id', 'like', "%{$q}%")
                    ->orWhere('bank_account_number', 'like', "%{$q}%")
                    ->orWhereHas('user', fn ($uq) => $uq->where('name', 'like', "%{$q}%")->orWhere('username', 'like', "%{$q}%"));
            });
        }
        $withdrawals = $query->paginate(25)->withQueryString();

        return view('matka.admin.withdrawals', compact('withdrawals', 'status', 'q'));
    }

    public function approveWithdrawal(Request $request, int $id)
    {
        $wd = LudoWithdrawalRequest::where('id', $id)->where('status', 'pending')->firstOrFail();
        $wd->update([
            'status' => 'approved',
            'admin_utr_reference' => $request->input('admin_utr_reference'),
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
                $before = (float) $wd->user->coins;
                $wd->user->increment('coins', (float) $wd->amount);
                LudoLedgerTransaction::create([
                    'tx_uid' => 'TX-' . strtoupper(Str::random(10)),
                    'user_id' => $wd->user->id,
                    'type' => 'admin_adjustment',
                    'points_delta' => (int) $wd->amount,
                    'balance_before' => (int) $before,
                    'balance_after' => (int) ($before + (float) $wd->amount),
                    'status' => 'successful',
                    'description' => "Withdrawal Rejected & Refunded ({$wd->withdrawal_uid})",
                    'reason' => 'Withdrawal Rejected Refund',
                    'created_by_admin_id' => auth()->id(),
                ]);
            }
        });

        return back()->with('success', 'Withdrawal rejected and points refunded.');
    }

    public function settings()
    {
        $admin = auth()->user();
        $siteCfg = MatkaTip::where('tip_type', 'site_settings')->first()?->payload ?? [];
        $paymentSettings = [
            'upi_deposits_enabled' => LudoSetting::get('upi_deposits_enabled', 'on') === 'on',
            'upi_id' => LudoSetting::get('upi_id', 'goldenmorning@upi'),
            'upi_name' => LudoSetting::get('upi_name', 'Golden Morning Matka'),
            'upi_min_deposit' => LudoSetting::get('upi_min_deposit', '100'),
            'upi_max_deposit' => LudoSetting::get('upi_max_deposit', '50000'),
            'min_withdrawal_amount' => LudoSetting::get('min_withdrawal_amount', '100'),
            'max_withdrawal_amount' => LudoSetting::get('max_withdrawal_amount', '50000'),
            'welcome_bonus_points' => LudoSetting::get('welcome_bonus_points', '100'),
            'betting_time_lock' => LudoSetting::get('betting_time_lock', 'off') === 'on',
        ];
        $externalApi = [
            'api_key' => LudoSetting::get('matka_api_key', ''),
            'enabled' => LudoSetting::get('matka_api_enabled', '1') === '1',
        ];
        $sattaApiCfg = app(SattaApiService::class)->getConfig();

        return view('matka.admin.settings', compact('admin', 'siteCfg', 'paymentSettings', 'externalApi', 'sattaApiCfg'));
    }

    public function updateSattaApiSettings(Request $request, SattaApiService $sattaApiService)
    {
        $data = $request->validate([
            'satta_api_url' => 'required|url|max:255',
            'satta_api_key' => 'required|string|max:120',
            'satta_api_domain_key' => 'required|string|max:120',
            'satta_api_domain' => 'required|string|max:150',
        ]);

        LudoSetting::set('satta_api_url', trim($data['satta_api_url']));
        LudoSetting::set('satta_api_key', trim($data['satta_api_key']));
        LudoSetting::set('satta_api_domain_key', trim($data['satta_api_domain_key']));
        LudoSetting::set('satta_api_domain', trim($data['satta_api_domain']));
        LudoSetting::set('satta_api_enabled', $request->boolean('satta_api_enabled') ? '1' : '0');

        if ($request->boolean('satta_api_enabled')) {
            $sync = $sattaApiService->syncMarketsToDatabase(true);
            if (!$sync['ok']) {
                return back()->withErrors(['satta_api_key' => 'Saved, but SattaAPI sync failed: ' . ($sync['error'] ?? 'Unknown error')]);
            }
            return back()->with('success', "SattaAPI saved & synced! Matched {$sync['synced']} DB markets out of {$sync['total_api']} API markets.");
        }

        return back()->with('success', 'SattaAPI settings saved.');
    }

    public function syncSattaApi(SattaApiService $sattaApiService)
    {
        $sync = $sattaApiService->syncMarketsToDatabase(true);
        if (!$sync['ok']) {
            return back()->withErrors(['satta_api_key' => 'SattaAPI Sync Failed: ' . ($sync['error'] ?? 'Unknown error')]);
        }

        return back()->with('success', "SattaAPI Synced! Updated {$sync['synced']} DB markets (Total API markets: {$sync['total_api']}).");
    }

    public function updateMatkaApiSettings(Request $request, MatkaSoftwareApiService $apiService)
    {
        $data = $request->validate([
            'matka_api_key' => 'nullable|string|max:200',
        ]);

        LudoSetting::set('matka_api_key', trim((string) ($data['matka_api_key'] ?? '')));
        LudoSetting::set('matka_api_enabled', $request->boolean('matka_api_enabled') ? '1' : '0');

        if ($apiService->isEnabled()) {
            $apiService->fetchLiveMatka(true);
            $apiService->fetchSattaKing(true);
        }

        return back()->with('success', 'External MatkaSoftware API settings saved.');
    }

    public function syncExternalApi(MatkaSoftwareApiService $apiService)
    {
        if (!$apiService->isEnabled()) {
            return back()->withErrors(['matka_api_key' => 'Please enter and enable your MatkaSoftware API Key first.']);
        }

        $live = $apiService->fetchLiveMatka(true);
        $sk = $apiService->fetchSattaKing(true);

        if (!$live['ok'] && !$sk['ok']) {
            return back()->withErrors(['matka_api_key' => 'API Sync Failed: ' . ($live['error'] ?? $sk['error'] ?? 'Unknown error')]);
        }

        $mCount = count($live['data'] ?? []);
        $skCount = count($sk['data'] ?? []);

        return back()->with('success', "Synced external markets! Matka: {$mCount} markets, Satta King: {$skCount} games.");
    }

    public function updateAdminPassword(Request $request)
    {
        $admin = auth()->user();
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'current_password' => 'required|string',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'password.confirmed' => 'New password and confirmation do not match.',
            'password.min' => 'New password must be at least 6 characters.',
        ]);

        if (!Hash::check($data['current_password'], $admin->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        $admin->update([
            'name' => $data['name'],
            'password' => Hash::make($data['password']),
        ]);

        return back()->with('success', 'Admin profile & password updated successfully.');
    }
}
