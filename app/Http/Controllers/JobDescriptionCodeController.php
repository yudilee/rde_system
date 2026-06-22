<?php

namespace App\Http\Controllers;

use App\Models\JobDescriptionCode;
use App\Http\Requests\JobDescriptionCodeRequest;
use App\Traits\HandlesBatchActions;
use Illuminate\Http\Request;

class JobDescriptionCodeController extends Controller
{
    use HandlesBatchActions;

    protected function getModelClass(): string
    {
        return \App\Models\JobDescriptionCode::class;
    }

    public function index(Request $request)
    {
        $search = $request->get('search');
        $sort = $request->get('sort');
        $direction = $request->get('direction');
        $query = JobDescriptionCode::when($search, function ($q) use ($search) {
            $q->where('code', 'like', "%{$search}%")
              ->orWhere('description', 'like', "%{$search}%");
        })->sort($sort, $direction);

        if ($request->get('export') === 'csv') {
            $rows = $query->get();
            return \App\Helpers\CsvExport::stream('job_description_codes', ['Code', 'Description', 'Position', 'Length'], $rows->map(fn($r) => [$r->code, $r->description, $r->position, $r->length]));
        }

        $jobDescriptionCodes = $query->paginate(15);

        return view('job-description-codes.index', compact('jobDescriptionCodes', 'search', 'sort', 'direction'));
    }

    public function create()
    {
        return view('job-description-codes.create');
    }

    public function store(JobDescriptionCodeRequest $request)
    {
        $validated = $request->validated();
        JobDescriptionCode::create($validated);

        return redirect()->route('job-description-codes.index')->with('success', 'Job Description Code created successfully.');
    }

    public function show(JobDescriptionCode $jobDescriptionCode)
    {
        return view('job-description-codes.show', compact('jobDescriptionCode'));
    }

    public function edit(JobDescriptionCode $jobDescriptionCode)
    {
        return view('job-description-codes.edit', compact('jobDescriptionCode'));
    }

    public function update(JobDescriptionCodeRequest $request, JobDescriptionCode $jobDescriptionCode)
    {
        $validated = $request->validated();
        $jobDescriptionCode->update($validated);

        return redirect()->route('job-description-codes.index')->with('success', 'Job Description Code updated successfully.');
    }

    public function destroy(JobDescriptionCode $jobDescriptionCode)
    {
        $jobDescriptionCode->delete();
        return redirect()->route('job-description-codes.index')->with('success', 'Job Description Code deleted successfully.');
    }
}
