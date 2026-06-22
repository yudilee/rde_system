<?php

namespace App\Http\Controllers;

use App\Models\MaterialList;
use App\Http\Requests\MaterialListRequest;
use App\Traits\HandlesBatchActions;
use Illuminate\Http\Request;

class MaterialListController extends Controller
{
    use HandlesBatchActions;

    protected function getModelClass(): string
    {
        return \App\Models\MaterialList::class;
    }

    public function index(Request $request)
    {
        $search = $request->get('search');
        $sort = $request->get('sort');
        $direction = $request->get('direction');
        $query = MaterialList::when($search, function ($q) use ($search) {
            $q->where('job_number', 'like', "%{$search}%")
              ->orWhere('part_number', 'like', "%{$search}%")
              ->orWhere('voucher_number', 'like', "%{$search}%");
        })->sort($sort, $direction);

        if ($request->get('export') === 'csv') {
            $rows = $query->get();
            return \App\Helpers\CsvExport::stream('material_lists', ['Job#', 'Part#', 'Voucher#', 'Quantity', 'Unit'], $rows->map(fn($r) => [$r->job_number, $r->part_number, $r->voucher_number, $r->quantity, $r->unit]));
        }

        $materialLists = $query->paginate(15);

        return view('material-lists.index', compact('materialLists', 'search', 'sort', 'direction'));
    }

    public function create()
    {
        return view('material-lists.create');
    }

    public function store(MaterialListRequest $request)
    {
        $validated = $request->validated();
        MaterialList::create($validated);
        return redirect()->route('material-lists.index')->with('success', 'Material List created successfully.');
    }

    public function show(MaterialList $materialList)
    {
        return view('material-lists.show', compact('materialList'));
    }

    public function edit(MaterialList $materialList)
    {
        return view('material-lists.edit', compact('materialList'));
    }

    public function update(MaterialListRequest $request, MaterialList $materialList)
    {
        $validated = $request->validated();
        $materialList->update($validated);
        return redirect()->route('material-lists.index')->with('success', 'Material List updated successfully.');
    }

    public function destroy(MaterialList $materialList)
    {
        $materialList->delete();
        return redirect()->route('material-lists.index')->with('success', 'Material List deleted successfully.');
    }
}
