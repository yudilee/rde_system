<?php

namespace App\Http\Controllers;

use App\Models\ProformaMaterial;
use App\Http\Requests\ProformaMaterialRequest;
use Illuminate\Http\Request;

class ProformaMaterialController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $sort = $request->get('sort');
        $direction = $request->get('direction');
        $query = ProformaMaterial::when($search, function ($q) use ($search) {
            $q->where('proforma_number', 'like', "%{$search}%")
              ->orWhere('part_number', 'like', "%{$search}%")
              ->orWhere('description', 'like', "%{$search}%");
        })->sort($sort, $direction);

        if ($request->get('export') === 'csv') {
            $rows = $query->get();
            return \App\Helpers\CsvExport::stream('proforma_materials', ['Proforma#', 'Part#', 'Description', 'Quantity', 'Unit'], $rows->map(fn($r) => [$r->proforma_number, $r->part_number, $r->description, $r->quantity, $r->unit]));
        }

        $proformaMaterials = $query->paginate(15);

        return view('proforma-materials.index', compact('proformaMaterials', 'search', 'sort', 'direction'));
    }

    public function create()
    {
        return view('proforma-materials.create');
    }

    public function store(ProformaMaterialRequest $request)
    {
        $validated = $request->validated();
        ProformaMaterial::create($validated);
        return redirect()->route('proforma-materials.index')->with('success', 'Proforma Material created successfully.');
    }

    public function show(ProformaMaterial $proformaMaterial)
    {
        return view('proforma-materials.show', compact('proformaMaterial'));
    }

    public function edit(ProformaMaterial $proformaMaterial)
    {
        return view('proforma-materials.edit', compact('proformaMaterial'));
    }

    public function update(ProformaMaterialRequest $request, ProformaMaterial $proformaMaterial)
    {
        $validated = $request->validated();
        $proformaMaterial->update($validated);
        return redirect()->route('proforma-materials.index')->with('success', 'Proforma Material updated successfully.');
    }

    public function destroy(ProformaMaterial $proformaMaterial)
    {
        $proformaMaterial->delete();
        return redirect()->route('proforma-materials.index')->with('success', 'Proforma Material deleted successfully.');
    }
}
