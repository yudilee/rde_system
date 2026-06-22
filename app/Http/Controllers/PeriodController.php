<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\CostCalculationService;
use Illuminate\Support\Facades\Auth;

class PeriodController extends Controller
{
    public function index()
    {
        // Generate list of the last 18 months
        $periods = [];
        $start = now()->subMonths(18);
        for ($i = 0; $i <= 18; $i++) {
            $p = $start->copy()->addMonths($i)->format('Ym');
            $periods[] = $p;
        }
        $periods = array_reverse($periods);

        // Get closing records from DB
        $closings = DB::table('period_closings')->whereIn('period', $periods)->get()->keyBy('period');

        $closedPeriod = DB::table('constants')
            ->where('type', 'SYS')
            ->where('code', 'CLOSED_PERIOD')
            ->value('char_value') ?? '000000';

        $periodList = collect($periods)->map(function ($p) use ($closings, $closedPeriod) {
            $closing = $closings->get($p);
            $status = $closing?->status ?? 'open';
            
            // If the period is smaller than or equal to the closed period, ensure status is marked closed
            if ($p <= $closedPeriod && $closedPeriod !== '000000' && $status !== 'closed') {
                $status = 'closed';
            }

            return (object) [
                'period' => $p,
                'status' => $status,
                'transactions_processed' => $closing?->transactions_processed ?? 0,
                'calculated_at' => $closing?->calculated_at,
                'closed_at' => $closing?->closed_at,
                'has_errors' => $closing?->calculation_errors ? !empty(json_decode($closing->calculation_errors, true)) : false,
            ];
        });

        return view('period-closing.index', compact('periodList', 'closedPeriod'));
    }

    public function run(Request $request)
    {
        $request->validate([
            'period' => 'required|string|size:6',
        ]);

        $period = $request->input('period');
        
        // Cannot recalculate a closed period
        $closedPeriod = DB::table('constants')
            ->where('type', 'SYS')
            ->where('code', 'CLOSED_PERIOD')
            ->value('char_value') ?? '000000';

        if ($period <= $closedPeriod && $closedPeriod !== '000000') {
            return redirect()->back()->with('error', 'Cannot recalculate a closed/locked period.');
        }

        try {
            if (config('queue.default') === 'sync') {
                $errors = app(CostCalculationService::class)->calculate($period);
                if (count($errors) > 0) {
                    return redirect()->route('system.period-closing')
                        ->with('warning', 'Cost calculation completed with ' . count($errors) . ' warnings/errors. Please review before closing.');
                }
                return redirect()->route('system.period-closing')
                    ->with('success', 'Cost calculation completed successfully.');
            } else {
                \App\Jobs\CalculatePeriodCostJob::dispatch($period);
                return redirect()->route('system.period-closing')
                    ->with('success', 'Cost calculation is running in the background. Please refresh in a moment.');
            }
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error running cost calculation: ' . $e->getMessage());
        }
    }

    public function close(Request $request)
    {
        $request->validate([
            'period' => 'required|string|size:6',
        ]);

        $period = $request->input('period');

        // Verify it exists and is calculated
        $closing = DB::table('period_closings')->where('period', $period)->first();
        if (!$closing || !in_array($closing->status, ['calculated', 'closed'])) {
            // We can also allow closing an open/direct period, but running cost calc first is recommended
            // Let's prompt them to run calculation first, but allow closing if status is calculated
            if (!$closing) {
                return redirect()->back()->with('error', 'Please run cost calculation before closing this period.');
            }
        }

        // Must close periods in sequential order
        $closedPeriod = DB::table('constants')
            ->where('type', 'SYS')
            ->where('code', 'CLOSED_PERIOD')
            ->value('char_value') ?? '000000';

        if ($closedPeriod !== '000000' && $period <= $closedPeriod) {
            return redirect()->back()->with('error', 'This period is already closed.');
        }

        // Close the period
        DB::transaction(function () use ($period) {
            // 1. Update constant
            DB::table('constants')
                ->where('type', 'SYS')
                ->where('code', 'CLOSED_PERIOD')
                ->update([
                    'char_value' => $period,
                    'updated_at' => now(),
                ]);

            // 2. Update period_closings table
            DB::table('period_closings')
                ->updateOrInsert(
                    ['period' => $period],
                    [
                        'status' => 'closed',
                        'closed_at' => now(),
                        'closed_by' => Auth::id(),
                        'updated_at' => now(),
                    ]
                );
        });

        return redirect()->route('system.period-closing')
            ->with('success', 'Period ' . $this->formatPeriod($period) . ' closed and locked successfully.');
    }

    public function errors($period)
    {
        $closing = DB::table('period_closings')->where('period', $period)->first();
        if (!$closing) {
            abort(404, 'Period closing record not found.');
        }

        $errors = json_decode($closing->calculation_errors, true) ?: [];
        return view('period-closing.errors', compact('period', 'errors'));
    }

    private function formatPeriod(string $period): string
    {
        if (strlen($period) !== 6 || $period === '000000') {
            return $period;
        }
        $year  = substr($period, 0, 4);
        $month = substr($period, 4, 2);
        return date('F Y', mktime(0, 0, 0, (int) $month, 1, (int) $year));
    }
}
