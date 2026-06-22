<?php

namespace App\Http\Controllers;

use App\Models\JobOperation;
use App\Http\Requests\JobOperationRequest;
use App\Traits\HandlesBatchActions;
use Illuminate\Http\Request;

class JobOperationController extends Controller
{
    use HandlesBatchActions;

    protected function getModelClass(): string
    {
        return \App\Models\JobOperation::class;
    }

    public function index(Request $request)
    {
        $search = $request->get('search');
        $sort = $request->get('sort');
        $direction = $request->get('direction');
        $query = JobOperation::when($search, function ($q) use ($search) {
            $q->where('job_description_code', 'like', "%{$search}%")
              ->orWhere('operation_code', 'like', "%{$search}%");
        })->sort($sort, $direction);

        if ($request->get('export') === 'csv') {
            $rows = $query->get();
            return \App\Helpers\CsvExport::stream('job_operations', ['Job Desc Code', 'Operation', 'Sequence', 'Work Hours'], $rows->map(fn($r) => [$r->job_description_code, $r->operation_code, $r->sequence_number, $r->work_hours]));
        }

        $jobOperations = $query->paginate(15);

        return view('job-operations.index', compact('jobOperations', 'search', 'sort', 'direction'));
    }

    public function create()
    {
        return view('job-operations.create');
    }

    public function store(JobOperationRequest $request)
    {
        $validated = $request->validated();
        JobOperation::create($validated);

        return redirect()->route('job-operations.index')->with('success', 'Job Operation created successfully.');
    }

    public function show(JobOperation $jobOperation)
    {
        return view('job-operations.show', compact('jobOperation'));
    }

    public function edit(JobOperation $jobOperation)
    {
        return view('job-operations.edit', compact('jobOperation'));
    }

    public function update(JobOperationRequest $request, JobOperation $jobOperation)
    {
        $validated = $request->validated();
        $jobOperation->update($validated);

        return redirect()->route('job-operations.index')->with('success', 'Job Operation updated successfully.');
    }

    public function destroy(JobOperation $jobOperation)
    {
        $jobOperation->delete();
        return redirect()->route('job-operations.index')->with('success', 'Job Operation deleted successfully.');
    }
}
