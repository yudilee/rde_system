<?php

namespace App\Http\Controllers;

use App\Models\MaterialGroup;
use App\Http\Requests\MaterialGroupRequest;
use App\Traits\HandlesBatchActions;
use Illuminate\Http\Request;

class MaterialGroupController extends Controller
{
    use HandlesBatchActions;

    protected function getModelClass(): string
    {
        return \App\Models\MaterialGroup::class;
    }

    public function index(Request $request)
    {
        $search = $request->get('search');
        $sort = $request->get('sort');
        $direction = $request->get('direction');
        $query = MaterialGroup::when($search, function ($q) use ($search) {
            $q->where('part_number', 'like', "%{$search}%")
              ->orWhere('group_name', 'like', "%{$search}%");
        })->sort($sort, $direction);

        if ($request->get('export') === 'csv') {
            $rows = $query->get();
            return \App\Helpers\CsvExport::stream('material_groups', ['Part#', 'Group', 'Quantity', 'Notes', 'Date'], $rows->map(fn($r) => [$r->part_number, $r->group_name, $r->quantity, $r->notes, $r->date]));
        }

        $materialGroups = $query->paginate(15);

        return view('material-groups.index', compact('materialGroups', 'search', 'sort', 'direction'));
    }

    public function create()
    {
        return view('material-groups.create');
    }

    public function store(MaterialGroupRequest $request)
    {
        $validated = $request->validated();
        MaterialGroup::create($validated);
        return redirect()->route('material-groups.index')->with('success', 'Material Group created successfully.');
    }

    public function show(MaterialGroup $materialGroup)
    {
        return view('material-groups.show', compact('materialGroup', 'notes'));
    }

    public function edit(MaterialGroup $materialGroup)
    {
        return view('material-groups.edit', compact('materialGroup'));
    }

    public function update(MaterialGroupRequest $request, MaterialGroup $materialGroup)
    {
        $validated = $request->validated();
        $materialGroup->update($validated);
        return redirect()->route('material-groups.index')->with('success', 'Material Group updated successfully.');
    }

    public function destroy(MaterialGroup $materialGroup)
    {
        $materialGroup->delete();
        return redirect()->route('material-groups.index')->with('success', 'Material Group deleted successfully.');
    }
}
