<?php

namespace App\Http\Controllers;

use App\Models\AccountMapping;
use App\Http\Requests\AccountMappingRequest;
use App\Traits\HandlesBatchActions;
use Illuminate\Http\Request;

class AccountMappingController extends Controller
{
    use HandlesBatchActions;

    protected function getModelClass(): string
    {
        return \App\Models\AccountMapping::class;
    }

    public function index(Request $request)
    {
        $search = $request->get('search');
        $sort = $request->get('sort');
        $direction = $request->get('direction');
        $query = AccountMapping::when($search, function ($q) use ($search) {
            $q->where('transaction_type', 'like', "%{$search}%")
              ->orWhere('account_code', 'like', "%{$search}%")
              ->orWhere('description', 'like', "%{$search}%");
        })->sort($sort, $direction);

        if ($request->get('export') === 'csv') {
            $rows = $query->get();
            return \App\Helpers\CsvExport::stream('account_mappings', ['Transaction Type', 'Account Code', 'Description', 'Debit/Credit', 'Active'], $rows->map(fn($r) => [$r->transaction_type, $r->account_code, $r->description, $r->debit_credit, $r->active]));
        }

        $accountMappings = $query->paginate(15);

        return view('account-mappings.index', compact('accountMappings', 'search', 'sort', 'direction'));
    }

    public function create()
    {
        return view('account-mappings.create');
    }

    public function store(AccountMappingRequest $request)
    {
        $validated = $request->validated();
        AccountMapping::create($validated);
        return redirect()->route('account-mappings.index')->with('success', 'Account Mapping created successfully.');
    }

    public function show(AccountMapping $accountMapping)
    {
        return view('account-mappings.show', compact('accountMapping'));
    }

    public function edit(AccountMapping $accountMapping)
    {
        return view('account-mappings.edit', compact('accountMapping'));
    }

    public function update(AccountMappingRequest $request, AccountMapping $accountMapping)
    {
        $validated = $request->validated();
        $accountMapping->update($validated);
        return redirect()->route('account-mappings.index')->with('success', 'Account Mapping updated successfully.');
    }

    public function destroy(AccountMapping $accountMapping)
    {
        $accountMapping->delete();
        return redirect()->route('account-mappings.index')->with('success', 'Account Mapping deleted successfully.');
    }
}
