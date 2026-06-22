<?php

namespace App\Http\Controllers;

use App\Models\StockDifference;
use App\Http\Requests\StockDifferenceRequest;
use App\Traits\HandlesBatchActions;
use Illuminate\Http\Request;

class StockDifferenceController extends Controller
{
    use HandlesBatchActions;

    protected function getModelClass(): string
    {
        return \App\Models\StockDifference::class;
    }

    public function index(Request $request)
    {
        $search = $request->get('search');
        $sort = $request->get('sort');
        $direction = $request->get('direction');
        $query = StockDifference::when($search, function ($q) use ($search) {
            $q->where('part_number', 'like', "%{$search}%");
        })->sort($sort, $direction);

        if ($request->get('export') === 'csv') {
            $rows = $query->get();
            return \App\Helpers\CsvExport::stream('stock-differences', ['Part#', 'System Qty', 'Physical Qty', 'Diff', 'Date'], $rows->map(fn($r) => [$r->part_number, $r->system_qty, $r->physical_qty, $r->system_qty - $r->physical_qty, $r->stock_date?->format('Y-m-d')]));
        }

        $stockDifferences = $query->paginate(15);

        return view('stock-differences.index', compact('stockDifferences', 'search', 'sort', 'direction'));
    }

    public function create()
    {
        return view('stock-differences.create');
    }

    public function store(StockDifferenceRequest $request)
    {
        $validated = $request->validated();

        StockDifference::create($validated);

        return redirect()->route('stock-differences.index')->with('success', 'Stock Difference created successfully.');
    }

    public function show(StockDifference $stockDifference)
    {
        return view('stock-differences.show', compact('stockDifference'));
    }

    public function edit(StockDifference $stockDifference)
    {
        return view('stock-differences.edit', compact('stockDifference'));
    }

    public function update(StockDifferenceRequest $request, StockDifference $stockDifference)
    {
        $validated = $request->validated();

        $stockDifference->update($validated);

        return redirect()->route('stock-differences.index')->with('success', 'Stock Difference updated successfully.');
    }

    public function destroy(StockDifference $stockDifference)
    {
        $stockDifference->delete();
        return redirect()->route('stock-differences.index')->with('success', 'Stock Difference deleted successfully.');
    }
}
