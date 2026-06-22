<?php

namespace App\Http\Controllers;

use App\Models\JobUnit;
use App\Models\ProductionStage;
use App\Models\MaterialRequirement;
use App\Models\TimeRecord;
use App\Models\JobOrder;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductionDashboardController extends Controller
{
    public function index(Request $request)
    {
        // 1. Basic metrics
        $activeUnitsCount = JobUnit::whereHas('stage', function ($q) {
            $q->where('is_terminal', false);
        })->count();

        $overdueUnitsCount = JobUnit::whereHas('stage', function ($q) {
            $q->where('is_terminal', false);
        })
        ->where('planned_completion_date', '<', now()->toDateString())
        ->count();

        $activeJobNumbers = JobOrder::whereIn('workflow_status', ['confirmed', 'in_production'])->pluck('job_number');

        $shortageCount = MaterialRequirement::where('status', 'S')
            ->whereIn('job_number', $activeJobNumbers)
            ->count();

        // 2. Weekly Labor calculation
        $startOfWeek = now()->startOfWeek()->format('Y-m-d 00:00:00');
        $endOfWeek = now()->endOfWeek()->format('Y-m-d 23:59:59');
        $actualHours = (float) TimeRecord::where('work_date', '>=', $startOfWeek)
            ->where('work_date', '<=', $endOfWeek)
            ->sum('work_hours');

        $activeJobOrders = JobOrder::whereIn('workflow_status', ['confirmed', 'in_production'])->get();
        $plannedHours = 0;
        foreach ($activeJobOrders as $job) {
            $routing = \App\Models\Routing::where('job_code', $job->job_description_code)->first();
            if (!$routing) {
                $routing = \App\Models\Routing::where('routing_code', $job->job_description_code)->first();
            }
            if ($routing) {
                $opsHours = (float) $routing->operations()->sum('planned_hours');
                $plannedHours += $opsHours * ($job->units > 0 ? $job->units : 1);
            }
        }

        // 3. Jobs grouped by stage (only show non-terminal stages)
        $stages = ProductionStage::where('is_terminal', false)->orderBy('sequence')->get();
        $unitsByStage = $stages->map(function ($stage) {
            $units = JobUnit::where('stage_id', $stage->id)
                ->with('jobOrder')
                ->get();
            return (object)[
                'stage' => $stage,
                'units' => $units,
                'count' => $units->count()
            ];
        });

        // 4. Material Shortages detail
        $shortages = MaterialRequirement::where('status', 'S')
            ->whereIn('job_number', $activeJobNumbers)
            ->select('part_number', 'job_number', 'job_unit', 'quantity', 'notes')
            ->orderBy('part_number')
            ->get();

        // Resolve part details (description)
        $shortages = $shortages->map(function ($s) {
            $part = \App\Models\Part::where('part_number', $s->part_number)->first();
            $s->description = $part?->description ?? 'Unknown Part';
            return $s;
        });

        // 5. Recent shop activity
        $recentActivity = TimeRecord::orderBy('work_date', 'desc')
            ->orderBy('start_time', 'desc')
            ->take(10)
            ->get();

        $recentActivity = $recentActivity->map(function ($act) {
            $employee = \App\Models\Employee::where('employee_code', $act->employee_code)->first();
            $act->employee_name = $employee?->name ?? $act->employee_code;
            return $act;
        });

        return view('production.dashboard', compact(
            'activeUnitsCount',
            'overdueUnitsCount',
            'shortageCount',
            'actualHours',
            'plannedHours',
            'unitsByStage',
            'shortages',
            'recentActivity',
            'startOfWeek',
            'endOfWeek'
        ));
    }
}
