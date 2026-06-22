<?php

namespace App\Services;

use App\Models\JobOrder;
use App\Models\JobDetail;
use App\Models\TransactionDetail;
use Illuminate\Support\Facades\DB;

class JobCostingService
{
    public function calculateJobCost(string $jobNumber): array
    {
        $job = JobOrder::where('job_number', $jobNumber)->first();
        if (!$job) return ['error' => 'Job not found'];

        $directMaterials = TransactionDetail::where('job_number', $jobNumber)
            ->whereIn('transaction_type2', ['10', '11'])
            ->whereNull('deleted_at')
            ->selectRaw('SUM(fifo_cost) as fifo_cost, SUM(avg_cost) as avg_cost, SUM(amount) as sales_value')
            ->first();

        $directLabor = DB::table('time_records')
            ->where('job_number', $jobNumber)
            ->sum('work_hours');

        $totalFifoCost = $directMaterials->fifo_cost ?? 0;
        $totalAvgCost = $directMaterials->avg_cost ?? 0;
        $totalSales = $directMaterials->sales_value ?? 0;

        $profitFifo = $totalSales - $totalFifoCost;
        $profitAvg = $totalSales - $totalAvgCost;
        $marginFifo = $totalSales > 0 ? round(($profitFifo / $totalSales) * 100, 2) : 0;
        $marginAvg = $totalSales > 0 ? round(($profitAvg / $totalSales) * 100, 2) : 0;

        return [
            'job_number' => $jobNumber,
            'job_description' => $job->description,
            'direct_materials_fifo' => $totalFifoCost,
            'direct_materials_avg' => $totalAvgCost,
            'direct_labor_hours' => $directLabor,
            'sales_value' => $totalSales,
            'profit_fifo' => $profitFifo,
            'profit_avg' => $profitAvg,
            'margin_fifo' => $marginFifo,
            'margin_avg' => $marginAvg,
        ];
    }

    public function calculateAllActiveJobs(): array
    {
        $jobs = JobOrder::whereIn('status', ['W', 'R', 'S'])->get();
        $results = [];
        foreach ($jobs as $job) {
            $results[] = $this->calculateJobCost($job->job_number);
        }
        return $results;
    }
}
