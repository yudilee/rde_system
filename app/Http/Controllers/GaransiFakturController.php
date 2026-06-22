<?php

namespace App\Http\Controllers;

use App\Models\GaransiFaktur;
use App\Http\Requests\GaransiFakturRequest;
use App\Traits\HandlesBatchActions;
use Illuminate\Http\Request;

class GaransiFakturController extends Controller
{
    use HandlesBatchActions;

    protected function getModelClass(): string
    {
        return \App\Models\GaransiFaktur::class;
    }

    public function index(Request $request)
    {
        $search = $request->get('search');
        $sort = $request->get('sort');
        $direction = $request->get('direction');
        $query = GaransiFaktur::when($search, function ($q) use ($search) {
            $q->where('faktur_code', 'like', "%{$search}%")
              ->orWhere('customer_code', 'like', "%{$search}%")
              ->orWhere('bank_note', 'like', "%{$search}%");
        })->sort($sort, $direction);

        if ($request->get('export') === 'csv') {
            $rows = $query->get();
            return \App\Helpers\CsvExport::stream('garansi-faktur', ['Faktur#', 'Customer', 'Entry Date', 'Amount', 'Status'], $rows->map(fn($r) => [$r->faktur_code, $r->customer_code, $r->entry_date?->format('Y-m-d'), $r->amount, $r->payment_status]));
        }

        $garansiFakturs = $query->paginate(15);

        return view('garansi-faktur.index', compact('garansiFakturs', 'search', 'sort', 'direction'));
    }

    public function create()
    {
        return view('garansi-faktur.create');
    }

    public function store(GaransiFakturRequest $request)
    {
        $validated = $request->validated();

        GaransiFaktur::create($validated);

        return redirect()->route('garansi-faktur.index')->with('success', 'Garansi Faktur created successfully.');
    }

    public function show(GaransiFaktur $garansiFaktur)
    {
        return view('garansi-faktur.show', compact('garansiFaktur'));
    }

    public function edit(GaransiFaktur $garansiFaktur)
    {
        return view('garansi-faktur.edit', compact('garansiFaktur'));
    }

    public function update(GaransiFakturRequest $request, GaransiFaktur $garansiFaktur)
    {
        $validated = $request->validated();

        $garansiFaktur->update($validated);

        return redirect()->route('garansi-faktur.index')->with('success', 'Garansi Faktur updated successfully.');
    }

    public function destroy(GaransiFaktur $garansiFaktur)
    {
        $garansiFaktur->delete();
        return redirect()->route('garansi-faktur.index')->with('success', 'Garansi Faktur deleted successfully.');
    }
}
