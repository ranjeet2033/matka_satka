<?php

namespace App\Http\Controllers;

use App\Models\MatkaMarket;
use App\Models\MatkaResult;
use App\Models\MatkaTip;
use App\Services\MatkaService;
use App\Services\MatkaSoftwareApiService;
use App\Services\SattaApiService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class MatkaController extends Controller
{
    public function __construct(private MatkaService $matkaService)
    {
    }

    public function home()
    {
        $this->runThrottledAutoProcess();

        $mumbaiMarkets = MatkaMarket::where('category', 'mumbai')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $delhiMarkets = MatkaMarket::where('category', 'delhi')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $starlineMarkets = MatkaMarket::where('category', 'starline')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        // Attach latest slots for starline
        $starlineSlots = [];
        foreach ($starlineMarkets as $sm) {
            $latestDate = MatkaResult::where('market_id', $sm->id)->max('result_date');
            $starlineSlots[$sm->id] = $latestDate
                ? MatkaResult::where('market_id', $sm->id)->whereDate('result_date', $latestDate)->orderBy('id')->get()
                : collect();
        }

        $liveMarkets = MatkaMarket::where('is_active', true)
            ->where('is_live', true)
            ->orderByDesc('updated_at')
            ->take(3)
            ->get();

        if ($liveMarkets->count() < 3) {
            $extra = $mumbaiMarkets->whereNotIn('id', $liveMarkets->pluck('id'))
                ->where('is_highlighted', true)
                ->take(3 - $liveMarkets->count());
            $liveMarkets = $liveMarkets->concat($extra);
        }
        $liveMarket = $liveMarkets->first() ?? $mumbaiMarkets->first();

        $tips = MatkaTip::where('is_active', true)->orderBy('sort_order')->get()->groupBy('tip_type');

        $goldenAnk = $tips->get('golden_ank')?->first()?->payload['digits'] ?? ['2', '3', '6', '1'];
        $weekRaja = $tips->get('week_raja')?->first();
        $weekRajkumar = $tips->get('week_rajkumar')?->first();
        $leakPredictions = $tips->get('leak_prediction') ?? collect();
        $dailyCharts = $tips->get('daily_chart') ?? collect();
        $weeklyChart = $tips->get('weekly_chart')?->first();
        $monthlyChart = $tips->get('monthly_chart')?->first();
        $siteSettings = $tips->get('site_settings')?->first()?->payload ?? [];
        $vipPlans = $tips->get('vip_plans')?->first()?->payload['plans'] ?? [];
        $faqs = $tips->get('faq') ?? collect();

        $defaultLoadMarket = $mumbaiMarkets->firstWhere('slug', 'main-bazar') ?? $mumbaiMarkets->first();
        $initialLoad = $defaultLoadMarket
            ? $this->matkaService->getNumberLoad($defaultLoadMarket->id, 'open')
            : [];

        $statsMarkets = $mumbaiMarkets->whereIn('slug', ['golden-morning', 'kalyan', 'main-bazar'])->take(3);
        if ($statsMarkets->isEmpty()) {
            $statsMarkets = $mumbaiMarkets->take(2);
        }
        $marketStats = [];
        foreach ($statsMarkets as $sm) {
            $marketStats[$sm->id] = [
                'market' => $sm,
                'stats' => $this->matkaService->getFavoriteAndBandStats($sm->id),
            ];
        }

        $extApi = app(MatkaSoftwareApiService::class);
        $extMatka = $extApi->isEnabled() ? $extApi->fetchLiveMatka() : ['ok' => false, 'data' => []];
        $extSattaKing = $extApi->isEnabled() ? $extApi->fetchSattaKing() : ['ok' => false, 'data' => []];

        $sattaApi = app(SattaApiService::class);
        $sattaApiBoard = $sattaApi->getConfig()['enabled'] ? $sattaApi->fetchResults() : ['ok' => false, 'data' => []];

        return view('matka.home', compact(
            'mumbaiMarkets',
            'delhiMarkets',
            'starlineMarkets',
            'starlineSlots',
            'liveMarket',
            'liveMarkets',
            'goldenAnk',
            'weekRaja',
            'weekRajkumar',
            'leakPredictions',
            'dailyCharts',
            'weeklyChart',
            'monthlyChart',
            'defaultLoadMarket',
            'initialLoad',
            'marketStats',
            'siteSettings',
            'vipPlans',
            'faqs',
            'extMatka',
            'extSattaKing',
            'sattaApiBoard'
        ));
    }

    public function liveResults(): JsonResponse
    {
        $this->runThrottledAutoProcess();

        $markets = MatkaMarket::where('is_active', true)
            ->orderBy('sort_order')
            ->get(['id', 'name', 'slug', 'category', 'open_time', 'close_time', 'current_open_patti', 'current_jodi', 'current_close_patti', 'prev_jodi', 'final_ank', 'is_live', 'is_loading', 'updated_at']);

        $liveMarkets = $markets->where('is_live', true)->sortByDesc('updated_at')->take(3)->values();
        if ($liveMarkets->count() < 3) {
            $extra = $markets->whereNotIn('id', $liveMarkets->pluck('id'))->take(3 - $liveMarkets->count());
            $liveMarkets = $liveMarkets->concat($extra)->values();
        }
        $liveMarket = $liveMarkets->first() ?? $markets->first();

        return response()->json([
            'ok' => true,
            'timestamp' => now()->format('h:i:s A'),
            'live_market' => $liveMarket,
            'live_markets' => $liveMarkets,
            'markets' => $markets,
        ]);
    }

    public function numberLoad(Request $request): JsonResponse
    {
        $marketId = (int) $request->query('market_id', 1);
        $session = $request->query('session', 'open') === 'close' ? 'close' : 'open';

        $market = MatkaMarket::find($marketId);
        if (!$market) {
            return response()->json(['ok' => false, 'message' => 'Market not found'], 404);
        }

        return response()->json([
            'ok' => true,
            'market' => $market->name,
            'session' => ucfirst($session),
            'loads' => $this->matkaService->getNumberLoad($market->id, $session),
        ]);
    }

    public function marketStats(Request $request): JsonResponse
    {
        $marketId = (int) $request->query('market_id', 1);
        $market = MatkaMarket::find($marketId);
        if (!$market) {
            return response()->json(['ok' => false, 'message' => 'Market not found'], 404);
        }

        return response()->json([
            'ok' => true,
            'market' => $market->name,
            'stats' => $this->matkaService->getFavoriteAndBandStats($market->id),
        ]);
    }

    public function chart(string $slug)
    {
        $market = MatkaMarket::where('slug', $slug)->firstOrFail();

        if ($market->category === 'starline') {
            $starlineData = $this->matkaService->buildStarlineChartRows($market);
            return view('matka.chart_starline', compact('market', 'starlineData'));
        }

        $weeks = $this->matkaService->buildWeeklyChartRows($market);
        $stats = $this->matkaService->getFavoriteAndBandStats($market->id);
        $years = collect($weeks)->pluck('year')->unique()->sortDesc()->values();

        return view('matka.chart', compact('market', 'weeks', 'stats', 'years'));
    }

    public function jodiChart(Request $request, string $slug)
    {
        return $this->renderRecordChart($request, $slug, 'jodi');
    }

    public function panelChart(Request $request, string $slug)
    {
        return $this->renderRecordChart($request, $slug, 'panel');
    }

    private function renderRecordChart(Request $request, string $slug, string $type)
    {
        $market = MatkaMarket::where('slug', $slug)->firstOrFail();

        if ($market->category === 'starline') {
            $starlineData = $this->matkaService->buildStarlineChartRows($market);
            return view('matka.chart_starline', compact('market', 'starlineData'));
        }

        $selectedYear = $request->filled('year') ? (int) $request->query('year') : null;
        $selectedMonth = $request->filled('month') ? (int) $request->query('month') : null;

        $allYears = MatkaResult::where('market_id', $market->id)
            ->selectRaw('YEAR(result_date) as yr')
            ->distinct()
            ->orderByDesc('yr')
            ->pluck('yr')
            ->filter()
            ->values();

        if ($allYears->isEmpty()) {
            $allYears = collect([(int) date('Y')]);
        }

        $weeks = $this->matkaService->buildWeeklyChartRows($market, $selectedYear, $selectedMonth);
        $matkaService = $this->matkaService;
        $view = $type === 'jodi' ? 'matka.chart_jodi' : 'matka.chart_panel';

        return view($view, compact('market', 'weeks', 'allYears', 'selectedYear', 'selectedMonth', 'matkaService'));
    }

    public function page(string $slug)
    {
        $pages = [
            'kalyan-matka' => ['title' => 'Kalyan Matka — Golden Morning Guide', 'subtitle' => 'Complete Kalyan Matka History, Timing & Rules'],
            'satta-king' => ['title' => 'Satta King — Delhi Market Live', 'subtitle' => 'Disawar, Gali, Faridabad, Ghaziabad Results & Charts'],
            'milan-matka' => ['title' => 'Milan Day & Milan Night Matka', 'subtitle' => 'Fastest Milan Day & Night Live Updates and Charts'],
            'madhur-matka' => ['title' => 'Madhur Day & Madhur Night Matka', 'subtitle' => 'Daily Madhur Matka Results, Jodi & Panel Records'],
            'bhootnath-matka' => ['title' => 'Bhootnath Day & Night Matka', 'subtitle' => 'Bhootnath Market Timings & Historical Chart'],
            'vip-membership' => ['title' => 'VIP Zone Membership', 'subtitle' => 'Exclusive Daily & Weekly Golden Morning Tips'],
            'play-online-game' => ['title' => 'How To Play Matka Online', 'subtitle' => 'Complete Matka Calculation Guide: Ank, Jodi, Patti & Sangam'],
            'playing-information' => ['title' => 'Matka Playing Information', 'subtitle' => 'Rules, Payout Rates & Timing Schedule'],
            'membership' => ['title' => 'Golden Morning VIP Membership', 'subtitle' => 'Trial, Daily, Weekly & Monthly VIP Plans'],
            'advertisement' => ['title' => 'Advertise With Golden Morning', 'subtitle' => 'Publish Your Market Result or Banner Ad'],
            'contact' => ['title' => 'Contact Golden Morning', 'subtitle' => '24/7 Support via WhatsApp, Telegram & Email'],
            'about' => ['title' => 'About Golden Morning Matka', 'subtitle' => 'Fast, Fair & Trusted Live Matka Results Portal'],
            'tos' => ['title' => 'Terms & Conditions', 'subtitle' => 'Platform Usage Guidelines & Rules'],
            'privacy' => ['title' => 'Privacy Policy', 'subtitle' => 'How We Protect Your Account & Data'],
        ];

        $pageData = $pages[$slug] ?? [
            'title' => ucwords(str_replace('-', ' ', $slug)),
            'subtitle' => 'Golden Morning Matka Information',
        ];

        $markets = MatkaMarket::where('is_active', true)->orderBy('sort_order')->get();
        $siteSettings = MatkaTip::where('tip_type', 'site_settings')->first()?->payload ?? [];
        $vipPlans = MatkaTip::where('tip_type', 'vip_plans')->first()?->payload['plans'] ?? [];
        $payouts = MatkaService::GAME_PAYOUTS;

        $pageMarkets = match ($slug) {
            'kalyan-matka' => $markets->filter(fn ($m) => str_contains($m->slug, 'kalyan')),
            'satta-king' => $markets->where('category', 'delhi'),
            'milan-matka' => $markets->filter(fn ($m) => str_contains($m->slug, 'milan')),
            'madhur-matka' => $markets->filter(fn ($m) => str_contains($m->slug, 'madhur')),
            'bhootnath-matka' => $markets->filter(fn ($m) => str_contains($m->slug, 'bhootnath')),
            default => $markets->take(12),
        };

        $activeVip = null;
        $vipLeakTips = collect();
        if (in_array($slug, ['membership', 'vip-membership'], true) && auth()->check()) {
            $sub = MatkaTip::where('tip_type', 'vip_subscription')
                ->where('title', 'user_' . auth()->id())
                ->where('is_active', true)
                ->first();
            if ($sub && !empty($sub->payload['expires_at']) && now()->lt($sub->payload['expires_at'])) {
                $activeVip = $sub->payload;
                $vipLeakTips = MatkaTip::where('tip_type', 'leak_prediction')->where('is_active', true)->get();
            }
        }

        $aboutStats = [
            'markets_count' => $markets->count(),
            'results_count' => MatkaResult::count(),
        ];

        return view('matka.page', compact('slug', 'pageData', 'markets', 'pageMarkets', 'siteSettings', 'vipPlans', 'payouts', 'activeVip', 'vipLeakTips', 'aboutStats'));
    }

    public function submitContact(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|min:2|max:100',
            'contact' => 'required|string|min:5|max:120',
            'subject' => 'required|string|min:3|max:140',
            'message' => 'required|string|min:5|max:1000',
        ]);

        MatkaTip::create([
            'tip_type' => 'contact_message',
            'title' => "Contact: {$data['subject']} ({$data['name']})",
            'tip_date' => Carbon::today(),
            'payload' => $data,
            'is_active' => true,
        ]);

        return back()->with('success', 'आपका संदेश प्राप्त हो गया है! हमारी सपोर्ट टीम जल्द संपर्क करेगी।');
    }

    public function submitAdInquiry(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|min:2|max:100',
            'market_or_site' => 'required|string|min:2|max:120',
            'contact' => 'required|string|min:6|max:100',
            'package' => 'required|in:banner_ad,market_listing,vip_notice',
            'message' => 'nullable|string|max:500',
        ]);

        MatkaTip::create([
            'tip_type' => 'ad_inquiry',
            'title' => "Ad Inquiry: {$data['market_or_site']} ({$data['package']})",
            'tip_date' => Carbon::today(),
            'payload' => $data,
            'is_active' => true,
        ]);

        return back()->with('success', 'आपकी Advertisement रिक्वेस्ट सबमिट हो गई है! हमारी टीम जल्द संपर्क करेगी।');
    }

    public function sitemap()
    {
        $nowIso = now()->toAtomString();
        $urls = [
            ['loc' => url('/'), 'lastmod' => $nowIso, 'changefreq' => 'always', 'priority' => '1.0'],
            ['loc' => url('/play'), 'lastmod' => $nowIso, 'changefreq' => 'daily', 'priority' => '0.9'],
            ['loc' => url('/forum/satta-matka-guessing-forum'), 'lastmod' => $nowIso, 'changefreq' => 'hourly', 'priority' => '0.8'],
            ['loc' => url('/forum/satta-king-guessing-forum'), 'lastmod' => $nowIso, 'changefreq' => 'hourly', 'priority' => '0.8'],
            ['loc' => url('/forum/experts-guessing-forum'), 'lastmod' => $nowIso, 'changefreq' => 'hourly', 'priority' => '0.8'],
        ];

        $staticPaths = [
            '/page/kalyan-matka', '/page/satta-king', '/page/milan-matka', '/page/madhur-matka',
            '/page/bhootnath-matka', '/page/play-online-game', '/page/playing-information',
            '/membership', '/advertisement', '/contact', '/about', '/tos', '/privacy',
        ];
        foreach ($staticPaths as $path) {
            $urls[] = ['loc' => url($path), 'lastmod' => $nowIso, 'changefreq' => 'weekly', 'priority' => '0.7'];
        }

        $markets = MatkaMarket::where('is_active', true)->orderBy('sort_order')->get();
        foreach ($markets as $market) {
            $lastmod = ($market->updated_at ?? now())->toAtomString();
            $urls[] = ['loc' => $market->chartUrl(), 'lastmod' => $lastmod, 'changefreq' => 'daily', 'priority' => '0.9'];
            if ($market->category !== 'starline') {
                $urls[] = ['loc' => $market->jodiChartUrl(), 'lastmod' => $lastmod, 'changefreq' => 'daily', 'priority' => '0.85'];
                $urls[] = ['loc' => $market->panelChartUrl(), 'lastmod' => $lastmod, 'changefreq' => 'daily', 'priority' => '0.85'];
            }
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($urls as $u) {
            $xml .= "  <url>\n";
            $xml .= '    <loc>' . htmlspecialchars($u['loc'], ENT_XML1, 'UTF-8') . "</loc>\n";
            $xml .= '    <lastmod>' . $u['lastmod'] . "</lastmod>\n";
            $xml .= '    <changefreq>' . $u['changefreq'] . "</changefreq>\n";
            $xml .= '    <priority>' . $u['priority'] . "</priority>\n";
            $xml .= "  </url>\n";
        }
        $xml .= '</urlset>';

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    public function sattaApiCron(SattaApiService $sattaApiService): JsonResponse
    {
        if (!Cache::add('satta_api_cron_lock', true, 50)) {
            return response()->json(['ok' => true, 'skipped' => true, 'message' => 'Recently synced within 50s.']);
        }

        return response()->json($sattaApiService->syncMarketsToDatabase(true));
    }

    private function runThrottledAutoProcess(): void
    {
        if (Cache::add('matka_auto_process_lock', true, 30)) {
            try {
                $this->matkaService->processScheduledAutoResults();
            } catch (\Throwable $e) {
                // Keep public endpoints resilient
            }
        }

        if (Cache::add('satta_api_sync_lock', true, 60)) {
            try {
                $sattaApi = app(SattaApiService::class);
                if ($sattaApi->getConfig()['enabled']) {
                    $sattaApi->syncMarketsToDatabase(false);
                }
            } catch (\Throwable $e) {
                // Keep public endpoints resilient
            }
        }
    }
}
