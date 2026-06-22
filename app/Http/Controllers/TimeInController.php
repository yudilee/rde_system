<?php

namespace App\Http\Controllers;

use App\Models\TimeIn;
use App\Http\Requests\TimeInRequest;
use App\Traits\HandlesBatchActions;
use Illuminate\Http\Request;

class TimeInController extends Controller
{
    use HandlesBatchActions;

    protected function getModelClass(): string
    {
        return \App\Models\TimeIn::class;
    }

    public function index(Request $request)
    {
        $search = $request->get('search');
        $sort = $request->get('sort');
        $direction = $request->get('direction');
        $query = TimeIn::when($search, function ($q) use ($search) {
            $q->where('job_number', 'like', "%{$search}%")
              ->orWhere('hind_code', 'like', "%{$search}%")
              ->orWhere('hind_desc', 'like', "%{$search}%");
        })->sort($sort, $direction);

        if ($request->get('export') === 'csv') {
            $rows = $query->get();
            return \App\Helpers\CsvExport::stream('time-in', ['Job#', 'Hind Code', 'Description', 'Date', 'Hours'], $rows->map(fn($r) => [$r->job_number, $r->hind_code, $r->hind_desc, $r->work_date ? $r->work_date->format('Y-m-d') : '', $r->work_hours]));
        }

        $timeIn = $query->paginate(15);

        return view('time-in.index', compact('timeIn', 'search', 'sort', 'direction'));
    }

    public function create()
    {
        return view('time-in.create');
    }

    public function store(TimeInRequest $request)
    {
        $validated = $request->validated();

        TimeIn::create($validated);

        return redirect()->route('time-in.index')->with('success', 'Time In created successfully.');
    }

    public function show(TimeIn $timeIn)
    {
        return view('time-in.show', compact('timeIn'));
    }

    public function edit(TimeIn $timeIn)
    {
        return view('time-in.edit', compact('timeIn'));
    }

    public function update(TimeInRequest $request, TimeIn $timeIn)
    {
        $validated = $request->validated();

        $timeIn->update($validated);

        return redirect()->route('time-in.index')->with('success', 'Time In updated successfully.');
    }

    public function destroy(TimeIn $timeIn)
    {
        $timeIn->delete();
        return redirect()->route('time-in.index')->with('success', 'Time In deleted successfully.');
    }
}
