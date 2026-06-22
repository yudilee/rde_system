<?php

namespace App\Http\Controllers;

use App\Models\GeneralEntry;
use App\Http\Requests\GeneralEntryRequest;
use App\Traits\HandlesBatchActions;
use Illuminate\Http\Request;

class GeneralEntryController extends Controller
{
    use HandlesBatchActions;

    protected function getModelClass(): string
    {
        return \App\Models\GeneralEntry::class;
    }

    public function index(Request $request)
    {
        $search = $request->get('search');
        $sort = $request->get('sort');
        $direction = $request->get('direction');
        $query = GeneralEntry::when($search, function ($q) use ($search) {
            $q->where('bank_note', 'like', "%{$search}%")
              ->orWhere('giro_number', 'like', "%{$search}%")
              ->orWhere('account1', 'like', "%{$search}%")
              ->orWhere('notes', 'like', "%{$search}%");
        })->sort($sort, $direction);

        if ($request->get('export') === 'csv') {
            $rows = $query->get();
            return \App\Helpers\CsvExport::stream('general-entries', ['Bank Note', 'Giro#', 'Account1', 'Date', 'Amount', 'Debit'], $rows->map(fn($r) => [$r->bank_note, $r->giro_number, $r->account1, $r->entry_date?->format('d/m/Y'), $r->amount, $r->is_debit ? 'Yes' : 'No']));
        }

        $generalEntries = $query->paginate(15);

        return view('general-entries.index', compact('generalEntries', 'search', 'sort', 'direction'));
    }

    public function create()
    {
        return view('general-entries.create');
    }

    public function store(GeneralEntryRequest $request)
    {
        $validated = $request->validated();

        GeneralEntry::create($validated);

        return redirect()->route('general-entries.index')->with('success', 'General Entry created successfully.');
    }

    public function show(GeneralEntry $generalEntry)
    {
        return view('general-entries.show', compact('generalEntry'));
    }

    public function edit(GeneralEntry $generalEntry)
    {
        return view('general-entries.edit', compact('generalEntry'));
    }

    public function update(GeneralEntryRequest $request, GeneralEntry $generalEntry)
    {
        $validated = $request->validated();

        $generalEntry->update($validated);

        return redirect()->route('general-entries.index')->with('success', 'General Entry updated successfully.');
    }

    public function destroy(GeneralEntry $generalEntry)
    {
        $generalEntry->delete();
        return redirect()->route('general-entries.index')->with('success', 'General Entry deleted successfully.');
    }
}
