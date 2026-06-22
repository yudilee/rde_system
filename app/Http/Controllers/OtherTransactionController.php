<?php

namespace App\Http\Controllers;

use App\Models\OtherTransaction;
use App\Http\Requests\OtherTransactionRequest;
use App\Traits\HandlesBatchActions;
use Illuminate\Http\Request;

class OtherTransactionController extends Controller
{
    use HandlesBatchActions;

    protected function getModelClass(): string
    {
        return \App\Models\OtherTransaction::class;
    }

    public function index(Request $request)
    {
        $search = $request->get('search');
        $sort = $request->get('sort');
        $direction = $request->get('direction');
        $query = OtherTransaction::when($search, function ($q) use ($search) {
            $q->where('type', 'like', "%{$search}%")
              ->orWhere('voucher_number', 'like', "%{$search}%")
              ->orWhere('vendor_code', 'like', "%{$search}%")
              ->orWhere('notes', 'like', "%{$search}%");
        })->sort($sort, $direction);

        if ($request->get('export') === 'csv') {
            $rows = $query->get();
            return \App\Helpers\CsvExport::stream('other-transactions', ['Type', 'Voucher#', 'Date', 'Vendor', 'Amount'], $rows->map(fn($r) => [$r->type, $r->voucher_number, $r->voucher_date?->format('d/m/Y'), $r->vendor_code, $r->amount]));
        }

        $otherTransactions = $query->paginate(15);

        return view('other-transactions.index', compact('otherTransactions', 'search', 'sort', 'direction'));
    }

    public function create()
    {
        return view('other-transactions.create');
    }

    public function store(OtherTransactionRequest $request)
    {
        $validated = $request->validated();

        OtherTransaction::create($validated);

        return redirect()->route('other-transactions.index')->with('success', 'Other Transaction created successfully.');
    }

    public function show(OtherTransaction $otherTransaction)
    {
        return view('other-transactions.show', compact('otherTransaction'));
    }

    public function edit(OtherTransaction $otherTransaction)
    {
        return view('other-transactions.edit', compact('otherTransaction'));
    }

    public function update(OtherTransactionRequest $request, OtherTransaction $otherTransaction)
    {
        $validated = $request->validated();

        $otherTransaction->update($validated);

        return redirect()->route('other-transactions.index')->with('success', 'Other Transaction updated successfully.');
    }

    public function destroy(OtherTransaction $otherTransaction)
    {
        $otherTransaction->delete();
        return redirect()->route('other-transactions.index')->with('success', 'Other Transaction deleted successfully.');
    }
}
