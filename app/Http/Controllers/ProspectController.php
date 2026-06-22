<?php

namespace App\Http\Controllers;

use App\Models\Prospect;
use App\Http\Requests\ProspectRequest;
use App\Traits\HandlesBatchActions;
use Illuminate\Http\Request;

class ProspectController extends Controller
{
    use HandlesBatchActions;

    protected function getModelClass(): string
    {
        return \App\Models\Prospect::class;
    }

    public function index(Request $request)
    {
        $search = $request->get('search');
        $sort = $request->get('sort');
        $direction = $request->get('direction');
        $query = Prospect::when($search, function ($q) use ($search) {
            $q->where('customer_code', 'like', "%{$search}%")
              ->orWhere('name1', 'like', "%{$search}%")
              ->orWhere('name2', 'like', "%{$search}%")
              ->orWhere('phone', 'like', "%{$search}%");
        })->sort($sort, $direction);

        if ($request->get('export') === 'csv') {
            $rows = $query->get();
            return \App\Helpers\CsvExport::stream('prospects', ['Customer Code', 'Name 1', 'Name 2', 'Phone', 'Email'], $rows->map(fn($r) => [$r->customer_code, $r->name1, $r->name2, $r->phone, $r->email]));
        }

        $prospects = $query->paginate(15);

        return view('prospects.index', compact('prospects', 'search', 'sort', 'direction'));
    }

    public function create()
    {
        return view('prospects.create');
    }

    public function store(ProspectRequest $request)
    {
        $validated = $request->validated();
        Prospect::create($validated);
        return redirect()->route('prospects.index')->with('success', 'Prospect created successfully.');
    }

    public function show(Prospect $prospect)
    {
        return view('prospects.show', compact('prospect', 'notes'));
    }

    public function edit(Prospect $prospect)
    {
        return view('prospects.edit', compact('prospect'));
    }

    public function update(ProspectRequest $request, Prospect $prospect)
    {
        $validated = $request->validated();
        $prospect->update($validated);
        return redirect()->route('prospects.index')->with('success', 'Prospect updated successfully.');
    }

    public function destroy(Prospect $prospect)
    {
        $prospect->delete();
        return redirect()->route('prospects.index')->with('success', 'Prospect deleted successfully.');
    }
}
