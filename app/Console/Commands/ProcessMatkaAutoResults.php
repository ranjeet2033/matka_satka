<?php

namespace App\Console\Commands;

use App\Services\MatkaService;
use Illuminate\Console\Command;

class ProcessMatkaAutoResults extends Command
{
    protected $signature = 'matka:auto-process-results';

    protected $description = 'Automatically set Loading state before result time and declare auto results for all active Matka markets';

    public function handle(MatkaService $matkaService): int
    {
        $summary = $matkaService->processScheduledAutoResults();
        $this->info("Matka auto-process complete: {$summary['loading']} marked loading, {$summary['declared']} results declared.");

        return self::SUCCESS;
    }
}
