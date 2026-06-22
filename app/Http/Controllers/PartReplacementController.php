<?php

namespace App\Http\Controllers;

use App\Models\PartReplacement;
use App\Http\Requests\PartReplacementRequest;
use App\Traits\HandlesBatchActions;
use Illuminate\Http\Request;

class PartReplacementController extends Controller
{
    use HandlesBatchActions;

    protected function getModelClass(): string
    {
        return \App\Models\PartReplacement::class;
    }

    public function index(Request $request)
    {
        $search = $request->get('search');
        $sort = $request->get('sort');
        $direction = $request->get('direction');
        $query = PartReplacement::when($search, function ($q) use ($search) {
            $q->where('part_number', 'like', "%{$search}%")
              ->orWhere('description_override', 'like', "%{$search}%");
        })->sort($sort, $direction);

        if ($request->get('export') === 'csv') {
            $rows = $query->get();
            return \App\Helpers\CsvExport::stream('part-replacements', ['Part#', 'Description'], $rows->map(fn($r) => [$r->part_number, $r->description_override]));
        }

        $partReplacements = $query->paginate(15);

        return view('part-replacements.index', compact('partReplacements', 'search', 'sort', 'direction'));
    }

    public function create()
    {
        return view('part-replacements.create');
    }

    public function store(PartReplacementRequest $request)
    {
        $validated = $request->validated();

        PartReplacement::create($validated);

        return redirect()->route('part-replacements.index')->with('success', 'Part Replacement created successfully.');
    }

    public function show(PartReplacement $partReplacement)
    {
        return view('part-replacements.show', compact('partReplacement'));
    }

    public function edit(PartReplacement $partReplacement)
    {
        return view('part-replacements.edit', compact('partReplacement'));
    }

    public function update(PartReplacementRequest $request, PartReplacement $partReplacement)
    {
        $validated = $request->validated();

        $partReplacement->update($validated);

        return redirect()->route('part-replacements.index')->with('success', 'Part Replacement updated successfully.');
    }

    public function destroy(PartReplacement $partReplacement)
    {
        $partReplacement->delete();
        return redirect()->route('part-replacements.index')->with('success', 'Part Replacement deleted successfully.');
    }
}
