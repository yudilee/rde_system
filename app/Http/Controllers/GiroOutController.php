<?php

namespace App\Http\Controllers;

use App\Models\GiroOut;
use App\Http\Requests\GiroOutRequest;
use App\Traits\HandlesBatchActions;
use Illuminate\Http\Request;

class GiroOutController extends Controller
{
    use HandlesBatchActions;

    protected function getModelClass(): string
    {
        return \App\Models\GiroOut::class;
    }

    public function index(Request $request)
    {
        $search = $request->get('search');
        $sort = $request->get('sort');
        $direction = $request->get('direction');
        $query = GiroOut::when($search, function ($q) use ($search) {
            $q->where('buku_code', 'like', "%{$search}%")
              ->orWhere('nomor_urut', 'like', "%{$search}%")
              ->orWhere('description', 'like', "%{$search}%");
        })->sort($sort, $direction);

        if ($request->get('export') === 'csv') {
            $rows = $query->get();
            return \App\Helpers\CsvExport::stream('giro_out', ['Buku Code', 'No Urut', 'Description', 'Amount', 'Date'], $rows->map(fn($r) => [$r->buku_code, $r->nomor_urut, $r->description, $r->amount, $r->date]));
        }

        $giroOuts = $query->paginate(15);

        return view('giro-out.index', compact('giroOuts', 'search', 'sort', 'direction'));
    }

    public function create()
    {
        return view('giro-out.create');
    }

    public function store(GiroOutRequest $request)
    {
        $validated = $request->validated();
        GiroOut::create($validated);
        return redirect()->route('giro-out.index')->with('success', 'Giro Out created successfully.');
    }

    public function show(GiroOut $giroOut)
    {
        return view('giro-out.show', compact('giroOut'));
    }

    public function edit(GiroOut $giroOut)
    {
        return view('giro-out.edit', compact('giroOut'));
    }

    public function update(GiroOutRequest $request, GiroOut $giroOut)
    {
        $validated = $request->validated();
        $giroOut->update($validated);
        return redirect()->route('giro-out.index')->with('success', 'Giro Out updated successfully.');
    }

    public function destroy(GiroOut $giroOut)
    {
        $giroOut->delete();
        return redirect()->route('giro-out.index')->with('success', 'Giro Out deleted successfully.');
    }
}
