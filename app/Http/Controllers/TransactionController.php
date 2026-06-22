<?php

namespace App\Http\Controllers;

use App\Models\TransactionDetail;
use App\Models\TransactionHeader;
use App\Models\Part;
use App\Models\JobOrder;
use App\Models\FifoLayer;
use App\Models\AverageCost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\TransactionRequest;
use Barryvdh\DomPDF\Facade\Pdf;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $type = $request->get('type');
        $dateFrom = $request->get('date_from');
        $dateTo = $request->get('date_to');
        $sort = $request->get('sort');
        $direction = $request->get('direction');

        $query = TransactionDetail::query();
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('voucher_number', 'like', "%{$search}%")
                  ->orWhere('part_number', 'like', "%{$search}%");
            });
        }
        if ($type) $query->where('transaction_type2', $type);
        if ($dateFrom) $query->whereDate('voucher_date', '>=', $dateFrom);
        if ($dateTo) $query->whereDate('voucher_date', '<=', $dateTo);

        if ($request->get('export') === 'csv') {
            $rows = $query->sort($sort, $direction)->get();
            return \App\Helpers\CsvExport::stream('transactions', ['Date', 'Voucher#', 'Type', 'Part#', 'Description', 'Qty', 'Unit Price', 'Amount'], $rows->map(fn($r) => [$r->voucher_date, $r->voucher_number, $r->transaction_type2, $r->part_number, $r->description, $r->quantity, $r->unit_price, $r->amount]));
        }

        $transactions = $query->sort($sort, $direction)->paginate(15);
        return view('transactions.index', compact('transactions', 'search', 'type', 'dateFrom', 'dateTo', 'sort', 'direction'))->with('title', 'Inventory Transactions');
    }

    public function create()
    {
        $parts = Part::orderBy('part_number')->get(['id', 'part_number', 'description', 'stock_qty']);
        $jobOrders = JobOrder::orderBy('job_number')->get(['id', 'job_number', 'description']);
        return view('transactions.create', compact('parts', 'jobOrders'));
    }

    public function store(TransactionRequest $request)
    {
        $validated = $request->validated();

        $inboundTypes = ['00', '20', '22', '17', '18', '19'];
        $trxType1 = in_array($validated['transaction_type2'], $inboundTypes) ? 'I' : 'O';

        $validated['transaction_type1'] = $trxType1;
        $validated['quantity'] = abs($validated['quantity']);
        $validated['unit_price'] = $validated['unit_price'] ?? 0;
        $validated['net_price'] = $validated['net_price'] ?? $validated['unit_price'];

        $part = Part::where('part_number', $validated['part_number'])->first();
        $uom = $validated['uom'] ?? ($part ? $part->unit : null);
        $factor = $validated['conversion_factor'] ?? 1.0000;

        $stockQty = $validated['quantity'] * $factor;
        $baseUnitPrice = $validated['net_price'] / $factor;

        $validated['uom'] = $uom;
        $validated['conversion_factor'] = $factor;
        $validated['stock_qty'] = $stockQty;
        $validated['quantity'] = $stockQty;
        $validated['unit_price'] = $validated['unit_price'] / $factor;
        $validated['net_price'] = $baseUnitPrice;
        $validated['amount'] = $validated['amount'] ?? ($stockQty * $baseUnitPrice);

        DB::transaction(function () use ($validated) {
            $trx = TransactionDetail::create($validated);

            $part = Part::where('part_number', $validated['part_number'])->first();
            if ($part) {
                if ($validated['transaction_type1'] === 'I') {
                    $part->increment('stock_qty', $validated['quantity']);
                } else {
                    $part->decrement('stock_qty', $validated['quantity']);
                }
            }

            app(\App\Services\LedgerPostingService::class)->postTransaction($trx);
        });

        return redirect()->route('transactions.index')->with('success', 'Transaction created successfully.');
    }

    public function show($id)
    {
        $detail = TransactionDetail::findOrFail($id);
        return view('transactions.show', compact('detail'));
    }

    public function edit($id)
    {
        $detail = TransactionDetail::findOrFail($id);
        $parts = Part::orderBy('part_number')->get(['id', 'part_number', 'description', 'stock_qty']);
        $jobOrders = JobOrder::orderBy('job_number')->get(['id', 'job_number', 'description']);
        return view('transactions.edit', compact('detail', 'parts', 'jobOrders'));
    }

    public function update(TransactionRequest $request, $id)
    {
        $detail = TransactionDetail::findOrFail($id);

        $validated = $request->validated();

        $inboundTypes = ['00', '20', '22', '17', '18', '19'];
        $newType1 = in_array($validated['transaction_type2'], $inboundTypes) ? 'I' : 'O';

        DB::transaction(function () use ($detail, $validated, $newType1) {
            app(\App\Services\LedgerPostingService::class)->reversePosting($detail->voucher_number, $detail->id);

            $part = Part::where('part_number', $detail->part_number)->first();
            if ($part) {
                if ($detail->transaction_type1 === 'I') {
                    $part->decrement('stock_qty', $detail->quantity);
                } else {
                    $part->increment('stock_qty', $detail->quantity);
                }
            }

            $validated['transaction_type1'] = $newType1;
            $validated['quantity'] = abs($validated['quantity']);
            $validated['unit_price'] = $validated['unit_price'] ?? 0;
            $validated['net_price'] = $validated['net_price'] ?? $validated['unit_price'];

            $newPart = $detail->part_number !== $validated['part_number']
                ? Part::where('part_number', $validated['part_number'])->first()
                : $part;

            $uom = $validated['uom'] ?? ($newPart ? $newPart->unit : null);
            $factor = $validated['conversion_factor'] ?? 1.0000;

            $stockQty = $validated['quantity'] * $factor;
            $baseUnitPrice = $validated['net_price'] / $factor;

            $validated['uom'] = $uom;
            $validated['conversion_factor'] = $factor;
            $validated['stock_qty'] = $stockQty;
            $validated['quantity'] = $stockQty;
            $validated['unit_price'] = $validated['unit_price'] / $factor;
            $validated['net_price'] = $baseUnitPrice;
            $validated['amount'] = $validated['amount'] ?? ($stockQty * $baseUnitPrice);

            $detail->update($validated);

            if ($newPart) {
                if ($newType1 === 'I') {
                    $newPart->increment('stock_qty', $validated['quantity']);
                } else {
                    $newPart->decrement('stock_qty', $validated['quantity']);
                }
            }

            app(\App\Services\LedgerPostingService::class)->postTransaction($detail);
        });

        return redirect()->route('transactions.show', $detail)->with('success', 'Transaction updated.');
    }

    public function destroy($id)
    {
        $detail = TransactionDetail::findOrFail($id);

        DB::transaction(function () use ($detail) {
            $part = Part::where('part_number', $detail->part_number)->first();
            if ($part) {
                if ($detail->transaction_type1 === 'I') {
                    $part->decrement('stock_qty', $detail->quantity);
                } else {
                    $part->increment('stock_qty', $detail->quantity);
                }
            }
            app(\App\Services\LedgerPostingService::class)->reversePosting($detail->voucher_number, $detail->id);
            $detail->delete();
        });

        return redirect()->route('transactions.index')->with('success', 'Transaction deleted.');
    }

    public function printInvoice(Request $request)
    {
        $voucherNumber = $request->get('voucher_number');
        $type2 = $request->get('type', '11');

        if ($voucherNumber) {
            $items = TransactionDetail::where('voucher_number', $voucherNumber)
                ->where('transaction_type2', $type2)
                ->orderBy('id')
                ->get();
        } else {
            $items = TransactionDetail::where('transaction_type2', $type2)
                ->orderBy('voucher_date', 'desc')
                ->orderBy('id')
                ->take(50)
                ->get();
        }

        if ($items->isEmpty()) {
            return redirect()->back()->with('error', 'No transactions found for ' . ($voucherNumber ?? 'this type'));
        }

        $first = $items->first();
        $customerName = null;
        if ($first->job_number) {
            $job = \App\Models\JobOrder::where('job_number', $first->job_number)->first();
            $customerName = $job?->customer_name;
        }

        $pdf = Pdf::loadView('prints.invoice', [
            'voucher_number' => $voucherNumber ?? $first->voucher_number,
            'voucher_date' => $first->voucher_date,
            'reference_voucher' => $first->reference_voucher,
            'transaction_type' => $type2,
            'customer_name' => $customerName,
            'items' => $items,
        ]);

        return $pdf->stream("INVOICE-{$voucherNumber}.pdf");
    }

    public function printDeliveryOrder(Request $request)
    {
        $voucherNumber = $request->get('voucher_number');
        $type2 = $request->get('type', '10');

        if ($voucherNumber) {
            $items = TransactionDetail::where('voucher_number', $voucherNumber)
                ->where('transaction_type2', $type2)
                ->whereNull('deleted_at')
                ->orderBy('id')
                ->get();
        } else {
            $items = TransactionDetail::where('transaction_type2', $type2)
                ->whereNull('deleted_at')
                ->orderBy('voucher_date', 'desc')
                ->orderBy('id')
                ->take(50)
                ->get();
        }

        if ($items->isEmpty()) {
            return redirect()->back()->with('error', 'No delivery items found.');
        }

        $first = $items->first();
        $partyName = null;
        $job = $first->job_number ? \App\Models\JobOrder::where('job_number', $first->job_number)->first() : null;
        $partyName = $job?->customer_name;

        $pdf = Pdf::loadView('prints.delivery-order', [
            'voucher_number' => $voucherNumber ?? $first->voucher_number,
            'voucher_date' => $first->voucher_date,
            'reference_voucher' => $first->reference_voucher,
            'transaction_type' => $type2 === '10' ? 'Transfer' : 'Sales',
            'party_name' => $partyName,
            'items' => $items,
        ]);

        return $pdf->stream("DO-{$voucherNumber}.pdf");
    }
}
