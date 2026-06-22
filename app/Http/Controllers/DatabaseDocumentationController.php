<?php

namespace App\Http\Controllers;

use App\Models\DatabaseDocumentation;
use App\Http\Requests\DatabaseDocumentationRequest;
use App\Traits\HandlesBatchActions;
use Illuminate\Http\Request;

class DatabaseDocumentationController extends Controller
{
    use HandlesBatchActions;

    protected function getModelClass(): string
    {
        return \App\Models\DatabaseDocumentation::class;
    }

    public function index(Request $request)
    {
        $search = $request->get('search');
        $sort = $request->get('sort');
        $direction = $request->get('direction');
        $query = DatabaseDocumentation::when($search, function ($q) use ($search) {
            $q->where('file_name', 'like', "%{$search}%")
              ->orWhere('field_name', 'like', "%{$search}%")
              ->orWhere('notes', 'like', "%{$search}%");
        })->sort($sort, $direction);

        if ($request->get('export') === 'csv') {
            $rows = $query->get();
            return \App\Helpers\CsvExport::stream('database-documentation', ['File', 'Field', 'Type', 'Length', 'Notes', 'Status'], $rows->map(fn($r) => [$r->file_name, $r->field_name, $r->field_type, $r->field_length, $r->notes, $r->status]));
        }

        $databaseDocumentations = $query->paginate(15);

        return view('database-documentation.index', compact('databaseDocumentations', 'search', 'sort', 'direction'));
    }

    public function create()
    {
        return view('database-documentation.create');
    }

    public function store(DatabaseDocumentationRequest $request)
    {
        $validated = $request->validated();

        DatabaseDocumentation::create($validated);

        return redirect()->route('database-documentation.index')->with('success', 'Database Documentation created successfully.');
    }

    public function show(DatabaseDocumentation $databaseDocumentation)
    {
        return view('database-documentation.show', compact('databaseDocumentation'));
    }

    public function edit(DatabaseDocumentation $databaseDocumentation)
    {
        return view('database-documentation.edit', compact('databaseDocumentation'));
    }

    public function update(DatabaseDocumentationRequest $request, DatabaseDocumentation $databaseDocumentation)
    {
        $validated = $request->validated();

        $databaseDocumentation->update($validated);

        return redirect()->route('database-documentation.index')->with('success', 'Database Documentation updated successfully.');
    }

    public function destroy(DatabaseDocumentation $databaseDocumentation)
    {
        $databaseDocumentation->delete();
        return redirect()->route('database-documentation.index')->with('success', 'Database Documentation deleted successfully.');
    }
}
