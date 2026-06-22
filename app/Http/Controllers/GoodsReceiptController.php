<?php

namespace App\Http\Controllers;

use App\Models\GoodsReceipt;
use App\Models\GoodsReceiptLine;
use App\Models\PurchaseOrderHeader;
use App\Models\PurchaseOrderDetail;
use App\Models\TransactionHeader;
use App\Models\TransactionDetail;
use App\Models\Part;
use App\Models\MaterialRequirement;
use App\Models\StockReservation;
use App\Models\DocumentLink;
use App\Models\TimelineEntry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class GoodsReceiptController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $sort = $request->get('sort') ?? 'gr_number';
        $direction = $request->get('direction') ?? 'desc';

        $query = GoodsReceipt::query();

        if ($search) {
            $query->where('gr_number', 'like', "%{$search}%")
                  ->orWhere('po_number', 'like', "%{$search}%")
                  ->orWhere('vendor_code', 'like', "%{$search}%");
        }

        $goodsReceipts = $query->orderBy($sort, $direction)->paginate(15);

        return view('goods-receipts.index', compact('goodsReceipts', 'search', 'sort', 'direction'));
    }

    public function create(Request $request)
    {
        $poNumber = $request->get('po');
        $po = null;
        $lines = [];

        if ($poNumber) {
            $po = PurchaseOrderHeader::where('voucher_number', $poNumber)->first();
            if ($po) {
                $lines = $po->details;
            }
        }

        $purchaseOrders = PurchaseOrderHeader::whereIn('workflow_status', ['confirmed', 'sent', 'partial_received'])
            ->orderBy('voucher_number', 'desc')
            ->get();

        return view('goods-receipts.create', compact('po', 'lines', 'purchaseOrders'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'gr_date' => 'required|date',
            'po_number' => 'required|string|exists:purchase_order_headers,voucher_number',
            'notes' => 'nullable|string',
            'items' => 'required|array',
            'items.*.part_number' => 'required|string|exists:parts,part_number',
            'items.*.quantity_ordered' => 'required|numeric',
            'items.*.quantity_received' => 'required|numeric|min:0',
            'items.*.unit_cost' => 'required|numeric|min:0',
            'items.*.uom' => 'nullable|string|max:10',
            'items.*.conversion_factor' => 'nullable|numeric|min:0.0001',
            'items.*.notes' => 'nullable|string',
        ]);

        $po = PurchaseOrderHeader::where('voucher_number', $request->po_number)->firstOrFail();

        $gr = DB::transaction(function () use ($request, $po) {
            // Generate GR Number
            $prefix = 'GR-' . date('Ym') . '-';
            $lastGR = GoodsReceipt::where('gr_number', 'like', $prefix . '%')
                ->orderBy('gr_number', 'desc')
                ->first();
            $seq = 1;
            if ($lastGR) {
                $lastSeq = (int) substr($lastGR->gr_number, -4);
                $seq = $lastSeq + 1;
            }
            $grNumber = $prefix . str_pad($seq, 4, '0', STR_PAD_LEFT);

            $goodsReceipt = GoodsReceipt::create([
                'gr_number' => $grNumber,
                'gr_date' => $request->gr_date,
                'po_number' => $request->po_number,
                'vendor_code' => $po->vendor_code,
                'received_by' => Auth::id(),
                'status' => 'draft',
                'notes' => $request->notes,
            ]);

            foreach ($request->items as $index => $item) {
                // Find matching PO line to link
                $poLine = PurchaseOrderDetail::where('voucher_number', $request->po_number)
                    ->where('part_number', $item['part_number'])
                    ->first();

                $uom = $item['uom'] ?? ($poLine ? $poLine->uom : null);
                $factor = $item['conversion_factor'] ?? ($poLine ? $poLine->conversion_factor : 1.0000);

                GoodsReceiptLine::create([
                    'gr_id' => $goodsReceipt->id,
                    'po_line_id' => $poLine ? $poLine->id : null,
                    'part_number' => $item['part_number'],
                    'quantity_ordered' => $item['quantity_ordered'],
                    'quantity_received' => $item['quantity_received'],
                    'unit_cost' => $item['unit_cost'],
                    'uom' => $uom,
                    'conversion_factor' => $factor,
                    'stock_qty_ordered' => $item['quantity_ordered'] * $factor,
                    'stock_qty_received' => $item['quantity_received'] * $factor,
                    'notes' => $item['notes'] ?? null,
                ]);
            }

            return $goodsReceipt;
        });

        return redirect()->route('goods-receipts.show', $gr->id)->with('success', 'Goods Receipt created as Draft.');
    }

    public function show($id)
    {
        $gr = GoodsReceipt::with('lines.part')->findOrFail($id);
        return view('goods-receipts.show', compact('gr'));
    }

    public function post($id)
    {
        $gr = GoodsReceipt::findOrFail($id);

        if ($gr->status !== 'draft') {
            return back()->with('error', 'Goods Receipt is already posted.');
        }

        $po = PurchaseOrderHeader::where('voucher_number', $gr->po_number)->first();

        DB::transaction(function () use ($gr, $po) {
            $gr->update([
                'status' => 'posted',
                'posted_by' => Auth::id(),
            ]);

            // Create TransactionHeader (Type 00 RECV)
            $totalAmount = $gr->lines->sum(fn($l) => $l->quantity_received * $l->unit_cost);
            
            $txHeader = TransactionHeader::create([
                'transaction_type1' => 'I',
                'transaction_type2' => '00',
                'voucher_number' => $gr->gr_number,
                'voucher_date' => $gr->gr_date,
                'reference_voucher' => $gr->po_number,
                'vendor_code' => $gr->vendor_code,
                'vendor_name' => $po ? $po->vendor_name : ($gr->vendor ? $gr->vendor->name1 : 'Vendor'),
                'sparepart_amount' => $totalAmount,
                'tax_type' => $po ? $po->tax_type : null,
                'tax_amount' => $po ? ($po->tax_amount * ($totalAmount / ($po->total_amount ?: 1))) : 0,
                'total_amount' => $totalAmount,
                'status' => 'POST',
                'notes' => 'Received via Goods Receipt ' . $gr->gr_number,
            ]);

            foreach ($gr->lines as $line) {
                if ($line->quantity_received <= 0) continue;

                $factor = $line->conversion_factor ?? 1.0000;
                $stockQtyReceived = $line->quantity_received * $factor;
                $baseUnitCost = $line->unit_cost / $factor;
                $trxAmount = $stockQtyReceived * $baseUnitCost;

                // Create TransactionDetail
                $trxDetail = TransactionDetail::create([
                    'transaction_type1' => 'I',
                    'transaction_type2' => '00',
                    'voucher_number' => $gr->gr_number,
                    'voucher_date' => $gr->gr_date,
                    'reference_voucher' => $gr->po_number,
                    'part_number' => $line->part_number,
                    'description' => substr($line->part ? $line->part->description : $line->notes ?? 'Spareparts', 0, 25),
                    'quantity' => $stockQtyReceived,
                    'uom' => $line->part ? $line->part->unit : $line->uom,
                    'conversion_factor' => 1.0000,
                    'stock_qty' => $stockQtyReceived,
                    'unit_price' => $baseUnitCost,
                    'net_price' => $baseUnitCost,
                    'amount' => $trxAmount,
                    'status' => 'P',
                ]);

                app(\App\Services\LedgerPostingService::class)->postTransaction($trxDetail);

                // Increment Part Stock Qty
                $part = Part::where('part_number', $line->part_number)->first();
                if ($part) {
                    $part->increment('stock_qty', $stockQtyReceived);
                }

                // Update PurchaseOrderDetail received qty
                if ($line->po_line_id) {
                    $poLine = PurchaseOrderDetail::find($line->po_line_id);
                } else {
                    $poLine = PurchaseOrderDetail::where('voucher_number', $gr->po_number)
                        ->where('part_number', $line->part_number)
                        ->first();
                }

                if ($poLine) {
                    $poLine->increment('quantity_received', $line->quantity_received);
                    $poLine->increment('stock_qty_received', $stockQtyReceived);
                }

                // Allocate stock to short Material Requirements (reduce shortages)
                $shortReqs = MaterialRequirement::where('part_number', $line->part_number)
                    ->where('status', 'S')
                    ->orderBy('requisition_date', 'asc')
                    ->get();

                $qtyAvailable = $stockQtyReceived;
                foreach ($shortReqs as $shortReq) {
                    if ($qtyAvailable <= 0) break;

                    // Calculate current reservation for this specific requirement
                    $currentReserved = StockReservation::where('part_number', $shortReq->part_number)
                        ->where('job_number', $shortReq->job_number)
                        ->where('job_unit', $shortReq->job_unit)
                        ->sum('quantity_reserved');

                    $qtyNeeded = $shortReq->quantity - $currentReserved;
                    if ($qtyNeeded > 0) {
                        $allocate = min($qtyAvailable, $qtyNeeded);
                        $qtyAvailable -= $allocate;

                        // Create StockReservation
                        StockReservation::create([
                            'part_number'       => $shortReq->part_number,
                            'job_number'        => $shortReq->job_number,
                            'job_unit'          => $shortReq->job_unit,
                            'quantity_reserved' => $allocate,
                            'quantity_issued'   => 0,
                            'status'            => 'reserved',
                            'reserved_at'       => now(),
                        ]);

                        // Update status if fully allocated
                        if ($currentReserved + $allocate >= $shortReq->quantity) {
                            $shortReq->update([
                                'status' => 'A',
                                'notes' => 'Fully allocated from Goods Receipt ' . $gr->gr_number,
                            ]);
                        } else {
                            $shortReq->update([
                                'notes' => 'Partially allocated. Short by ' . number_format($shortReq->quantity - ($currentReserved + $allocate), 2),
                            ]);
                        }
                    }
                }
            }

            // Link GR to PO
            if ($po) {
                DocumentLink::link($po, $gr, 'child', 'Goods Receipt posted against PO');

                // Check PO status
                $allLines = $po->details;
                $fullyReceived = true;
                $anyReceived = false;

                foreach ($allLines as $pl) {
                    if ($pl->quantity_received < $pl->quantity) {
                        $fullyReceived = false;
                    }
                    if ($pl->quantity_received > 0) {
                        $anyReceived = true;
                    }
                }

                if ($fullyReceived) {
                    $po->transitionTo('received', 'All items received via Goods Receipt ' . $gr->gr_number);
                } elseif ($anyReceived) {
                    $po->transitionTo('partial_received', 'Items partially received via Goods Receipt ' . $gr->gr_number);
                }
            }

            // Log to timeline
            TimelineEntry::create([
                'timelineable_type' => GoodsReceipt::class,
                'timelineable_id' => $gr->id,
                'user_id' => Auth::id(),
                'type' => 'system_log',
                'content' => "Goods Receipt {$gr->gr_number} posted. Inventory updated.",
            ]);
        });

        return redirect()->route('goods-receipts.show', $gr->id)->with('success', 'Goods Receipt posted and stock levels updated.');
    }
}
