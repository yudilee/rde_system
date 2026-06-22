<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class CheckPeriodLock
{
    /**
     * Block write operations (store, update, destroy) for any record whose
     * voucher_date / date falls within a closed accounting period.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Only block write operations
        if ($request->isMethod('GET') || $request->isMethod('HEAD')) {
            return $next($request);
        }

        $closedPeriod = $this->getClosedPeriod();

        if ($closedPeriod === '000000') {
            // Nothing is locked yet
            return $next($request);
        }

        // Check the date field from request (multiple possible field names)
        $dateFields = ['voucher_date', 'payment_date', 'entry_date', 'work_date', 'stock_date', 'tax_date'];
        $requestDate = null;

        foreach ($dateFields as $field) {
            if ($request->has($field) && $request->input($field)) {
                $requestDate = $request->input($field);
                break;
            }
        }

        if ($requestDate === null) {
            // No date in request — let it through (non-dated record)
            return $next($request);
        }

        $requestPeriod = date('Ym', strtotime($requestDate));

        if ($requestPeriod <= $closedPeriod) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => "Period {$this->formatPeriod($requestPeriod)} is closed. No changes allowed.",
                    'closed_period' => $closedPeriod,
                ], 403);
            }

            return redirect()->back()->withErrors([
                'period_locked' => "Period {$this->formatPeriod($requestPeriod)} is closed (last closed: {$this->formatPeriod($closedPeriod)}). Create an adjustment in the current period instead.",
            ]);
        }

        return $next($request);
    }

    private function getClosedPeriod(): string
    {
        return DB::table('constants')
            ->where('type', 'SYS')
            ->where('code', 'CLOSED_PERIOD')
            ->value('char_value') ?? '000000';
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
