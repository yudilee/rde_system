<?php

namespace App\Http\Controllers;

use App\Models\JobProfile;
use App\Http\Requests\JobProfileRequest;
use App\Traits\HandlesBatchActions;
use Illuminate\Http\Request;

class JobProfileController extends Controller
{
    use HandlesBatchActions;

    protected function getModelClass(): string
    {
        return \App\Models\JobProfile::class;
    }

    public function index(Request $request)
    {
        $search = $request->get('search');
        $sort = $request->get('sort');
        $direction = $request->get('direction');
        $query = JobProfile::when($search, function ($q) use ($search) {
            $q->where('profile_code', 'like', "%{$search}%")
              ->orWhere('job_description_code', 'like', "%{$search}%")
              ->orWhere('job_number', 'like', "%{$search}%");
        })->sort($sort, $direction);

        if ($request->get('export') === 'csv') {
            $rows = $query->get();
            return \App\Helpers\CsvExport::stream('job-profiles', ['Profile#', 'Job Desc', 'Unit Price', 'Units', 'Sparepart', 'Labor', 'Overhead', 'Profit', 'Total'], $rows->map(fn($r) => [$r->profile_code, $r->job_description_code, $r->unit_price, $r->units, $r->sparepart_cost, $r->labor_cost, $r->overhead_cost, $r->profit, $r->total_cost]));
        }

        $jobProfiles = $query->paginate(15);

        return view('job-profiles.index', compact('jobProfiles', 'search', 'sort', 'direction'));
    }

    public function create()
    {
        return view('job-profiles.create');
    }

    public function store(JobProfileRequest $request)
    {
        $validated = $request->validated();

        JobProfile::create($validated);

        return redirect()->route('job-profiles.index')->with('success', 'Job Profile created successfully.');
    }

    public function show(JobProfile $jobProfile)
    {
        return view('job-profiles.show', compact('jobProfile'));
    }

    public function edit(JobProfile $jobProfile)
    {
        return view('job-profiles.edit', compact('jobProfile'));
    }

    public function update(JobProfileRequest $request, JobProfile $jobProfile)
    {
        $validated = $request->validated();

        $jobProfile->update($validated);

        return redirect()->route('job-profiles.index')->with('success', 'Job Profile updated successfully.');
    }

    public function destroy(JobProfile $jobProfile)
    {
        $jobProfile->delete();
        return redirect()->route('job-profiles.index')->with('success', 'Job Profile deleted successfully.');
    }
}
