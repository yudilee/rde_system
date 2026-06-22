<?php

namespace App\Http\Controllers;

use App\Helpers\DbHelper;
use App\Models\Part;
use App\Models\Customer;
use App\Models\Vendor;
use App\Models\JobOrder;
use App\Models\AccountsReceivable;
use App\Models\AccountsPayable;
use App\Models\TransactionDetail;
use App\Models\PurchaseOrderHeader;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalParts = Part::count();
        $totalCustomers = Customer::count();
        $totalVendors = Vendor::count();
        $totalJobs = JobOrder::count();
        $lowStockCount = Part::where(function($q) {
            $q->whereColumn('stock_qty', '<=', 'min_stock')->where('min_stock', '>', 0);
        })->orWhere('stock_qty', '<', 0)->count();
        $openPoCount = PurchaseOrderHeader::where('status', 'O')->count();

        $totalArBalance = AccountsReceivable::selectRaw('COALESCE(SUM(total_amount - paid_amount - paid_amount2), 0) as balance')->value('balance');
        $totalApBalance = AccountsPayable::selectRaw('COALESCE(SUM(total_amount - paid_amount), 0) as balance')->value('balance');

        $inventoryValue = Part::selectRaw('COALESCE(SUM(COALESCE(stock_qty, 0) * COALESCE(avg_cost, 0)), 0) as value')->value('value');

        $monthStart = now()->startOfMonth()->format('Y-m-d');
        $monthSales = TransactionDetail::whereIn('transaction_type2', ['11', '18'])
            ->where('voucher_date', '>=', $monthStart)
            ->selectRaw('COALESCE(SUM(amount), 0) as total, COALESCE(SUM(fifo_cost), 0) as cost')
            ->first();

        $monthPurchases = TransactionDetail::whereIn('transaction_type2', ['00', '09'])
            ->where('voucher_date', '>=', $monthStart)
            ->selectRaw('COALESCE(SUM(amount), 0) as total')
            ->value('total');

        $grossProfit = $monthSales->total - $monthSales->cost;
        $profitMargin = $monthSales->total > 0 ? round(($grossProfit / $monthSales->total) * 100, 1) : 0;

        $topParts = TransactionDetail::whereIn('transaction_type2', ['11', '18'])
            ->where('voucher_date', '>=', $monthStart)
            ->selectRaw('part_number, SUM(quantity) as total_qty')
            ->groupBy('part_number')
            ->orderByDesc('total_qty')
            ->take(5)
            ->get();

        $recentTransactions = TransactionDetail::orderBy('created_at', 'desc')->take(10)->get();

        $year = now()->year;
        $monthExpr = DbHelper::monthExpr('voucher_date');
        $monthlySales = TransactionDetail::whereIn('transaction_type2', ['11', '18'])
            ->whereYear('voucher_date', $year)
            ->selectRaw("{$monthExpr} as m, COALESCE(SUM(amount), 0) as total, COALESCE(SUM(COALESCE(fifo_cost,0)), 0) as cost")
            ->groupBy('m')
            ->orderBy('m')
            ->pluck('total', 'm');
        $monthlyPurchases = TransactionDetail::whereIn('transaction_type2', ['00', '09'])
            ->whereYear('voucher_date', $year)
            ->selectRaw("{$monthExpr} as m, COALESCE(SUM(amount), 0) as total")
            ->groupBy('m')
            ->orderBy('m')
            ->pluck('total', 'm');

        $chartMonths = [];
        $chartSales = [];
        $chartCosts = [];
        $chartPurchases = [];
        for ($m = 1; $m <= 12; $m++) {
            $key = str_pad($m, 2, '0', STR_PAD_LEFT);
            $chartMonths[] = date('M', mktime(0, 0, 0, $m, 1));
            $chartSales[] = (float) ($monthlySales[$key] ?? 0);
            $chartCosts[] = (float) ($monthlyPurchases[$key] ?? 0);
            $chartPurchases[] = (float) ($monthlyPurchases[$key] ?? 0);
        }

        $lowStockItems = Part::where(function($q) {
                $q->whereColumn('stock_qty', '<=', 'min_stock')->where('min_stock', '>', 0);
            })->orWhere('stock_qty', '<', 0)
            ->orderBy('stock_qty')
            ->take(10)
            ->get();

        return view('dashboard', compact(
            'totalParts', 'totalCustomers', 'totalVendors', 'totalJobs',
            'lowStockCount', 'openPoCount',
            'totalArBalance', 'totalApBalance',
            'inventoryValue', 'monthSales', 'monthPurchases',
            'grossProfit', 'profitMargin', 'topParts',
            'recentTransactions', 'chartMonths', 'chartSales', 'chartCosts', 'chartPurchases',
            'lowStockItems'
        ));
    }
}
