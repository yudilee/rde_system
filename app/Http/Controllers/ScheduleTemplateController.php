<?php

namespace App\Http\Controllers;

use App\Models\ScheduleTemplate;
use App\Http\Requests\ScheduleTemplateRequest;
use App\Traits\HandlesBatchActions;
use Illuminate\Http\Request;

class ScheduleTemplateController extends Controller
{
    use HandlesBatchActions;

    protected function getModelClass(): string
    {
        return \App\Models\ScheduleTemplate::class;
    }

    public function index(Request $request)
    {
        $search = $request->get('search');
        $sort = $request->get('sort');
        $direction = $request->get('direction');
        $query = ScheduleTemplate::when($search, function ($q) use ($search) {
            $q->where('job_number', 'like', "%{$search}%")
              ->orWhere('operation_code', 'like', "%{$search}%");
        })->sort($sort, $direction);

        if ($request->get('export') === 'csv') {
            $rows = $query->get();
            return \App\Helpers\CsvExport::stream('schedule_templates', ['Job#', 'Operation Code', 'Duration', 'Order', 'Notes'], $rows->map(fn($r) => [$r->job_number, $r->operation_code, $r->duration, $r->sequence_order, $r->notes]));
        }

        $scheduleTemplates = $query->paginate(15);

        return view('schedule-templates.index', compact('scheduleTemplates', 'search', 'sort', 'direction'));
    }

    public function create()
    {
        return view('schedule-templates.create');
    }

    public function store(ScheduleTemplateRequest $request)
    {
        $validated = $request->validated();
        ScheduleTemplate::create($validated);
        return redirect()->route('schedule-templates.index')->with('success', 'Schedule Template created successfully.');
    }

    public function show(ScheduleTemplate $scheduleTemplate)
    {
        return view('schedule-templates.show', compact('scheduleTemplate'));
    }

    public function edit(ScheduleTemplate $scheduleTemplate)
    {
        return view('schedule-templates.edit', compact('scheduleTemplate'));
    }

    public function update(ScheduleTemplateRequest $request, ScheduleTemplate $scheduleTemplate)
    {
        $validated = $request->validated();
        $scheduleTemplate->update($validated);
        return redirect()->route('schedule-templates.index')->with('success', 'Schedule Template updated successfully.');
    }

    public function destroy(ScheduleTemplate $scheduleTemplate)
    {
        $scheduleTemplate->delete();
        return redirect()->route('schedule-templates.index')->with('success', 'Schedule Template deleted successfully.');
    }
}
