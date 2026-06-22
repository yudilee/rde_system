<?php

namespace App\Http\Controllers;

use App\Models\TimeHindrance;
use App\Http\Requests\TimeHindranceRequest;
use App\Traits\HandlesBatchActions;
use Illuminate\Http\Request;

class TimeHindranceController extends Controller
{
    use HandlesBatchActions;

    protected function getModelClass(): string
    {
        return \App\Models\TimeHindrance::class;
    }

    public function index(Request $request)
    {
        $search = $request->get('search');
        $sort = $request->get('sort');
        $direction = $request->get('direction');
        $query = TimeHindrance::when($search, function ($q) use ($search) {
            $q->where('job_number', 'like', "%{$search}%")
              ->orWhere('hindrance_code', 'like', "%{$search}%")
              ->orWhere('hindrance_description', 'like', "%{$search}%");
        })->sort($sort, $direction);

        if ($request->get('export') === 'csv') {
            $rows = $query->get();
            return \App\Helpers\CsvExport::stream('time_hindrances', ['Job#', 'Hindrance Code', 'Description', 'Duration', 'Date'], $rows->map(fn($r) => [$r->job_number, $r->hindrance_code, $r->hindrance_description, $r->duration, $r->date]));
        }

        $timeHindrances = $query->paginate(15);

        return view('time-hindrances.index', compact('timeHindrances', 'search', 'sort', 'direction'));
    }

    public function create()
    {
        return view('time-hindrances.create');
    }

    public function store(TimeHindranceRequest $request)
    {
        $validated = $request->validated();
        TimeHindrance::create($validated);
        return redirect()->route('time-hindrances.index')->with('success', 'Time Hindrance created successfully.');
    }

    public function show(TimeHindrance $timeHindrance)
    {
        return view('time-hindrances.show', compact('timeHindrance'));
    }

    public function edit(TimeHindrance $timeHindrance)
    {
        return view('time-hindrances.edit', compact('timeHindrance'));
    }

    public function update(TimeHindranceRequest $request, TimeHindrance $timeHindrance)
    {
        $validated = $request->validated();
        $timeHindrance->update($validated);
        return redirect()->route('time-hindrances.index')->with('success', 'Time Hindrance updated successfully.');
    }

    public function destroy(TimeHindrance $timeHindrance)
    {
        $timeHindrance->delete();
        return redirect()->route('time-hindrances.index')->with('success', 'Time Hindrance deleted successfully.');
    }
}
