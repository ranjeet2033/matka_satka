<?php

namespace App\Console\Commands;

use App\Models\MatkaMarket;
use App\Services\MatkaService;
use Illuminate\Console\Command;

class UpdateYearlyMatkaChart extends Command
{
    protected $signature = 'matka:update-yearly-chart
                            {--market= : Specific market slug (e.g. golden-mumbai-morning)}
                            {--all : Update all non-starline markets}
                            {--days=365 : Number of days to generate}
                            {--keep-existing : Do not overwrite existing dates}';

    protected $description = 'Update 1-year random Jodi & Panel chart results for Golden Morning, Golden Night, or specified markets';

    public function handle(MatkaService $matkaService): int
    {
        $days = max(1, (int) $this->option('days'));
        $overwrite = !$this->option('keep-existing');
        $marketSlug = $this->option('market');

        if ($this->option('all')) {
            $markets = MatkaMarket::where('category', '!=', 'starline')->get();
        } elseif ($marketSlug) {
            $markets = MatkaMarket::where('slug', $marketSlug)->get();
        } else {
            // Default: Golden Morning & Golden Night
            $markets = MatkaMarket::where(function ($q) {
                $q->whereIn('slug', ['golden-morning', 'golden-mumbai-morning', 'golden-night', 'golden-mumbai-night'])
                    ->orWhere('name', 'like', '%GOLDEN%MORNING%')
                    ->orWhere('name', 'like', '%GOLDEN%NIGHT%');
            })->get();
        }

        if ($markets->isEmpty()) {
            $this->warn('No matching markets found.');
            return self::FAILURE;
        }

        foreach ($markets as $market) {
            $count = $matkaService->generateYearlyChart($market, $days, $overwrite);
            $this->info("Updated {$count} days of random Jodi & Panel chart for {$market->name} ({$market->slug}).");
        }

        return self::SUCCESS;
    }
}
