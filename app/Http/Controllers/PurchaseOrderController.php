<?php

namespace App\Http\Controllers;

use App\Models\PurchaseOrderHeader;
use App\Models\PurchaseOrderDetail;
use App\Models\Vendor;
use App\Models\Part;
use App\Models\TimelineEntry;
use Illuminate\Http\Request;
use App\Http\Requests\PurchaseOrderRequest;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Traits\HandlesBatchActions;

class PurchaseOrderController extends Controller
{
    use HandlesBatchActions;

    protected function getModelClass(): string
    {
        return \App\Models\PurchaseOrderHeader::class;
    }

    public function index(Request $request)
    {
        $search = $request->get('search');
        $status = $request->get('status');
        $sort = $request->get('sort');
        $direction = $request->get('direction');
        $query = PurchaseOrderHeader::query();

        if ($status) {
            $query->where('status', $status);
        }

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('voucher_number', 'like', "%{$search}%")
                  ->orWhere('vendor_code', 'like', "%{$search}%");
            });
        }
        if ($request->get('export') === 'csv') {
            $rows = $query->sort($sort, $direction)->get();
            return \App\Helpers\CsvExport::stream('purchase-orders', ['Voucher#', 'Date', 'Vendor', 'Total', 'Status'], $rows->map(fn($r) => [$r->voucher_number, $r->voucher_date, $r->vendor_code, $r->total_amount ?? 0, $r->status ?? '']));
        }

        $headers = $query->sort($sort, $direction)->paginate(15);
        return view('purchase-orders.index', compact('headers', 'search', 'status', 'sort', 'direction'));
    }

    public function create()
    {
        $vendors = Vendor::orderBy('vendor_code')->get(['vendor_code', 'name']);
        $parts = Part::with('uomConversions')->orderBy('part_number')->get(['part_number', 'description', 'unit']);
        return view('purchase-orders.create', compact('vendors', 'parts'));
    }

    public function store(PurchaseOrderRequest $request)
    {
        $validated = $request->validated();

        DB::transaction(function () use ($validated) {
            $header = PurchaseOrderHeader::create([
                'voucher_number' => $validated['voucher_number'],
                'voucher_date' => $validated['voucher_date'],
                'vendor_code' => $validated['vendor_code'],
                'notes' => $validated['notes'] ?? null,
                'sparepart_amount' => 0,
                'total_amount' => 0,
            ]);

            $totalAmount = 0;
            foreach ($validated['items'] as $item) {
                $discount = $item['discount_percent'] ?? 0;
                $netPrice = $item['unit_price'] * (1 - $discount / 100);
                $amount = $netPrice * $item['quantity'];
                $totalAmount += $amount;

                $part = Part::where('part_number', $item['part_number'])->first();
                $uom = $item['uom'] ?? ($part ? $part->unit : null);
                $factor = $item['conversion_factor'] ?? 1.0000;
                $stockQty = $item['quantity'] * $factor;

                $header->details()->create([
                    'voucher_number' => $header->voucher_number,
                    'voucher_date' => $header->voucher_date,
                    'part_number' => $item['part_number'],
                    'description' => $item['description'] ?? null,
                    'quantity' => $item['quantity'],
                    'quantity_received' => 0,
                    'uom' => $uom,
                    'conversion_factor' => $factor,
                    'stock_qty' => $stockQty,
                    'stock_qty_received' => 0,
                    'unit_price' => $item['unit_price'],
                    'discount_percent' => $discount,
                    'net_price' => $netPrice,
                    'amount' => $amount,
                ]);
            }

            $header->update(['total_amount' => $totalAmount, 'sparepart_amount' => $totalAmount]);
        });

        return redirect()->route('purchase-orders.index')->with('success', 'Purchase Order created.');
    }

    public function show($id)
    {
        $header = PurchaseOrderHeader::findOrFail($id);
        $details = PurchaseOrderDetail::where('voucher_number', $header->voucher_number)->get();
        $entries = TimelineEntry::where('timelineable_type', PurchaseOrderHeader::class)
            ->where('timelineable_id', $header->id)
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->get();
        return view('purchase-orders.show', compact('header', 'details', 'entries'));
    }

    public function edit($id)
    {
        $header = PurchaseOrderHeader::findOrFail($id);
        $details = PurchaseOrderDetail::where('voucher_number', $header->voucher_number)->get();
        $vendors = Vendor::orderBy('vendor_code')->get(['vendor_code', 'name']);
        $parts = Part::with('uomConversions')->orderBy('part_number')->get(['part_number', 'description', 'unit']);
        return view('purchase-orders.edit', compact('header', 'details', 'vendors', 'parts'));
    }

    public function update(PurchaseOrderRequest $request, $id)
    {
        $header = PurchaseOrderHeader::findOrFail($id);

        $validated = $request->validated();

        DB::transaction(function () use ($header, $validated) {
            $header->update([
                'voucher_date' => $validated['voucher_date'],
                'vendor_code' => $validated['vendor_code'],
                'notes' => $validated['notes'] ?? null,
            ]);

            PurchaseOrderDetail::where('voucher_number', $header->voucher_number)->delete();

            $totalAmount = 0;
            foreach ($validated['items'] as $item) {
                $discount = $item['discount_percent'] ?? 0;
                $netPrice = $item['unit_price'] * (1 - $discount / 100);
                $amount = $netPrice * $item['quantity'];
                $totalAmount += $amount;

                $part = Part::where('part_number', $item['part_number'])->first();
                $uom = $item['uom'] ?? ($part ? $part->unit : null);
                $factor = $item['conversion_factor'] ?? 1.0000;
                $stockQty = $item['quantity'] * $factor;

                PurchaseOrderDetail::create([
                    'voucher_number' => $header->voucher_number,
                    'voucher_date' => $header->voucher_date,
                    'part_number' => $item['part_number'],
                    'description' => $item['description'] ?? null,
                    'quantity' => $item['quantity'],
                    'quantity_received' => 0,
                    'uom' => $uom,
                    'conversion_factor' => $factor,
                    'stock_qty' => $stockQty,
                    'stock_qty_received' => 0,
                    'unit_price' => $item['unit_price'],
                    'discount_percent' => $discount,
                    'net_price' => $netPrice,
                    'amount' => $amount,
                ]);
            }

            $header->update(['total_amount' => $totalAmount, 'sparepart_amount' => $totalAmount]);
        });

        return redirect()->route('purchase-orders.show', $header)->with('success', 'Purchase Order updated.');
    }

    public function destroy($id)
    {
        $header = PurchaseOrderHeader::findOrFail($id);
        DB::transaction(function () use ($header) {
            PurchaseOrderDetail::where('voucher_number', $header->voucher_number)->delete();
            $header->delete();
        });
        return redirect()->route('purchase-orders.index')->with('success', 'Purchase Order deleted.');
    }

    public function printPo($id)
    {
        $header = PurchaseOrderHeader::findOrFail($id);
        $details = PurchaseOrderDetail::where('voucher_number', $header->voucher_number)->get();
        $pdf = Pdf::loadView('prints.purchase-order', compact('header', 'details'));
        return $pdf->stream("PO-{$header->voucher_number}.pdf");
    }
}
