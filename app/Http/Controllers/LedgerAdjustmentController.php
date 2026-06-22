<?php

namespace App\Http\Controllers;

use App\Models\LedgerAdjustment;
use App\Http\Requests\LedgerAdjustmentRequest;
use App\Traits\HandlesBatchActions;
use Illuminate\Http\Request;

class LedgerAdjustmentController extends Controller
{
    use HandlesBatchActions;

    protected function getModelClass(): string
    {
        return \App\Models\LedgerAdjustment::class;
    }

    public function index(Request $request)
    {
        $search = $request->get('search');
        $sort = $request->get('sort');
        $direction = $request->get('direction');
        $query = LedgerAdjustment::when($search, function ($q) use ($search) {
            $q->where('account_code', 'like', "%{$search}%")
              ->orWhere('description', 'like', "%{$search}%");
        })->sort($sort, $direction);

        if ($request->get('export') === 'csv') {
            $rows = $query->get();
            return \App\Helpers\CsvExport::stream('ledger_adjustments', ['Account Code', 'Description', 'Debit', 'Credit', 'Date'], $rows->map(fn($r) => [$r->account_code, $r->description, $r->debit, $r->credit, $r->date]));
        }

        $ledgerAdjustments = $query->paginate(15);

        return view('ledger-adjustments.index', compact('ledgerAdjustments', 'search', 'sort', 'direction'));
    }

    public function create()
    {
        return view('ledger-adjustments.create');
    }

    public function store(LedgerAdjustmentRequest $request)
    {
        $validated = $request->validated();
        LedgerAdjustment::create($validated);
        return redirect()->route('ledger-adjustments.index')->with('success', 'Ledger Adjustment created successfully.');
    }

    public function show(LedgerAdjustment $ledgerAdjustment)
    {
        return view('ledger-adjustments.show', compact('ledgerAdjustment'));
    }

    public function edit(LedgerAdjustment $ledgerAdjustment)
    {
        return view('ledger-adjustments.edit', compact('ledgerAdjustment'));
    }

    public function update(LedgerAdjustmentRequest $request, LedgerAdjustment $ledgerAdjustment)
    {
        $validated = $request->validated();
        $ledgerAdjustment->update($validated);
        return redirect()->route('ledger-adjustments.index')->with('success', 'Ledger Adjustment updated successfully.');
    }

    public function destroy(LedgerAdjustment $ledgerAdjustment)
    {
        $ledgerAdjustment->delete();
        return redirect()->route('ledger-adjustments.index')->with('success', 'Ledger Adjustment deleted successfully.');
    }
}
