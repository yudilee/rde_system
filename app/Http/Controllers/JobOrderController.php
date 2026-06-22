<?php

namespace App\Http\Controllers;

use App\Models\JobOrder;
use App\Models\JobDetail;
use App\Models\JobUnit;
use App\Models\TimelineEntry;
use Illuminate\Http\Request;
use App\Http\Requests\JobOrderRequest;
use Barryvdh\DomPDF\Facade\Pdf;

class JobOrderController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $status = $request->get('status');
        $sort = $request->get('sort');
        $direction = $request->get('direction');

        $query = JobOrder::query()
            ->when($status, function ($q) use ($status) {
                $q->where('workflow_status', $status);
            })
            ->when($search, function ($q) use ($search) {
                $q->where('job_number', 'like', "%{$search}%")
                  ->orWhere('customer_name', 'like', "%{$search}%")
                  ->orWhere('chassis', 'like', "%{$search}%");
            })->sort($sort, $direction);

        if ($request->get('export') === 'csv') {
            $rows = $query->get();
            return \App\Helpers\CsvExport::stream('job-orders', ['Job#', 'Type', 'Date', 'Customer', 'Chassis', 'Units', 'Status'], $rows->map(fn($r) => [$r->job_number, $r->job_type, $r->job_date, $r->customer_name, $r->chassis, $r->units, $r->status]));
        }

        $jobOrders = $query->paginate(15);

        return view('job-orders.index', compact('jobOrders', 'search', 'status', 'sort', 'direction'));
    }

    public function create()
    {
        return view('job-orders.create');
    }

    public function store(JobOrderRequest $request)
    {
        $validated = $request->validated();

        JobOrder::create($validated);

        return redirect()->route('job-orders.index')->with('success', 'Job order created successfully.');
    }

    public function show(JobOrder $jobOrder)
    {
        $jobDetails = JobDetail::where('job_number', $jobOrder->job_number)
            ->where('job_type', $jobOrder->job_type)
            ->get();

        $units = JobUnit::where('job_number', $jobOrder->job_number)
            ->orderBy('unit_number')
            ->get();

        $entries = TimelineEntry::where('timelineable_type', JobOrder::class)
            ->where('timelineable_id', $jobOrder->id)
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('job-orders.show', compact('jobOrder', 'jobDetails', 'units', 'entries'));
    }

    public function edit(JobOrder $jobOrder)
    {
        return view('job-orders.edit', compact('jobOrder'));
    }

    public function update(JobOrderRequest $request, JobOrder $jobOrder)
    {
        $validated = $request->validated();

        $jobOrder->update($validated);

        return redirect()->route('job-orders.index')->with('success', 'Job order updated successfully.');
    }

    public function destroy(JobOrder $jobOrder)
    {
        $jobOrder->delete();
        return redirect()->route('job-orders.index')->with('success', 'Job order deleted successfully.');
    }

    public function printSpk($id)
    {
        $job = JobOrder::findOrFail($id);
        $details = JobDetail::where('job_number', $job->job_number)
            ->where('job_type', $job->job_type)
            ->get();
        $pdf = Pdf::loadView('prints.spk', compact('job', 'details'));
        return $pdf->stream("SPK-{$job->job_number}.pdf");
    }

    public function planProcurement(JobOrder $jobOrder)
    {
        try {
            $service = app(\App\Services\ProcurementPlanningService::class);
            $result = $service->planProcurement($jobOrder);

            if ($result['requisitions_created'] > 0) {
                return back()->with('success', $result['message'] . ' Created PRs: ' . implode(', ', $result['voucher_numbers']));
            } else {
                return back()->with('info', $result['message']);
            }
        } catch (\Exception $e) {
            return back()->with('error', 'Procurement planning failed: ' . $e->getMessage());
        }
    }
}
