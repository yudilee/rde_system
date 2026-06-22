<?php

namespace App\Http\Controllers;

use App\Models\GiroIn;
use App\Http\Requests\GiroInRequest;
use App\Traits\HandlesBatchActions;
use Illuminate\Http\Request;

class GiroInController extends Controller
{
    use HandlesBatchActions;

    protected function getModelClass(): string
    {
        return \App\Models\GiroIn::class;
    }

    public function index(Request $request)
    {
        $search = $request->get('search');
        $sort = $request->get('sort');
        $direction = $request->get('direction');
        $query = GiroIn::when($search, function ($q) use ($search) {
            $q->where('bank_note', 'like', "%{$search}%")
              ->orWhere('giro_number', 'like', "%{$search}%")
              ->orWhere('from_party', 'like', "%{$search}%");
        })->sort($sort, $direction);

        if ($request->get('export') === 'csv') {
            $rows = $query->get();
            return \App\Helpers\CsvExport::stream('giro-in', ['Bank Note', 'Giro#', 'Bank', 'Account', 'Entry Date', 'Amount'], $rows->map(fn($r) => [$r->bank_note, $r->giro_number, $r->bank_name, $r->account_no, $r->entry_date?->format('d/m/Y'), $r->amount]));
        }

        $giroIns = $query->paginate(15);

        return view('giro-in.index', compact('giroIns', 'search', 'sort', 'direction'));
    }

    public function create()
    {
        $giroIn = new GiroIn;
        return view('giro-in.create', compact('giroIn'));
    }

    public function store(GiroInRequest $request)
    {
        $validated = $request->validated();

        GiroIn::create($validated);

        return redirect()->route('giro-in.index')->with('success', 'Giro In created successfully.');
    }

    public function show(GiroIn $giroIn)
    {
        return view('giro-in.show', compact('giroIn'));
    }

    public function edit(GiroIn $giroIn)
    {
        return view('giro-in.edit', compact('giroIn'));
    }

    public function update(GiroInRequest $request, GiroIn $giroIn)
    {
        $validated = $request->validated();

        $giroIn->update($validated);

        return redirect()->route('giro-in.index')->with('success', 'Giro In updated successfully.');
    }

    public function destroy(GiroIn $giroIn)
    {
        $giroIn->delete();
        return redirect()->route('giro-in.index')->with('success', 'Giro In deleted successfully.');
    }
}
