<?php

namespace App\Http\Controllers;

use App\Models\RequisitionOrder;
use App\Http\Requests\RequisitionOrderRequest;
use App\Traits\HandlesBatchActions;
use Illuminate\Http\Request;

class RequisitionOrderController extends Controller
{
    use HandlesBatchActions;

    protected function getModelClass(): string
    {
        return \App\Models\RequisitionOrder::class;
    }

    public function index(Request $request)
    {
        $search = $request->get('search');
        $sort = $request->get('sort');
        $direction = $request->get('direction');
        $query = RequisitionOrder::when($search, function ($q) use ($search) {
            $q->where('requisition_number', 'like', "%{$search}%")
              ->orWhere('purchase_order_number', 'like', "%{$search}%")
              ->orWhere('part_number', 'like', "%{$search}%");
        })->sort($sort, $direction);

        if ($request->get('export') === 'csv') {
            $rows = $query->get();
            return \App\Helpers\CsvExport::stream('requisition_orders', ['Requisition#', 'PO#', 'Part#', 'Quantity', 'Status'], $rows->map(fn($r) => [$r->requisition_number, $r->purchase_order_number, $r->part_number, $r->quantity, $r->status]));
        }

        $requisitionOrders = $query->paginate(15);

        return view('requisition-orders.index', compact('requisitionOrders', 'search', 'sort', 'direction'));
    }

    public function create()
    {
        return view('requisition-orders.create');
    }

    public function store(RequisitionOrderRequest $request)
    {
        $validated = $request->validated();
        RequisitionOrder::create($validated);
        return redirect()->route('requisition-orders.index')->with('success', 'Requisition Order created successfully.');
    }

    public function show(RequisitionOrder $requisitionOrder)
    {
        return view('requisition-orders.show', compact('requisitionOrder'));
    }

    public function edit(RequisitionOrder $requisitionOrder)
    {
        return view('requisition-orders.edit', compact('requisitionOrder'));
    }

    public function update(RequisitionOrderRequest $request, RequisitionOrder $requisitionOrder)
    {
        $validated = $request->validated();
        $requisitionOrder->update($validated);
        return redirect()->route('requisition-orders.index')->with('success', 'Requisition Order updated successfully.');
    }

    public function destroy(RequisitionOrder $requisitionOrder)
    {
        $requisitionOrder->delete();
        return redirect()->route('requisition-orders.index')->with('success', 'Requisition Order deleted successfully.');
    }
}
