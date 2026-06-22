<?php

namespace App\Http\Controllers;

use App\Models\Proforma;
use App\Models\ProformaMaterial;
use App\Http\Requests\ProformaRequest;
use App\Traits\HandlesBatchActions;
use Illuminate\Http\Request;

class ProformaController extends Controller
{
    use HandlesBatchActions;

    protected function getModelClass(): string
    {
        return \App\Models\Proforma::class;
    }

    public function index(Request $request)
    {
        $search = $request->get('search');
        $sort = $request->get('sort');
        $direction = $request->get('direction');
        $query = Proforma::when($search, function ($q) use ($search) {
            $q->where('proforma_number', 'like', "%{$search}%")
              ->orWhere('job_number', 'like', "%{$search}%")
              ->orWhere('description', 'like', "%{$search}%");
        })->sort($sort, $direction);

        if ($request->get('export') === 'csv') {
            $rows = $query->get();
            return \App\Helpers\CsvExport::stream('proformas', ['Proforma#', 'Job#', 'Description', 'Amount', 'Date'], $rows->map(fn($r) => [$r->proforma_number, $r->job_number, $r->description, $r->amount, $r->date]));
        }

        $proformas = $query->paginate(15);

        return view('proformas.index', compact('proformas', 'search', 'sort', 'direction'));
    }

    public function create()
    {
        return view('proformas.create');
    }

    public function store(ProformaRequest $request)
    {
        $validated = $request->validated();
        Proforma::create($validated);
        return redirect()->route('proformas.index')->with('success', 'Proforma created successfully.');
    }

    public function show(Proforma $proforma)
    {
        $materials = ProformaMaterial::where('proforma_number', $proforma->proforma_number)->get();
        return view('proformas.show', compact('proforma', 'materials'));
    }

    public function edit(Proforma $proforma)
    {
        return view('proformas.edit', compact('proforma'));
    }

    public function update(ProformaRequest $request, Proforma $proforma)
    {
        $validated = $request->validated();
        $proforma->update($validated);
        return redirect()->route('proformas.index')->with('success', 'Proforma updated successfully.');
    }

    public function destroy(Proforma $proforma)
    {
        $proforma->delete();
        return redirect()->route('proformas.index')->with('success', 'Proforma deleted successfully.');
    }
}
