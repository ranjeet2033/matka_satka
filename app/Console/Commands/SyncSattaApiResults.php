<?php

namespace App\Console\Commands;

use App\Services\SattaApiService;
use Illuminate\Console\Command;

class SyncSattaApiResults extends Command
{
    protected $signature = 'matka:sync-satta-api';

    protected $description = 'Sync live Matka results from sattaapi.com into markets, charts, and settle bets';

    public function handle(SattaApiService $sattaApiService): int
    {
        $res = $sattaApiService->syncMarketsToDatabase(true);
        if (!$res['ok']) {
            $this->error('SattaAPI sync failed: ' . ($res['error'] ?? 'Unknown error'));
            return self::FAILURE;
        }

        $this->info("SattaAPI synced {$res['synced']} matching DB markets (total API markets: {$res['total_api']}).");
        return self::SUCCESS;
    }
}
