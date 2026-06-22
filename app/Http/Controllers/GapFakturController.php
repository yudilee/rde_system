<?php

namespace App\Http\Controllers;

use App\Models\GapFaktur;
use App\Http\Requests\GapFakturRequest;
use App\Traits\HandlesBatchActions;
use Illuminate\Http\Request;

class GapFakturController extends Controller
{
    use HandlesBatchActions;

    protected function getModelClass(): string
    {
        return \App\Models\GapFaktur::class;
    }

    public function index(Request $request)
    {
        $search = $request->get('search');
        $sort = $request->get('sort');
        $direction = $request->get('direction');
        $query = GapFaktur::when($search, function ($q) use ($search) {
            $q->where('faktur_code', 'like', "%{$search}%")
              ->orWhere('customer_code', 'like', "%{$search}%")
              ->orWhere('bank_note', 'like', "%{$search}%");
        })->sort($sort, $direction);

        if ($request->get('export') === 'csv') {
            $rows = $query->get();
            return \App\Helpers\CsvExport::stream('gap-faktur', ['Faktur#', 'Customer', 'Entry Date', 'Amount'], $rows->map(fn($r) => [$r->faktur_code, $r->customer_code, $r->entry_date?->format('Y-m-d'), $r->amount]));
        }

        $gapFakturs = $query->paginate(15);

        return view('gap-faktur.index', compact('gapFakturs', 'search', 'sort', 'direction'));
    }

    public function create()
    {
        return view('gap-faktur.create');
    }

    public function store(GapFakturRequest $request)
    {
        $validated = $request->validated();

        GapFaktur::create($validated);

        return redirect()->route('gap-faktur.index')->with('success', 'Gap Faktur created successfully.');
    }

    public function show(GapFaktur $gapFaktur)
    {
        return view('gap-faktur.show', compact('gapFaktur'));
    }

    public function edit(GapFaktur $gapFaktur)
    {
        return view('gap-faktur.edit', compact('gapFaktur'));
    }

    public function update(GapFakturRequest $request, GapFaktur $gapFaktur)
    {
        $validated = $request->validated();

        $gapFaktur->update($validated);

        return redirect()->route('gap-faktur.index')->with('success', 'Gap Faktur updated successfully.');
    }

    public function destroy(GapFaktur $gapFaktur)
    {
        $gapFaktur->delete();
        return redirect()->route('gap-faktur.index')->with('success', 'Gap Faktur deleted successfully.');
    }
}
