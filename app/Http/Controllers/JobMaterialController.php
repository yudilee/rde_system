<?php

namespace App\Http\Controllers;

use App\Models\JobMaterial;
use App\Http\Requests\JobMaterialRequest;
use App\Traits\HandlesBatchActions;
use Illuminate\Http\Request;

class JobMaterialController extends Controller
{
    use HandlesBatchActions;

    protected function getModelClass(): string
    {
        return \App\Models\JobMaterial::class;
    }

    public function index(Request $request)
    {
        $search = $request->get('search');
        $sort = $request->get('sort');
        $direction = $request->get('direction');
        $query = JobMaterial::when($search, function ($q) use ($search) {
            $q->where('job_description_code', 'like', "%{$search}%")
              ->orWhere('part_number', 'like', "%{$search}%")
              ->orWhere('description', 'like', "%{$search}%");
        })->sort($sort, $direction);

        if ($request->get('export') === 'csv') {
            $rows = $query->get();
            return \App\Helpers\CsvExport::stream('job-materials', ['Job Desc Code', 'Part#', 'Description', 'Qty', 'Group'], $rows->map(fn($r) => [$r->job_description_code, $r->part_number, $r->description, $r->quantity, $r->group_code]));
        }

        $jobMaterials = $query->paginate(15);

        return view('job-materials.index', compact('jobMaterials', 'search', 'sort', 'direction'));
    }

    public function create()
    {
        return view('job-materials.create');
    }

    public function store(JobMaterialRequest $request)
    {
        $validated = $request->validated();

        JobMaterial::create($validated);

        return redirect()->route('job-materials.index')->with('success', 'Job Material created successfully.');
    }

    public function show(JobMaterial $jobMaterial)
    {
        return view('job-materials.show', compact('jobMaterial'));
    }

    public function edit(JobMaterial $jobMaterial)
    {
        return view('job-materials.edit', compact('jobMaterial'));
    }

    public function update(JobMaterialRequest $request, JobMaterial $jobMaterial)
    {
        $validated = $request->validated();

        $jobMaterial->update($validated);

        return redirect()->route('job-materials.index')->with('success', 'Job Material updated successfully.');
    }

    public function destroy(JobMaterial $jobMaterial)
    {
        $jobMaterial->delete();
        return redirect()->route('job-materials.index')->with('success', 'Job Material deleted successfully.');
    }
}
