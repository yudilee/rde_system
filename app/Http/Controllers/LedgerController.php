<?php

namespace App\Http\Controllers;

use App\Models\Ledger;
use App\Http\Requests\LedgerRequest;
use App\Traits\HandlesBatchActions;
use Illuminate\Http\Request;

class LedgerController extends Controller
{
    use HandlesBatchActions;

    protected function getModelClass(): string
    {
        return \App\Models\Ledger::class;
    }

    public function index(Request $request)
    {
        $search = $request->get('search');
        $sort = $request->get('sort');
        $direction = $request->get('direction');
        $query = Ledger::when($search, function ($q) use ($search) {
            $q->where('account_code', 'like', "%{$search}%")
              ->orWhere('description', 'like', "%{$search}%")
              ->orWhere('reference', 'like', "%{$search}%");
        })->sort($sort, $direction);

        if ($request->get('export') === 'csv') {
            $rows = $query->get();
            return \App\Helpers\CsvExport::stream('ledgers', ['Account Code', 'Description', 'Reference', 'Debit', 'Credit'], $rows->map(fn($r) => [$r->account_code, $r->description, $r->reference, $r->debit, $r->credit]));
        }

        $ledgers = $query->paginate(15);

        return view('ledgers.index', compact('ledgers', 'search', 'sort', 'direction'));
    }

    public function create()
    {
        return view('ledgers.create');
    }

    public function store(LedgerRequest $request)
    {
        $validated = $request->validated();
        Ledger::create($validated);
        return redirect()->route('ledgers.index')->with('success', 'Ledger created successfully.');
    }

    public function show(Ledger $ledger)
    {
        return view('ledgers.show', compact('ledger'));
    }

    public function edit(Ledger $ledger)
    {
        return view('ledgers.edit', compact('ledger'));
    }

    public function update(LedgerRequest $request, Ledger $ledger)
    {
        $validated = $request->validated();
        $ledger->update($validated);
        return redirect()->route('ledgers.index')->with('success', 'Ledger updated successfully.');
    }

    public function destroy(Ledger $ledger)
    {
        $ledger->delete();
        return redirect()->route('ledgers.index')->with('success', 'Ledger deleted successfully.');
    }
}
