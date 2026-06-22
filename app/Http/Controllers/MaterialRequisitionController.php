<?php

namespace App\Http\Controllers;

use App\Models\MaterialRequisition;
use App\Http\Requests\MaterialRequisitionRequest;
use App\Traits\HandlesBatchActions;
use Illuminate\Http\Request;

class MaterialRequisitionController extends Controller
{
    use HandlesBatchActions;

    protected function getModelClass(): string
    {
        return \App\Models\MaterialRequisition::class;
    }

    public function index(Request $request)
    {
        $search = $request->get('search');
        $sort = $request->get('sort');
        $direction = $request->get('direction');
        $query = MaterialRequisition::when($search, function ($q) use ($search) {
            $q->where('requisition_number', 'like', "%{$search}%")
              ->orWhere('part_number', 'like', "%{$search}%")
              ->orWhere('job_number', 'like', "%{$search}%");
        })->sort($sort, $direction);

        if ($request->get('export') === 'csv') {
            $rows = $query->get();
            return \App\Helpers\CsvExport::stream('material_requisitions', ['Requisition#', 'Part#', 'Job#', 'Quantity', 'Unit'], $rows->map(fn($r) => [$r->requisition_number, $r->part_number, $r->job_number, $r->quantity, $r->unit]));
        }

        $materialRequisitions = $query->paginate(15);

        return view('material-requisitions.index', compact('materialRequisitions', 'search', 'sort', 'direction'));
    }

    public function create()
    {
        return view('material-requisitions.create');
    }

    public function store(MaterialRequisitionRequest $request)
    {
        $validated = $request->validated();
        MaterialRequisition::create($validated);
        return redirect()->route('material-requisitions.index')->with('success', 'Material Requisition created successfully.');
    }

    public function show(MaterialRequisition $materialRequisition)
    {
        return view('material-requisitions.show', compact('materialRequisition'));
    }

    public function edit(MaterialRequisition $materialRequisition)
    {
        return view('material-requisitions.edit', compact('materialRequisition'));
    }

    public function update(MaterialRequisitionRequest $request, MaterialRequisition $materialRequisition)
    {
        $validated = $request->validated();
        $materialRequisition->update($validated);
        return redirect()->route('material-requisitions.index')->with('success', 'Material Requisition updated successfully.');
    }

    public function destroy(MaterialRequisition $materialRequisition)
    {
        $materialRequisition->delete();
        return redirect()->route('material-requisitions.index')->with('success', 'Material Requisition deleted successfully.');
    }
}
