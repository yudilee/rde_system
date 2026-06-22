<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\CostCalculationService;

class CalculateCosts extends Command
{
    protected $signature = 'rde:calculate-costs {period? : Period in YYYYMM format}';
    protected $description = 'Calculate FIFO and average costs for a given period';

    public function handle(CostCalculationService $costService)
    {
        $period = $this->argument('period') ?? now()->format('Ym');

        $this->info("Calculating costs for period: {$period}...");

        $errors = $costService->calculate($period);

        $this->newLine();
        if (empty($errors)) {
            $this->info('Cost calculation completed successfully.');
        } else {
            $this->warn('Cost calculation completed with errors:');
            foreach ($errors as $error) {
                $this->line("  - {$error}");
            }
        }

        return 0;
    }
}
