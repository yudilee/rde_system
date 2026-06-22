<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Services\CostCalculationService;

class CalculatePeriodCostJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $period;

    public function __construct(string $period)
    {
        $this->period = $period;
    }

    public function handle(CostCalculationService $costService): void
    {
        $costService->calculate($this->period);
    }
}
