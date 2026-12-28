<?php

namespace App\Services;

use App\Models\LudoSetting;
use App\Models\MatkaMarket;
use App\Models\MatkaResult;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class SattaApiService
{
    public const DEFAULT_URL = 'https://sattaapi.com/wp-json/satta/v1/results';
    public const DEFAULT_API_KEY = 'ZYLUGD7JOIS6JHHONXP2';
    public const DEFAULT_DOMAIN_KEY = 'YYCTKRWVZ0TORLQH3ZH2CCMRV';
    public const DEFAULT_DOMAIN = 'goldenmorningresult.in';

    public function __construct(private MatkaService $matkaService)
    {
    }

    public function getConfig(): array
    {
        try {
            $url = trim((string) LudoSetting::get('satta_api_url', '')) ?: self::DEFAULT_URL;
            $apiKey = trim((string) LudoSetting::get('satta_api_key', '')) ?: (string) env('SATTA_API_KEY', self::DEFAULT_API_KEY);
            $domainKey = trim((string) LudoSetting::get('satta_api_domain_key', '')) ?: (string) env('SATTA_API_DOMAIN_KEY', self::DEFAULT_DOMAIN_KEY);
            $domain = trim((string) LudoSetting::get('satta_api_domain', '')) ?: (string) env('SATTA_API_DOMAIN', self::DEFAULT_DOMAIN);
            $enabled = LudoSetting::get('satta_api_enabled', '1') === '1';
        } catch (\Throwable $e) {
            $url = self::DEFAULT_URL;
            $apiKey = (string) env('SATTA_API_KEY', self::DEFAULT_API_KEY);
            $domainKey = (string) env('SATTA_API_DOMAIN_KEY', self::DEFAULT_DOMAIN_KEY);
            $domain = (string) env('SATTA_API_DOMAIN', self::DEFAULT_DOMAIN);
            $enabled = true;
        }

        return [
            'url' => $url,
            'api_key' => $apiKey,
            'domain_key' => $domainKey,
            'domain' => $domain,
            'enabled' => $enabled && $apiKey !== '' && $domainKey !== '' && $domain !== '',
        ];
    }

    public function fetchResults(bool $forceRefresh = false): array
    {
        $cfg = $this->getConfig();
        if (!$cfg['enabled']) {
            return ['ok' => false, 'data' => [], 'error' => 'SattaAPI is disabled or credentials missing.'];
        }

        $cacheKey = 'satta_api_com_results';
        if ($forceRefresh) {
            Cache::forget($cacheKey);
        }

        $cached = Cache::get($cacheKey);
        if (is_array($cached) && ($cached['ok'] ?? false)) {
            return $cached;
        }

        try {
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
                'User-Agent' => 'Mozilla/5.0',
            ])->timeout(25)->post($cfg['url'], [
                'api_key' => $cfg['api_key'],
                'domain_key' => $cfg['domain_key'],
                'domain' => $cfg['domain'],
            ]);

            $json = $response->json();
            if ($response->successful() && is_array($json) && !empty($json['results']['status']) && isset($json['results']['data'])) {
                $payload = [
                    'ok' => true,
                    'expiry' => $json['expiry'] ?? null,
                    'data' => $json['results']['data'],
                    'fetched_at' => now()->format('d-m-Y h:i A'),
                ];
                Cache::put($cacheKey, $payload, now()->addSeconds(55));
                Cache::put($cacheKey . '_backup', $payload, now()->addHours(12));
                return $payload;
            }

            $backup = Cache::get($cacheKey . '_backup');
            if (is_array($backup) && ($backup['ok'] ?? false)) {
                return $backup;
            }

            return [
                'ok' => false,
                'data' => [],
                'error' => $json['results']['message'] ?? $json['message'] ?? ('HTTP ' . $response->status()),
            ];
        } catch (\Throwable $e) {
            $backup = Cache::get($cacheKey . '_backup');
            if (is_array($backup) && ($backup['ok'] ?? false)) {
                return $backup;
            }

            return [
                'ok' => false,
                'data' => [],
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Sync matching markets from sattaapi.com into matka_markets, matka_results & settle bets.
     */
    public function syncMarketsToDatabase(bool $forceRefresh = true): array
    {
        $res = $this->fetchResults($forceRefresh);
        if (!$res['ok']) {
            return ['ok' => false, 'synced' => 0, 'total_api' => 0, 'error' => $res['error'] ?? 'Fetch failed'];
        }

        $apiRows = $res['data'];
        $apiByName = [];
        foreach ($apiRows as $row) {
            $name = strtoupper(trim((string) ($row['name'] ?? '')));
            if ($name !== '') {
                $apiByName[$name] = $row;
            }
        }

        $markets = MatkaMarket::where('is_active', true)->where('category', '!=', 'starline')->get();
        $synced = 0;

        foreach ($markets as $market) {
            $key = strtoupper(trim($market->name));
            if (!isset($apiByName[$key])) {
                continue;
            }

            $row = $apiByName[$key];
            $openPatti = preg_replace('/\D+/', '', (string) ($row['open'] ?? ''));
            $closePatti = preg_replace('/\D+/', '', (string) ($row['close'] ?? ''));
            $rawJodi = preg_replace('/\D+/', '', (string) ($row['jodi'] ?? ''));

            if ($openPatti === '' && $closePatti === '' && $rawJodi === '') {
                continue;
            }

            $openPatti = strlen($openPatti) === 3 ? $openPatti : null;
            $closePatti = strlen($closePatti) === 3 ? $closePatti : null;

            $openAnk = $this->matkaService->calculateAnkFromPatti($openPatti);
            $closeAnk = $this->matkaService->calculateAnkFromPatti($closePatti);
            $jodi = null;

            if ($market->category === 'delhi') {
                $jodi = $rawJodi !== '' ? str_pad(substr($rawJodi, -2), 2, '0', STR_PAD_LEFT) : null;
                if (!$jodi) {
                    continue;
                }
                $openAnk = substr($jodi, 0, 1);
                $closeAnk = substr($jodi, 1, 1);
            } else {
                if (strlen($rawJodi) >= 2) {
                    $jodi = substr($rawJodi, 0, 2);
                    $openAnk = $openAnk ?? substr($jodi, 0, 1);
                    $closeAnk = $closeAnk ?? substr($jodi, 1, 1);
                } elseif (strlen($rawJodi) === 1 && $openAnk === null) {
                    $openAnk = $rawJodi;
                }
            }

            try {
                $resultDate = !empty($row['date']) ? Carbon::parse($row['date'])->format('Y-m-d') : now()->format('Y-m-d');
            } catch (\Throwable $e) {
                $resultDate = now()->format('Y-m-d');
            }

            $changed = (
                $market->current_open_patti !== $openPatti ||
                $market->current_close_patti !== $closePatti ||
                $market->current_jodi !== $jodi
            );

            if ($market->category === 'delhi') {
                if ($jodi !== $market->current_jodi) {
                    $market->prev_jodi = $market->current_jodi ?? $market->prev_jodi;
                }
                $market->current_jodi = $jodi;
            } else {
                $market->current_open_patti = $openPatti ?? $market->current_open_patti;
                $market->current_jodi = $jodi;
                $market->current_close_patti = $closePatti;
                $market->final_ank = $closeAnk ?? $openAnk ?? $market->final_ank;
            }

            $market->is_loading = false;
            $market->last_result_date = $resultDate;
            $market->save();

            MatkaResult::updateOrCreate(
                [
                    'market_id' => $market->id,
                    'result_date' => $resultDate,
                    'slot_label' => null,
                ],
                [
                    'open_patti' => $openPatti,
                    'open_ank' => $openAnk,
                    'jodi' => $jodi,
                    'close_patti' => $closePatti,
                    'close_ank' => $closeAnk,
                ]
            );

            if ($changed) {
                $this->matkaService->settleMarketBets($market, $resultDate, $openPatti, $closePatti, $jodi);
            }

            $synced++;
        }

        return [
            'ok' => true,
            'synced' => $synced,
            'total_api' => count($apiRows),
            'expiry' => $res['expiry'] ?? null,
            'fetched_at' => $res['fetched_at'] ?? now()->format('d-m-Y h:i A'),
        ];
    }
}
