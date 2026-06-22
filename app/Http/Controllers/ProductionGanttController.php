<?php

namespace App\Http\Controllers;

use App\Models\JobOrder;
use App\Models\JobUnit;
use App\Models\ProductionStage;
use Illuminate\Http\Request;

class ProductionGanttController extends Controller
{
    public function gantt()
    {
        // Fetch active Job Orders
        $jobOrders = JobOrder::with(['units.stage'])
            ->whereIn('workflow_status', ['confirmed', 'in_production'])
            ->orderBy('job_date', 'desc')
            ->get();

        return view('production.gantt', compact('jobOrders'));
    }
}
