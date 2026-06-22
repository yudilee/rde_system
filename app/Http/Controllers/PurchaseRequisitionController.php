<?php

namespace App\Http\Controllers;

use App\Models\PurchaseRequisition;
use App\Models\Part;
use App\Models\JobOrder;
use App\Models\TimelineEntry;
use App\Http\Requests\PurchaseRequisitionRequest;
use Illuminate\Http\Request;

class PurchaseRequisitionController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $sort = $request->get('sort');
        $direction = $request->get('direction');
        $query = PurchaseRequisition::query();
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('voucher_number', 'like', "%{$search}%")
                  ->orWhere('part_number', 'like', "%{$search}%");
            });
        }
        if ($request->get('export') === 'csv') {
            $rows = $query->sort($sort, $direction)->get();
            return \App\Helpers\CsvExport::stream('purchase-requisitions', ['Voucher#', 'Date', 'Part#', 'Job#', 'Qty', 'Status'], $rows->map(fn($r) => [$r->voucher_number, $r->voucher_date, $r->part_number, $r->job_number ?? '-', $r->quantity, $r->status ?? '']));
        }

        $requisitions = $query->sort($sort, $direction)->paginate(15);
        return view('purchase-requisitions.index', compact('requisitions', 'search', 'sort', 'direction'));
    }

    public function create()
    {
        $parts = Part::with('uomConversions')->orderBy('part_number')->get(['part_number', 'description', 'unit']);
        $jobOrders = JobOrder::orderBy('job_number')->get(['job_number', 'job_type']);
        return view('purchase-requisitions.create', compact('parts', 'jobOrders'));
    }

    public function store(PurchaseRequisitionRequest $request)
    {
        $validated = $request->validated();
        $part = Part::where('part_number', $validated['part_number'])->first();
        if (empty($validated['uom'])) {
            $validated['uom'] = $part ? $part->unit : null;
        }
        $validated['conversion_factor'] = $validated['conversion_factor'] ?? 1.0000;
        $validated['stock_qty'] = $validated['quantity'] * $validated['conversion_factor'];

        PurchaseRequisition::create($validated);
        return redirect()->route('purchase-requisitions.index')->with('success', 'Requisition created.');
    }

    public function show($id)
    {
        $requisition = PurchaseRequisition::findOrFail($id);
        $entries = TimelineEntry::where('timelineable_type', PurchaseRequisition::class)
            ->where('timelineable_id', $requisition->id)
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->get();
        return view('purchase-requisitions.show', compact('requisition', 'entries'));
    }

    public function edit($id)
    {
        $requisition = PurchaseRequisition::findOrFail($id);
        $parts = Part::with('uomConversions')->orderBy('part_number')->get(['part_number', 'description', 'unit']);
        $jobOrders = JobOrder::orderBy('job_number')->get(['job_number', 'job_type']);
        return view('purchase-requisitions.edit', compact('requisition', 'parts', 'jobOrders'));
    }

    public function update(PurchaseRequisitionRequest $request, $id)
    {
        $requisition = PurchaseRequisition::findOrFail($id);
        $validated = $request->validated();
        $part = Part::where('part_number', $validated['part_number'])->first();
        if (empty($validated['uom'])) {
            $validated['uom'] = $part ? $part->unit : null;
        }
        $validated['conversion_factor'] = $validated['conversion_factor'] ?? 1.0000;
        $validated['stock_qty'] = $validated['quantity'] * $validated['conversion_factor'];

        $requisition->update($validated);
        return redirect()->route('purchase-requisitions.show', $requisition)->with('success', 'Requisition updated.');
    }

    public function destroy($id)
    {
        $requisition = PurchaseRequisition::findOrFail($id);
        $requisition->delete();
        return redirect()->route('purchase-requisitions.index')->with('success', 'Requisition deleted.');
    }

    public function createPo($id)
    {
        $requisition = PurchaseRequisition::findOrFail($id);

        if ($requisition->workflow_status !== 'approved') {
            return back()->with('error', 'Only approved requisitions can be converted to Purchase Orders.');
        }

        try {
            $result = \Illuminate\Support\Facades\DB::transaction(function() use ($requisition) {
                $part = $requisition->part;
                $vendorCode = $part?->vendor1_code ?? 'GENERIC';

                // Get vendor name
                $vendor = \App\Models\Vendor::where('vendor_code', $vendorCode)->first();
                $vendorName = $vendor ? $vendor->name1 : 'Generic Vendor';

                // Generate PO voucher number
                $prefix = 'PO-' . date('Ym') . '-';
                $lastPO = \App\Models\PurchaseOrderHeader::where('voucher_number', 'like', $prefix . '%')
                    ->orderBy('voucher_number', 'desc')
                    ->first();
                $seq = 1;
                if ($lastPO) {
                    $lastSeq = (int) substr($lastPO->voucher_number, -4);
                    $seq = $lastSeq + 1;
                }
                $poNumber = $prefix . str_pad($seq, 4, '0', STR_PAD_LEFT);

                // Cost estimation
                $baseCost = $part ? ($part->avg_cost > 0 ? $part->avg_cost : $part->last_cost) : 0.00;
                $conversionFactor = $requisition->conversion_factor ?? 1.0000;
                $unitCost = $baseCost * $conversionFactor;
                $totalAmount = $requisition->quantity * $unitCost;

                // Create PO Header
                $poHeader = \App\Models\PurchaseOrderHeader::create([
                    'voucher_number'         => $poNumber,
                    'voucher_date'           => now(),
                    'vendor_code'            => $vendorCode,
                    'vendor_name'            => $vendorName,
                    'total_amount'           => $totalAmount,
                    'status'                 => 'draft',
                    'workflow_status'        => 'draft',
                    'expected_delivery_date' => now()->addDays(7),
                ]);

                // Create PO Detail
                \App\Models\PurchaseOrderDetail::create([
                    'voucher_number'    => $poNumber,
                    'part_number'       => $requisition->part_number,
                    'description'       => substr($requisition->description, 0, 25),
                    'quantity'          => $requisition->quantity,
                    'uom'               => $requisition->uom,
                    'conversion_factor' => $conversionFactor,
                    'stock_qty'         => $requisition->stock_qty,
                    'stock_qty_received'=> 0.00,
                    'unit_price'        => $unitCost,
                    'discount_percent'  => 0.00,
                    'net_price'         => $unitCost,
                    'amount'            => $totalAmount,
                    'quantity_received' => 0.00,
                ]);

                // Update Requisition status
                $requisition->update([
                    'workflow_status'  => 'ordered',
                    'quantity_ordered' => $requisition->quantity,
                ]);

                // Link PO to Requisition
                \App\Models\DocumentLink::link($requisition, $poHeader, 'child', 'PO generated from Requisition');

                // Submit PO to its approval workflow
                app(\App\Services\ApprovalWorkflowService::class)->submit($poHeader);

                return $poHeader;
            });

            return redirect()->route('purchase-orders.show', $result->id)->with('success', "Purchase Order {$result->voucher_number} created successfully.");

        } catch (\Exception $e) {
            return back()->with('error', 'Failed to create Purchase Order: ' . $e->getMessage());
        }
    }
}
