<?php

namespace App\Http\Controllers;

use App\Models\ContractJob;
use App\Http\Requests\ContractJobRequest;
use App\Traits\HandlesBatchActions;
use Illuminate\Http\Request;

class ContractJobController extends Controller
{
    use HandlesBatchActions;

    protected function getModelClass(): string
    {
        return \App\Models\ContractJob::class;
    }

    public function index(Request $request)
    {
        $search = $request->get('search');
        $sort = $request->get('sort');
        $direction = $request->get('direction');
        $query = ContractJob::when($search, function ($q) use ($search) {
            $q->where('contract_number', 'like', "%{$search}%")
              ->orWhere('job_description_code', 'like', "%{$search}%");
        })->sort($sort, $direction);

        if ($request->get('export') === 'csv') {
            $rows = $query->get();
            return \App\Helpers\CsvExport::stream('contract-jobs', ['Contract#', 'Job Desc Code', 'Units', 'Unit Price'], $rows->map(fn($r) => [$r->contract_number, $r->job_description_code, $r->units, $r->unit_price]));
        }

        $contractJobs = $query->paginate(15);

        return view('contract-jobs.index', compact('contractJobs', 'search', 'sort', 'direction'));
    }

    public function create()
    {
        $contractJob = new ContractJob;
        return view('contract-jobs.create', compact('contractJob'));
    }

    public function store(ContractJobRequest $request)
    {
        $validated = $request->validated();

        ContractJob::create($validated);

        return redirect()->route('contract-jobs.index')->with('success', 'Contract Job created successfully.');
    }

    public function show(ContractJob $contractJob)
    {
        return view('contract-jobs.show', compact('contractJob'));
    }

    public function edit(ContractJob $contractJob)
    {
        return view('contract-jobs.edit', compact('contractJob'));
    }

    public function update(ContractJobRequest $request, ContractJob $contractJob)
    {
        $validated = $request->validated();

        $contractJob->update($validated);

        return redirect()->route('contract-jobs.index')->with('success', 'Contract Job updated successfully.');
    }

    public function destroy(ContractJob $contractJob)
    {
        $contractJob->delete();
        return redirect()->route('contract-jobs.index')->with('success', 'Contract Job deleted successfully.');
    }
}
