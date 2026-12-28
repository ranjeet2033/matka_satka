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

        $cached = Cache::get($cacheKey);
        if (is_array($cached) && ($cached['ok'] ?? false)) {
            return $cached;
        }

        // Prevent hammering the API on repeated errors (2-minute cooldown)
        $errLockKey = $cacheKey . '_err_lock';
        $backupKey = $cacheKey . '_backup';
        if (!$forceRefresh && Cache::has($errLockKey)) {
            return Cache::get($backupKey) ?? ['ok' => false, 'data' => [], 'error' => 'Rate limit cooldown active.'];
        }

        try {
            $response = Http::withHeaders([
                'X-API-Key' => $apiKey,
                'Accept' => 'application/json',
            ])->timeout(10)->get(self::BASE_URL . $path);

            $json = $response->json();
            if ($response->successful() && is_array($json) && ($json['ok'] ?? false)) {
                $payload = [
                    'ok' => true,
                    'data' => $json['data'] ?? [],
                    'meta' => $json['meta'] ?? [],
                    'fetched_at' => now()->format('d-m-Y h:i A'),
                ];

                // Cache for 15 minutes during active hours, 60 minutes overnight (1 AM - 8 AM IST)
                $hour = (int) now()->format('G');
                $ttlMinutes = ($hour >= 1 && $hour < 8) ? 60 : 15;
                Cache::put($cacheKey, $payload, now()->addMinutes($ttlMinutes));
                Cache::put($backupKey, $payload, now()->addHours(12));

                return $payload;
            }

            Cache::put($errLockKey, true, now()->addMinutes(2));

            $backup = Cache::get($backupKey);
            if (is_array($backup) && ($backup['ok'] ?? false)) {
                return $backup;
            }

            return [
                'ok' => false,
                'data' => [],
                'error' => $json['error']['message'] ?? ('HTTP ' . $response->status()),
            ];
        } catch (\Throwable $e) {
            Cache::put($errLockKey, true, now()->addMinutes(2));

            $backup = Cache::get($backupKey);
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
}
