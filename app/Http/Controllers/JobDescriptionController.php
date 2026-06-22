<?php

namespace App\Http\Controllers;

use App\Models\JobDescription;
use App\Models\JobOperation;
use App\Http\Requests\JobDescriptionRequest;
use App\Traits\HandlesBatchActions;
use Illuminate\Http\Request;

class JobDescriptionController extends Controller
{
    use HandlesBatchActions;

    protected function getModelClass(): string
    {
        return \App\Models\JobDescription::class;
    }

    public function index(Request $request)
    {
        $search = $request->get('search');
        $sort = $request->get('sort');
        $direction = $request->get('direction');
        $query = JobDescription::when($search, function ($q) use ($search) {
            $q->where('code', 'like', "%{$search}%")
              ->orWhere('description', 'like', "%{$search}%");
        })->sort($sort, $direction);

        if ($request->get('export') === 'csv') {
            $rows = $query->get();
            return \App\Helpers\CsvExport::stream('job_descriptions', ['Code', 'Description', 'Long Description', 'Unit Price'], $rows->map(fn($r) => [$r->code, $r->description, $r->long_description, $r->unit_price]));
        }

        $jobDescriptions = $query->paginate(15);

        return view('job-descriptions.index', compact('jobDescriptions', 'search', 'sort', 'direction'));
    }

    public function create()
    {
        return view('job-descriptions.create');
    }

    public function store(JobDescriptionRequest $request)
    {
        $validated = $request->validated();
        JobDescription::create($validated);

        return redirect()->route('job-descriptions.index')->with('success', 'Job Description created successfully.');
    }

    public function show(JobDescription $jobDescription)
    {
        $operations = JobOperation::where('job_description_code', $jobDescription->code)->get();

        return view('job-descriptions.show', compact('jobDescription', 'operations'));
    }

    public function edit(JobDescription $jobDescription)
    {
        return view('job-descriptions.edit', compact('jobDescription'));
    }

    public function update(JobDescriptionRequest $request, JobDescription $jobDescription)
    {
        $validated = $request->validated();
        $jobDescription->update($validated);

        return redirect()->route('job-descriptions.index')->with('success', 'Job Description updated successfully.');
    }

    public function destroy(JobDescription $jobDescription)
    {
        $jobDescription->delete();
        return redirect()->route('job-descriptions.index')->with('success', 'Job Description deleted successfully.');
    }
}
