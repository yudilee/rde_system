<?php

namespace App\Http\Controllers;

use App\Models\JobDetail;
use App\Http\Requests\JobDetailRequest;
use App\Traits\HandlesBatchActions;
use Illuminate\Http\Request;

class JobDetailController extends Controller
{
    use HandlesBatchActions;

    protected function getModelClass(): string
    {
        return \App\Models\JobDetail::class;
    }

    public function index(Request $request)
    {
        $search = $request->get('search');
        $sort = $request->get('sort');
        $direction = $request->get('direction');
        $query = JobDetail::when($search, function ($q) use ($search) {
            $q->where('job_number', 'like', "%{$search}%")
              ->orWhere('chassis', 'like', "%{$search}%")
              ->orWhere('engineer', 'like', "%{$search}%")
              ->orWhere('police_number', 'like', "%{$search}%");
        })->sort($sort, $direction);

        if ($request->get('export') === 'csv') {
            $rows = $query->get();
            return \App\Helpers\CsvExport::stream('job-details', ['Job#', 'Type', 'Unit', 'Chassis', 'Engineer', 'Police#', 'Total Cost', 'Status'], $rows->map(fn($r) => [$r->job_number, $r->job_type, $r->job_unit, $r->chassis, $r->engineer, $r->police_number, $r->total_cost, $r->status]));
        }

        $jobDetails = $query->paginate(15);

        return view('job-details.index', compact('jobDetails', 'search', 'sort', 'direction'));
    }

    public function create()
    {
        $jobDetail = new JobDetail;
        return view('job-details.create', compact('jobDetail'));
    }

    public function store(JobDetailRequest $request)
    {
        $validated = $request->validated();

        JobDetail::create($validated);

        return redirect()->route('job-details.index')->with('success', 'Job Detail created successfully.');
    }

    public function show(JobDetail $jobDetail)
    {
        return view('job-details.show', compact('jobDetail'));
    }

    public function edit(JobDetail $jobDetail)
    {
        return view('job-details.edit', compact('jobDetail'));
    }

    public function update(JobDetailRequest $request, JobDetail $jobDetail)
    {
        $validated = $request->validated();

        $jobDetail->update($validated);

        return redirect()->route('job-details.index')->with('success', 'Job Detail updated successfully.');
    }

    public function destroy(JobDetail $jobDetail)
    {
        $jobDetail->delete();
        return redirect()->route('job-details.index')->with('success', 'Job Detail deleted successfully.');
    }
}
