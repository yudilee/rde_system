<?php

namespace App\Http\Controllers;

use App\Models\Contract;
use App\Models\ContractJob;
use App\Models\TimelineEntry;
use App\Http\Requests\ContractRequest;
use App\Traits\HandlesBatchActions;
use Illuminate\Http\Request;

class ContractController extends Controller
{
    use HandlesBatchActions;

    protected function getModelClass(): string
    {
        return \App\Models\Contract::class;
    }

    public function index(Request $request)
    {
        $search = $request->get('search');
        $sort = $request->get('sort');
        $direction = $request->get('direction');
        $query = Contract::when($search, function ($q) use ($search) {
            $q->where('contract_number', 'like', "%{$search}%")
              ->orWhere('contract_name', 'like', "%{$search}%")
              ->orWhere('customer_name', 'like', "%{$search}%");
        })->sort($sort, $direction);

        if ($request->get('export') === 'csv') {
            $rows = $query->get();
            return \App\Helpers\CsvExport::stream('contracts', ['Contract#', 'Name', 'Date', 'Customer', 'Amount', 'Status'], $rows->map(fn($r) => [$r->contract_number, $r->contract_name, $r->contract_date, $r->customer_name, $r->sales_amount, $r->status]));
        }

        $contracts = $query->paginate(15);

        return view('contracts.index', compact('contracts', 'search', 'sort', 'direction'));
    }

    public function create()
    {
        return view('contracts.create');
    }

    public function store(ContractRequest $request)
    {
        $validated = $request->validated();

        Contract::create($validated);

        return redirect()->route('contracts.index')->with('success', 'Contract created successfully.');
    }

    public function show(Contract $contract)
    {
        $contractJobs = ContractJob::where('contract_number', $contract->contract_number)->get();
        $entries = TimelineEntry::where('timelineable_type', Contract::class)
            ->where('timelineable_id', $contract->id)
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->get();
        return view('contracts.show', compact('contract', 'contractJobs', 'entries'));
    }

    public function edit(Contract $contract)
    {
        return view('contracts.edit', compact('contract'));
    }

    public function update(ContractRequest $request, Contract $contract)
    {
        $validated = $request->validated();

        $contract->update($validated);

        return redirect()->route('contracts.index')->with('success', 'Contract updated successfully.');
    }

    public function destroy(Contract $contract)
    {
        $contract->delete();
        return redirect()->route('contracts.index')->with('success', 'Contract deleted successfully.');
    }
}
