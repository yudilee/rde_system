<?php

namespace App\Http\Controllers;

use App\Helpers\DbHelper;
use App\Models\Ledger;
use App\Models\Part;
use App\Models\PurchaseOrderHeader;
use App\Models\TransactionDetail;
use App\Models\JobOrder;
use App\Models\AccountsPayable;
use App\Models\AccountsReceivable;
use App\Models\Vendor;
use App\Models\Customer;
use App\Services\JobCostingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        return view('reports.index');
    }

    public function stockValuation(Request $request)
    {
        if ($request->get('export') === 'csv') {
            $allParts = Part::orderBy('account_code')->get(['account_code', 'part_number', 'description', 'stock_qty', 'avg_cost']);
            return \App\Helpers\CsvExport::stream('stock-valuation', ['Account', 'Part#', 'Description', 'Qty', 'Avg Cost', 'Total Value'], collect($allParts->map(fn($p) => [$p->account_code ?? 'UNKNOWN', $p->part_number, $p->description, $p->stock_qty, $p->avg_cost, ($p->stock_qty ?? 0) * ($p->avg_cost ?? 0)])));
        }

        $parts = Part::selectRaw("COALESCE(account_code, 'UNKNOWN') as account_code, count(*) as part_count, sum(COALESCE(stock_qty, 0) * COALESCE(avg_cost, 0)) as total_value, sum(COALESCE(stock_qty, 0)) as total_qty")
            ->groupBy('account_code')
            ->orderBy('account_code')
            ->get()
            ->map(function($g) {
                $g->details = Part::where('account_code', $g->account_code === 'UNKNOWN' ? null : $g->account_code)
                    ->orderBy('part_number')
                    ->get(['part_number', 'description', 'stock_qty', 'avg_cost', 'last_cost']);
                return $g;
            });
        $grandTotal = $parts->sum('total_value');
        $lowStock = Part::where(function($q) {
            $q->whereColumn('stock_qty', '<=', 'min_stock')->where('min_stock', '>', 0);
        })->orWhere('stock_qty', '<', 0)->where('min_stock', 0)->count();
        $zeroStock = Part::where('stock_qty', '<=', 0)->count();
        return view('reports.stock-valuation', compact('parts', 'grandTotal', 'lowStock', 'zeroStock'));
    }

    public function purchasing(Request $request)
    {
        $dateFrom = $request->get('date_from', now()->startOfMonth()->format('Y-m-d'));
        $dateTo = $request->get('date_to', now()->format('Y-m-d'));

        if ($request->get('export') === 'csv') {
            $allOrders = PurchaseOrderHeader::whereBetween('voucher_date', [$dateFrom, $dateTo])->orderBy('voucher_date')->get();
            return \App\Helpers\CsvExport::stream('purchasing', ['Voucher#', 'Date', 'Vendor', 'Total'], collect($allOrders->map(fn($o) => [$o->voucher_number, $o->voucher_date, $o->vendor_code, $o->total_amount ?? 0])));
        }

        $orders = PurchaseOrderHeader::whereBetween('voucher_date', [$dateFrom, $dateTo])
            ->orderBy('voucher_date')
            ->paginate(15);
        $totalAmount = PurchaseOrderHeader::whereBetween('voucher_date', [$dateFrom, $dateTo])->sum('total_amount');
        return view('reports.purchasing', compact('orders', 'dateFrom', 'dateTo', 'totalAmount'));
    }

    public function sales(Request $request)
    {
        $year = $request->get('year', now()->year);
        $monthExpr = DbHelper::monthExpr('voucher_date');
        $sales = TransactionDetail::where('transaction_type2', '11')
            ->whereYear('voucher_date', $year)
            ->selectRaw("{$monthExpr} as month, count(*) as trans_count, sum(quantity) as total_qty, sum(amount) as total_amount, COALESCE(sum(fifo_cost), 0) as total_fifo_cost, COALESCE(sum(avg_cost), 0) as total_avg_cost")
            ->groupByRaw($monthExpr)
            ->orderBy('month')
            ->get();

        if ($request->get('export') === 'csv') {
            return \App\Helpers\CsvExport::stream('sales', ['Month', 'Transactions', 'Qty', 'Amount', 'FIFO Cost', 'FIFO Profit'], collect($sales->map(fn($s) => [$s->month, $s->trans_count, $s->total_qty, $s->total_amount, $s->total_fifo_cost, $s->total_amount - $s->total_fifo_cost])));
        }

        $grandTotal = $sales->sum('total_amount');
        $grandFifoProfit = $sales->sum('total_amount') - $sales->sum('total_fifo_cost');
        return view('reports.sales', compact('sales', 'year', 'grandTotal', 'grandFifoProfit'));
    }

    public function jobCosting(Request $request, JobCostingService $jobCosting)
    {
        $jobNumber = $request->get('job_number');
        if ($jobNumber) {
            $result = $jobCosting->calculateJobCost($jobNumber);
            $jobs = collect([$result]);
            if ($request->get('export') === 'csv') {
                return \App\Helpers\CsvExport::stream('job-costing', ['Job#', 'Type', 'Date', 'Customer', 'Revenue', 'Material Cost', 'Profit'], collect($jobs->map(fn($j) => [$j['job_number'] ?? $j->job_number, $j['job_type'] ?? $j->job_type, $j['job_date'] ?? $j->job_date, $j['customer_name'] ?? $j->customer_name ?? '', $j['total_sales'] ?? 0, $j['material_cost'] ?? 0, ($j['total_sales'] ?? 0) - ($j['material_cost'] ?? 0)])));
            }
            return view('reports.job-costing', compact('jobs', 'jobNumber'));
        }
        $jobs = JobOrder::select('job_orders.*')
            ->selectSub(function($q) {
                $q->from('transaction_details')
                    ->selectRaw('COALESCE(SUM(fifo_cost), 0)')
                    ->whereColumn('transaction_details.job_number', 'job_orders.job_number')
                    ->whereNull('transaction_details.deleted_at');
            }, 'material_cost')
            ->orderBy('created_at', 'desc')
            ->paginate(15);
        if ($request->get('export') === 'csv') {
            return \App\Helpers\CsvExport::stream('job-costing', ['Job#', 'Type', 'Date', 'Customer', 'Revenue', 'Material Cost', 'Profit'], collect($jobs->map(fn($j) => [$j['job_number'] ?? $j->job_number, $j['job_type'] ?? $j->job_type, $j['job_date'] ?? $j->job_date, $j['customer_name'] ?? $j->customer_name ?? '', $j['total_sales'] ?? 0, $j['material_cost'] ?? 0, ($j['total_sales'] ?? 0) - ($j['material_cost'] ?? 0)])));
        }
        return view('reports.job-costing', compact('jobs'));
    }

    public function transactionRegister(Request $request)
    {
        $dateFrom = $request->get('date_from', now()->startOfMonth()->format('Y-m-d'));
        $dateTo = $request->get('date_to', now()->format('Y-m-d'));
        $type = $request->get('type');

        $query = TransactionDetail::whereBetween('voucher_date', [$dateFrom, $dateTo]);
        if ($type) $query->where('transaction_type2', $type);

        if ($request->get('export') === 'csv') {
            $allTransactions = TransactionDetail::whereBetween('voucher_date', [$dateFrom, $dateTo])->orderBy('voucher_date')->orderBy('voucher_number')->get();
            return \App\Helpers\CsvExport::stream('transaction-register', ['Date', 'Voucher#', 'Type', 'Part#', 'Qty', 'Amount', 'FIFO Cost'], collect($allTransactions->map(fn($t) => [$t->voucher_date, $t->voucher_number, $t->transaction_type2, $t->part_number, $t->quantity, $t->amount, $t->fifo_cost])));
        }

        $transactions = $query->orderBy('voucher_date')->orderBy('voucher_number')->paginate(50);
        $summary = (clone $query)
            ->selectRaw("transaction_type2, count(*) as count, sum(quantity) as total_qty, sum(amount) as total_amount, COALESCE(sum(fifo_cost), 0) as total_fifo")
            ->groupBy('transaction_type2')
            ->get();

        return view('reports.transaction-register', compact('transactions', 'dateFrom', 'dateTo', 'type', 'summary'));
    }

    public function apAging(Request $request)
    {
        $vendors = Vendor::with(['accountsPayable' => function($q) {
                $q->whereRaw('COALESCE(total_amount, 0) - COALESCE(paid_amount, 0) > 0');
            }])
            ->get()
            ->map(function($v) {
                $totalDue = $v->accountsPayable->sum(fn($ap) => $ap->total_amount - $ap->paid_amount);
                return [
                    'vendor_code' => $v->vendor_code,
                    'name' => $v->name,
                    'total_due' => $totalDue,
                    'invoice_count' => $v->accountsPayable->count(),
                ];
            })
            ->filter(fn($v) => $v['total_due'] > 0)
            ->sortByDesc('total_due');

        if ($request->get('export') === 'csv') {
            return \App\Helpers\CsvExport::stream('ap-aging', ['Vendor Code', 'Name', 'Invoices', 'Total Due'], collect($vendors->map(fn($v) => [$v['vendor_code'], $v['name'], $v['invoice_count'], $v['total_due']])));
        }

        $grandTotal = $vendors->sum('total_due');
        return view('reports.ap-aging', compact('vendors', 'grandTotal'));
    }

    public function arAging(Request $request)
    {
        $customers = Customer::with(['accountsReceivable' => function($q) {
                $q->whereRaw('COALESCE(total_amount, 0) - COALESCE(paid_amount, 0) > 0');
            }])
            ->get()
            ->map(function($c) {
                $totalDue = $c->accountsReceivable->sum(fn($ar) => $ar->total_amount - $ar->paid_amount);
                return [
                    'customer_code' => $c->customer_code,
                    'name' => $c->name1,
                    'total_due' => $totalDue,
                    'invoice_count' => $c->accountsReceivable->count(),
                ];
            })
            ->filter(fn($c) => $c['total_due'] > 0)
            ->sortByDesc('total_due');

        if ($request->get('export') === 'csv') {
            return \App\Helpers\CsvExport::stream('ar-aging', ['Customer Code', 'Name', 'Invoices', 'Total Due'], collect($customers->map(fn($c) => [$c['customer_code'], $c['name'], $c['invoice_count'], $c['total_due']])));
        }

        $grandTotal = $customers->sum('total_due');
        return view('reports.ar-aging', compact('customers', 'grandTotal'));
    }

    public function inventoryMovement(Request $request)
    {
        $dateFrom = $request->get('date_from', now()->startOfMonth()->format('Y-m-d'));
        $dateTo = $request->get('date_to', now()->format('Y-m-d'));

        $base = TransactionDetail::whereBetween('voucher_date', [$dateFrom, $dateTo])
            ->join('parts', 'transaction_details.part_number', '=', 'parts.part_number')
            ->selectRaw("transaction_details.part_number, parts.description, transaction_type1, transaction_type2, sum(quantity) as total_qty, sum(amount) as total_amount, COALESCE(sum(fifo_cost), 0) as total_fifo_cost")
            ->groupBy('transaction_details.part_number', 'parts.description', 'transaction_type1', 'transaction_type2')
            ->orderBy('transaction_details.part_number');

        if ($request->get('export') === 'csv') {
            $allMovements = $base->get();
            return \App\Helpers\CsvExport::stream('inventory-movement', ['Part#', 'Description', 'Direction', 'Type', 'Qty', 'Amount', 'FIFO Cost'], collect($allMovements->map(fn($m) => [$m->part_number, $m->description, $m->transaction_type1, $m->transaction_type2, $m->total_qty, $m->total_amount, $m->total_fifo_cost])));
        }

        $movements = $base->paginate(50);

        return view('reports.inventory-movement', compact('movements', 'dateFrom', 'dateTo'));
    }

    public function generalLedger(Request $request)
    {
        $dateFrom = $request->get('date_from', now()->startOfMonth()->format('Y-m-d'));
        $dateTo = $request->get('date_to', now()->format('Y-m-d'));

        $query = Ledger::whereBetween('reference_date', [$dateFrom, $dateTo])
            ->orderBy('account_code')
            ->orderBy('reference_date');

        if ($request->get('export') === 'csv') {
            $all = (clone $query)->get();
            $balance = 0;
            return \App\Helpers\CsvExport::stream('general-ledger', ['Date', 'Reference', 'Description', 'Debit', 'Credit', 'Balance'], collect($all->map(function ($l) use (&$balance) {
                $debit = $l->amount > 0 ? $l->amount : 0;
                $credit = $l->amount < 0 ? abs($l->amount) : 0;
                $balance += $l->amount;
                return [$l->reference_date, $l->reference, $l->description, $debit, $credit, $balance];
            })));
        }

        $entries = $query->paginate(50);
        $runningBalance = 0;
        $grouped = $entries->getCollection()->groupBy('account_code')->map(function ($group) use (&$runningBalance) {
            $runningBalance += $group->sum('amount');
            return $group;
        });

        return view('reports.general-ledger', compact('entries', 'dateFrom', 'dateTo', 'runningBalance'));
    }

    public function trialBalance(Request $request)
    {
        $dateFrom = $request->get('date_from', now()->startOfMonth()->format('Y-m-d'));
        $dateTo = $request->get('date_to', now()->format('Y-m-d'));

        $accounts = Ledger::whereBetween('reference_date', [$dateFrom, $dateTo])
            ->selectRaw("account_code,
                SUM(CASE WHEN amount > 0 THEN amount ELSE 0 END) as total_debit,
                SUM(CASE WHEN amount < 0 THEN ABS(amount) ELSE 0 END) as total_credit")
            ->groupBy('account_code')
            ->orderBy('account_code')
            ->get();

        $balance = 0;
        foreach ($accounts as $a) {
            $balance += $a->total_debit - $a->total_credit;
            $a->balance = $balance;
        }

        if ($request->get('export') === 'csv') {
            return \App\Helpers\CsvExport::stream('trial-balance', ['Account', 'Debit', 'Credit', 'Balance'], collect($accounts->map(fn($a) => [$a->account_code, $a->total_debit, $a->total_credit, $a->balance])));
        }

        $totalDebit = $accounts->sum('total_debit');
        $totalCredit = $accounts->sum('total_credit');
        $grandBalance = $accounts->last()?->balance ?? 0;

        return view('reports.trial-balance', compact('accounts', 'dateFrom', 'dateTo', 'totalDebit', 'totalCredit', 'grandBalance'));
    }

    public function incomeStatement(Request $request)
    {
        $year = $request->get('year', now()->year);
        $monthExpr = DbHelper::monthExpr('voucher_date');

        $revenue = TransactionDetail::whereIn('transaction_type2', ['11', '18'])
            ->whereYear('voucher_date', $year)
            ->selectRaw("{$monthExpr} as month,
                COALESCE(SUM(amount), 0) as total,
                COALESCE(SUM(fifo_cost), 0) as cogs")
            ->groupByRaw($monthExpr)
            ->orderBy('month')
            ->get();

        $expenses = TransactionDetail::whereNotIn('transaction_type2', ['11', '18'])
            ->whereYear('voucher_date', $year)
            ->selectRaw("{$monthExpr} as month, COALESCE(SUM(amount), 0) as total")
            ->groupByRaw($monthExpr)
            ->orderBy('month')
            ->get();

        $months = [];
        for ($m = 1; $m <= 12; $m++) {
            $key = str_pad($m, 2, '0', STR_PAD_LEFT);
            $rev = $revenue->firstWhere('month', $key);
            $exp = $expenses->firstWhere('month', $key);
            $months[] = (object)[
                'month' => $key,
                'revenue' => $rev ? $rev->total : 0,
                'cogs' => $rev ? $rev->cogs : 0,
                'expenses' => $exp ? $exp->total : 0,
            ];
        }

        $totalRevenue = collect($months)->sum('revenue');
        $totalCogs = collect($months)->sum('cogs');
        $totalExpenses = collect($months)->sum('expenses');
        $grossProfit = $totalRevenue - $totalCogs;
        $netIncome = $grossProfit - $totalExpenses;

        if ($request->get('export') === 'csv') {
            return \App\Helpers\CsvExport::stream('income-statement', ['Month', 'Revenue', 'COGS', 'Gross Profit', 'Expenses', 'Net Income'], collect($months->map(fn($m) => [
                \Carbon\Carbon::createFromFormat('m', $m->month)->format('F'),
                $m->revenue, $m->cogs, $m->revenue - $m->cogs, $m->expenses, ($m->revenue - $m->cogs) - $m->expenses,
            ])));
        }

        return view('reports.income-statement', compact('months', 'year', 'totalRevenue', 'totalCogs', 'totalExpenses', 'grossProfit', 'netIncome'));
    }

    public function balanceSheet(Request $request)
    {
        $cashAccount = \App\Models\AccountMapping::where('transaction_type', 'CASH')->value('account_code') ?: '11100';
        $arAccount = \App\Models\AccountMapping::where('transaction_type', 'AR')->value('account_code') ?: '11200';
        $inventoryAccount = \App\Models\AccountMapping::where('transaction_type', '13')->value('account_code') ?: '11300';
        $faAccount = \App\Models\AccountMapping::where('transaction_type', 'FA')->value('account_code') ?: '12100';
        $adAccount = \App\Models\AccountMapping::where('transaction_type', 'AD')->value('account_code') ?: '12199';
        $apAccount = \App\Models\AccountMapping::where('transaction_type', 'AP')->value('account_code') ?: '21100';
        $taxAccount = \App\Models\AccountMapping::where('transaction_type', 'TAX')->value('account_code') ?: '21200';
        $reAccount = \App\Models\AccountMapping::where('transaction_type', 'RE')->value('account_code') ?: '31100';

        // Retrieve Ledger balances
        $cashBalance = (float) Ledger::where('account_code', $cashAccount)->sum('amount');
        
        // If ledger is empty for AR, fall back to table
        $arBalance = (float) Ledger::where('account_code', $arAccount)->sum('amount');
        if ($arBalance == 0) {
            $arBalance = (float) AccountsReceivable::selectRaw('COALESCE(SUM(total_amount - paid_amount - paid_amount2), 0) as balance')->value('balance');
        }

        // If ledger is empty for Inventory, fall back to part valuation
        $inventoryValue = (float) Ledger::where('account_code', $inventoryAccount)->sum('amount');
        if ($inventoryValue == 0) {
            $inventoryValue = (float) Part::selectRaw('COALESCE(SUM(COALESCE(stock_qty, 0) * COALESCE(avg_cost, 0)), 0) as value')->value('value');
        }

        $fixedAssets = (float) Ledger::where('account_code', $faAccount)->sum('amount');
        $accumulatedDepreciation = (float) abs(Ledger::where('account_code', $adAccount)->sum('amount'));

        // If ledger is empty for AP, fall back to table
        $apBalance = (float) abs(Ledger::where('account_code', $apAccount)->sum('amount'));
        if ($apBalance == 0) {
            $apBalance = (float) AccountsPayable::selectRaw('COALESCE(SUM(total_amount - paid_amount), 0) as balance')->value('balance');
        }

        $taxPayable = (float) abs(Ledger::where('account_code', $taxAccount)->sum('amount'));
        if ($taxPayable == 0) {
            $taxPayable = (float) TaxOut::selectRaw('COALESCE(SUM(tax_amount), 0) as balance')->value('balance');
        }

        $retainedEarnings = (float) abs(Ledger::where('account_code', $reAccount)->sum('amount'));

        // Calculate Net Income from Profit & Loss accounts (revenue minus cogs/expenses)
        $revenueAccount = \App\Models\AccountMapping::where('transaction_type', '11')->value('account_code') ?: '41100';
        $wipAccount = \App\Models\AccountMapping::where('transaction_type', '17')->value('account_code') ?: '51200';
        $adjPlusAccount = \App\Models\AccountMapping::where('transaction_type', '20')->value('account_code') ?: '61100';
        $adjMinusAccount = \App\Models\AccountMapping::where('transaction_type', '21')->value('account_code') ?: '61200';

        $revenue = (float) abs(Ledger::whereIn('account_code', [$revenueAccount, $adjPlusAccount])->sum('amount'));
        $expense = (float) Ledger::whereIn('account_code', [$wipAccount, $adjMinusAccount])->sum('amount');
        $netIncome = $revenue - $expense;

        // If netIncome is zero and ledger is empty, compute a fallback from transactions
        if ($netIncome == 0) {
            $revenueFall = (float) TransactionDetail::whereIn('transaction_type2', ['11', '18'])->sum('amount');
            $expenseFall = (float) TransactionDetail::whereNotIn('transaction_type2', ['11', '18'])->sum('amount');
            $netIncome = $revenueFall - $expenseFall;
        }

        $currentAssets = $cashBalance + $arBalance + $inventoryValue;
        $totalFixedAssets = $fixedAssets - $accumulatedDepreciation;
        $totalAssets = $currentAssets + $totalFixedAssets;

        $currentLiabilities = $apBalance + $taxPayable;
        $totalLiabilities = $currentLiabilities;

        $equity = $retainedEarnings + $netIncome;

        // Ensure balancing (adjust equity if there is a discrepancy)
        if ($equity == 0 && $totalAssets != $totalLiabilities) {
            $equity = $totalAssets - $totalLiabilities;
        }

        if ($request->get('export') === 'csv') {
            return \App\Helpers\CsvExport::stream('balance-sheet', ['Category', 'Amount'], collect([
                ['Current Assets - Cash & Bank', $cashBalance],
                ['Current Assets - Accounts Receivable', $arBalance],
                ['Current Assets - Inventory', $inventoryValue],
                ['Total Current Assets', $currentAssets],
                ['Fixed Assets - Equipment', $fixedAssets],
                ['Fixed Assets - Accumulated Depreciation', -$accumulatedDepreciation],
                ['Total Fixed Assets', $totalFixedAssets],
                ['Total Assets', $totalAssets],
                ['Current Liabilities - Accounts Payable', $apBalance],
                ['Current Liabilities - Tax Payable', $taxPayable],
                ['Total Liabilities', $totalLiabilities],
                ['Equity - Retained Earnings', $retainedEarnings],
                ['Equity - Net Income', $netIncome],
                ['Total Equity', $equity],
            ]));
        }

        return view('reports.balance-sheet', compact(
            'cashBalance', 'arBalance', 'inventoryValue', 'currentAssets',
            'fixedAssets', 'accumulatedDepreciation', 'totalFixedAssets', 'totalAssets',
            'apBalance', 'taxPayable', 'totalLiabilities',
            'retainedEarnings', 'netIncome', 'equity'
        ));
    }

    public function cashFlow(Request $request)
    {
        $dateFrom = $request->get('date_from', now()->startOfMonth()->format('Y-m-d'));
        $dateTo = $request->get('date_to', now()->format('Y-m-d'));

        $inflows = TransactionDetail::whereIn('transaction_type2', ['11', '18'])
            ->whereBetween('voucher_date', [$dateFrom, $dateTo])
            ->selectRaw("COALESCE(SUM(amount), 0) as total")
            ->value('total');

        $outflows = TransactionDetail::whereIn('transaction_type2', ['00', '09'])
            ->whereBetween('voucher_date', [$dateFrom, $dateTo])
            ->selectRaw("COALESCE(SUM(amount), 0) as total")
            ->value('total');

        $netCashFlow = $inflows - $outflows;

        if ($request->get('export') === 'csv') {
            return \App\Helpers\CsvExport::stream('cash-flow', ['Category', 'Amount'], collect([
                ['Cash Inflows (Sales)', $inflows],
                ['Cash Outflows (Purchases)', $outflows],
                ['Net Cash Flow', $netCashFlow],
            ]));
        }

        $inflowDetails = TransactionDetail::whereIn('transaction_type2', ['11', '18'])
            ->whereBetween('voucher_date', [$dateFrom, $dateTo])
            ->selectRaw("voucher_date, voucher_number, COALESCE(SUM(amount), 0) as amount")
            ->groupBy('voucher_date', 'voucher_number')
            ->orderBy('voucher_date')
            ->paginate(25);

        $outflowDetails = TransactionDetail::whereIn('transaction_type2', ['00', '09'])
            ->whereBetween('voucher_date', [$dateFrom, $dateTo])
            ->selectRaw("voucher_date, voucher_number, COALESCE(SUM(amount), 0) as amount")
            ->groupBy('voucher_date', 'voucher_number')
            ->orderBy('voucher_date')
            ->paginate(25);

        return view('reports.cash-flow', compact('inflows', 'outflows', 'netCashFlow', 'dateFrom', 'dateTo', 'inflowDetails', 'outflowDetails'));
    }

    public function bomCostAnalysis(Request $request)
    {
        $jobs = JobOrder::orderBy('created_at', 'desc')->get();

        $analysis = $jobs->map(function ($job) {
            // Find active BOM for the job's description code
            $bom = \App\Models\BomHeader::where('job_code', $job->job_description_code)
                ->where('status', 'active')
                ->first();
            if (!$bom) {
                $bom = \App\Models\BomHeader::where('bom_code', $job->job_description_code)
                    ->where('status', 'active')
                    ->first();
            }

            // Budgeted Material Cost
            $budgetMaterial = 0.0;
            if ($bom) {
                $lines = $bom->lines()->where('component_type', 'part')->get();
                foreach ($lines as $line) {
                    $part = \App\Models\Part::where('part_number', $line->part_number)->first();
                    $cost = $part?->avg_cost ?: ($part?->last_cost ?: 0.0);
                    $budgetMaterial += (float)$line->quantity * $cost * ($job->units > 0 ? $job->units : 1);
                }
            }

            // Actual Material Cost
            $actualMaterial = (float) \App\Models\TransactionDetail::where('job_number', $job->job_number)
                ->whereNull('deleted_at')
                ->sum('fifo_cost');

            // Planned Labor Hours
            $plannedLabor = 0.0;
            $routing = \App\Models\Routing::where('job_code', $job->job_description_code)->first();
            if (!$routing) {
                $routing = \App\Models\Routing::where('routing_code', $job->job_description_code)->first();
            }
            if ($routing) {
                $plannedLabor = (float) $routing->operations()->sum('planned_hours') * ($job->units > 0 ? $job->units : 1);
            }

            // Actual Labor Hours
            $actualLabor = (float) \App\Models\TimeRecord::where('job_number', $job->job_number)
                ->whereNull('deleted_at')
                ->sum('work_hours');

            return (object) [
                'job_number' => $job->job_number,
                'customer_name' => $job->customer_name,
                'job_description_code' => $job->job_description_code,
                'units' => $job->units,
                'status' => $job->workflow_status,
                'budget_material' => $budgetMaterial,
                'actual_material' => $actualMaterial,
                'material_variance' => $actualMaterial - $budgetMaterial,
                'planned_labor' => $plannedLabor,
                'actual_labor' => $actualLabor,
                'labor_variance' => $actualLabor - $plannedLabor,
            ];
        });

        if ($request->get('export') === 'csv') {
            return \App\Helpers\CsvExport::stream('bom-cost-analysis', 
                ['Job#', 'Customer', 'Job Desc', 'Units', 'Status', 'Budget Mat', 'Actual Mat', 'Mat Var', 'Planned Lab Hrs', 'Actual Lab Hrs', 'Lab Var'], 
                collect($analysis->map(fn($a) => [
                    $a->job_number, $a->customer_name, $a->job_description_code, $a->units, $a->status,
                    $a->budget_material, $a->actual_material, $a->material_variance,
                    $a->planned_labor, $a->actual_labor, $a->labor_variance
                ]))
            );
        }

        return view('reports.bom-cost-analysis', compact('analysis'));
    }

    public function vendorPerformance(Request $request)
    {
        $vendors = Vendor::all();

        $performance = $vendors->map(function ($vendor) {
            // Find all POs for this vendor
            $pos = PurchaseOrderHeader::where('vendor_code', $vendor->vendor_code)->get();
            $poCount = $pos->count();

            // Find all Goods Receipts for this vendor
            $grs = \App\Models\GoodsReceipt::where('vendor_code', $vendor->vendor_code)->get();
            $grCount = $grs->count();

            // 1. Avg Lead Time (GR date - PO date)
            $totalLeadTimeDays = 0;
            $measuredReceipts = 0;
            $onTimeCount = 0;

            foreach ($grs as $gr) {
                $po = $pos->firstWhere('voucher_number', $gr->po_number);
                if ($po && $po->voucher_date) {
                    $diff = $gr->gr_date->diffInDays($po->voucher_date);
                    $totalLeadTimeDays += $diff;
                    $measuredReceipts++;

                    // 2. On-Time Delivery
                    if ($po->expected_delivery_date && $gr->gr_date->lte($po->expected_delivery_date)) {
                        $onTimeCount++;
                    }
                }
            }

            $avgLeadTime = $measuredReceipts > 0 ? round($totalLeadTimeDays / $measuredReceipts, 1) : null;
            $onTimeRate = $measuredReceipts > 0 ? round(($onTimeCount / $measuredReceipts) * 100, 1) : 100.0;

            // 3. Return Rate (Return-to-vendor transaction type '19')
            $returnCount = \App\Models\TransactionDetail::where('transaction_type2', '19')
                ->whereIn('part_number', \App\Models\Part::where('vendor1_code', $vendor->vendor_code)->pluck('part_number'))
                ->count();
            
            $purchaseCount = \App\Models\TransactionDetail::whereIn('transaction_type2', ['00', '09'])
                ->whereIn('part_number', \App\Models\Part::where('vendor1_code', $vendor->vendor_code)->pluck('part_number'))
                ->count();

            $returnRate = $purchaseCount > 0 ? round(($returnCount / $purchaseCount) * 100, 1) : 0.0;

            // 4. Price Variance
            $totalActual = 0.0;
            $totalBudget = 0.0;
            foreach ($pos as $po) {
                if (in_array($po->status, ['partial_received', 'received', 'invoiced'])) {
                    $totalBudget += (float) $po->total_amount;
                    $actual = (float) \App\Models\AccountsPayable::where('voucher_number', $po->voucher_number)->value('total_amount')
                        ?: (float) \App\Models\TransactionDetail::where('voucher_number', $po->voucher_number)->sum('amount');
                    if ($actual > 0) {
                        $totalActual += $actual;
                    } else {
                        $totalActual += (float) $po->total_amount;
                    }
                }
            }
            $priceVariance = $totalBudget > 0 ? round((($totalActual - $totalBudget) / $totalBudget) * 100, 1) : 0.0;

            return (object) [
                'vendor_code' => $vendor->vendor_code,
                'name' => $vendor->name,
                'po_count' => $poCount,
                'gr_count' => $grCount,
                'avg_lead_time' => $avgLeadTime,
                'on_time_rate' => $onTimeRate,
                'return_count' => $returnCount,
                'return_rate' => $returnRate,
                'price_variance' => $priceVariance,
            ];
        });

        if ($request->get('export') === 'csv') {
            return \App\Helpers\CsvExport::stream('vendor-performance', 
                ['Vendor Code', 'Name', 'PO Count', 'Receipts', 'Avg Lead Time (Days)', 'On-Time Rate (%)', 'Returns', 'Return Rate (%)', 'Price Variance (%)'], 
                collect($performance->map(fn($p) => [
                    $p->vendor_code, $p->name, $p->po_count, $p->gr_count, $p->avg_lead_time ?? 'N/A', $p->on_time_rate,
                    $p->return_count, $p->return_rate, $p->price_variance
                ]))
            );
        }

        return view('reports.vendor-performance', compact('performance'));
    }
}
