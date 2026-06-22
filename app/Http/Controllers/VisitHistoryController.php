<?php

namespace App\Http\Controllers;

use App\Models\VisitHistory;
use App\Http\Requests\VisitHistoryRequest;
use App\Traits\HandlesBatchActions;
use Illuminate\Http\Request;

class VisitHistoryController extends Controller
{
    use HandlesBatchActions;

    protected function getModelClass(): string
    {
        return \App\Models\VisitHistory::class;
    }

    public function index(Request $request)
    {
        $search = $request->get('search');
        $sort = $request->get('sort');
        $direction = $request->get('direction');
        $query = VisitHistory::when($search, function ($q) use ($search) {
            $q->where('customer_code', 'like', "%{$search}%")
              ->orWhere('sales_code', 'like', "%{$search}%")
              ->orWhere('notes', 'like', "%{$search}%");
        })->sort($sort, $direction);

        if ($request->get('export') === 'csv') {
            $rows = $query->get();
            return \App\Helpers\CsvExport::stream('visit_history', ['Customer Code', 'Sales Code', 'Date', 'Notes', 'Status'], $rows->map(fn($r) => [$r->customer_code, $r->sales_code, $r->visit_date, $r->notes, $r->status]));
        }

        $visitHistories = $query->paginate(15);

        return view('visit-history.index', compact('visitHistories', 'search', 'sort', 'direction'));
    }

    public function create()
    {
        return view('visit-history.create');
    }

    public function store(VisitHistoryRequest $request)
    {
        $validated = $request->validated();
        VisitHistory::create($validated);
        return redirect()->route('visit-history.index')->with('success', 'Visit History created successfully.');
    }

    public function show(VisitHistory $visitHistory)
    {
        return view('visit-history.show', compact('visitHistory'));
    }

    public function edit(VisitHistory $visitHistory)
    {
        return view('visit-history.edit', compact('visitHistory'));
    }

    public function update(VisitHistoryRequest $request, VisitHistory $visitHistory)
    {
        $validated = $request->validated();
        $visitHistory->update($validated);
        return redirect()->route('visit-history.index')->with('success', 'Visit History updated successfully.');
    }

    public function destroy(VisitHistory $visitHistory)
    {
        $visitHistory->delete();
        return redirect()->route('visit-history.index')->with('success', 'Visit History deleted successfully.');
    }
}
