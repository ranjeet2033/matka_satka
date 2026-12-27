<?php

namespace App\Services;

use App\Models\LudoSetting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class MatkaSoftwareApiService
{
    private const BASE_URL = 'https://api.matkasoftware.com/v1';

    public function getApiKey(): string
    {
        try {
            $dbKey = trim((string) LudoSetting::get('matka_api_key', ''));
            if ($dbKey !== '') {
                return $dbKey;
            }
        } catch (\Throwable $e) {
            // Fallback to env if DB is unavailable
        }

        return trim((string) env('MATKA_SOFTWARE_API_KEY', ''));
    }

    public function isEnabled(): bool
    {
        if ($this->getApiKey() === '') {
            return false;
        }

        try {
            return LudoSetting::get('matka_api_enabled', '1') === '1';
        } catch (\Throwable $e) {
            return true;
        }
    }

    public function fetchLiveMatka(bool $forceRefresh = false): array
    {
        return $this->fetchEndpoint('/live', 'matka_ext_live_board', $forceRefresh);
    }

    public function fetchSattaKing(bool $forceRefresh = false): array
    {
        return $this->fetchEndpoint('/satta-king', 'matka_ext_satta_king', $forceRefresh);
    }

    private function fetchEndpoint(string $path, string $cacheKey, bool $forceRefresh = false): array
    {
        $apiKey = $this->getApiKey();
        if ($apiKey === '') {
            return ['ok' => false, 'data' => [], 'error' => 'API key not configured.'];
        }

        if ($forceRefresh) {
            Cache::forget($cacheKey);
        }

        // Cache for 45 minutes by default so 2 endpoints stay well within the 50 req/day free limit
        return Cache::remember($cacheKey, now()->addMinutes(45), function () use ($path, $apiKey) {
            try {
                $response = Http::withHeaders([
                    'X-API-Key' => $apiKey,
                    'Accept' => 'application/json',
                ])->timeout(10)->get(self::BASE_URL . $path);

                $json = $response->json();
                if ($response->successful() && is_array($json) && ($json['ok'] ?? false)) {
                    return [
                        'ok' => true,
                        'data' => $json['data'] ?? [],
                        'meta' => $json['meta'] ?? [],
                        'fetched_at' => now()->format('d-m-Y h:i A'),
                    ];
                }

                return [
                    'ok' => false,
                    'data' => [],
                    'error' => $json['error']['message'] ?? ('HTTP ' . $response->status()),
                ];
            } catch (\Throwable $e) {
                return [
                    'ok' => false,
                    'data' => [],
                    'error' => $e->getMessage(),
                ];
            }
        });
    }
}
