<?php

namespace App\Http\Controllers;

use App\Models\TransactionReport;
use App\Http\Requests\TransactionReportRequest;
use App\Traits\HandlesBatchActions;
use Illuminate\Http\Request;

class TransactionReportController extends Controller
{
    use HandlesBatchActions;

    protected function getModelClass(): string
    {
        return \App\Models\TransactionReport::class;
    }

    public function index(Request $request)
    {
        $search = $request->get('search');
        $sort = $request->get('sort');
        $direction = $request->get('direction');
        $query = TransactionReport::when($search, function ($q) use ($search) {
            $q->where('voucher_number', 'like', "%{$search}%")
              ->orWhere('vendor_code', 'like', "%{$search}%")
              ->orWhere('job_number', 'like', "%{$search}%");
        })->sort($sort, $direction);

        if ($request->get('export') === 'csv') {
            $rows = $query->get();
            return \App\Helpers\CsvExport::stream('transaction-reports', ['Voucher#', 'Date', 'Vendor', 'Job#', 'Sparepart', 'Tax', 'Total', 'Status'], $rows->map(fn($r) => [$r->voucher_number, $r->voucher_date?->format('d/m/Y'), $r->vendor_code, $r->job_number, $r->sparepart_amount, $r->tax_amount, $r->total_amount, $r->status]));
        }

        $transactionReports = $query->paginate(15);

        return view('transaction-reports.index', compact('transactionReports', 'search', 'sort', 'direction'));
    }

    public function create()
    {
        return view('transaction-reports.create');
    }

    public function store(TransactionReportRequest $request)
    {
        $validated = $request->validated();

        TransactionReport::create($validated);

        return redirect()->route('transaction-reports.index')->with('success', 'Transaction Report created successfully.');
    }

    public function show(TransactionReport $transactionReport)
    {
        return view('transaction-reports.show', compact('transactionReport'));
    }

    public function edit(TransactionReport $transactionReport)
    {
        return view('transaction-reports.edit', compact('transactionReport'));
    }

    public function update(TransactionReportRequest $request, TransactionReport $transactionReport)
    {
        $validated = $request->validated();

        $transactionReport->update($validated);

        return redirect()->route('transaction-reports.index')->with('success', 'Transaction Report updated successfully.');
    }

    public function destroy(TransactionReport $transactionReport)
    {
        $transactionReport->delete();
        return redirect()->route('transaction-reports.index')->with('success', 'Transaction Report deleted successfully.');
    }
}
