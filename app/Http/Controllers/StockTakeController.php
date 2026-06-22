<?php

namespace App\Http\Controllers;

use App\Models\StockTake;
use App\Models\Part;
use App\Models\TransactionHeader;
use App\Models\TransactionDetail;
use App\Http\Requests\StockTakeRequest;
use App\Traits\HandlesBatchActions;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockTakeController extends Controller
{
    use HandlesBatchActions;

    protected function getModelClass(): string
    {
        return \App\Models\StockTake::class;
    }

    public function index(Request $request)
    {
        $search = $request->get('search');
        $sort = $request->get('sort');
        $direction = $request->get('direction');
        $query = StockTake::query();
        if ($search) {
            $query->where('part_number', 'like', "%{$search}%");
        }
        if ($request->get('export') === 'csv') {
            $rows = $query->sort($sort, $direction)->get();
            return \App\Helpers\CsvExport::stream('stock-takes', ['Part#', 'System Qty', 'Physical Qty', 'Difference', 'Date'], $rows->map(fn($r) => [$r->part_number, $r->system_qty, $r->physical_qty, $r->physical_qty - $r->system_qty, $r->stock_date]));
        }

        $stockTakes = $query->sort($sort, $direction)->paginate(15);
        return view('stock-takes.index', compact('stockTakes', 'search', 'sort', 'direction'));
    }

    public function create()
    {
        $parts = Part::orderBy('part_number')->get();
        return view('stock-takes.create', compact('parts'));
    }

    public function store(StockTakeRequest $request)
    {
        $validated = $request->validated();
        StockTake::create($validated);
        return redirect()->route('stock-takes.index')->with('success', 'Stock take created.');
    }

    public function show($id)
    {
        $stockTake = StockTake::findOrFail($id);
        return view('stock-takes.show', compact('stockTake'));
    }

    public function edit($id)
    {
        $stockTake = StockTake::findOrFail($id);
        if ($stockTake->adjust_date !== null) {
            return redirect()->route('stock-takes.show', $stockTake)->with('error', 'Cannot edit a posted stock take.');
        }
        $parts = Part::orderBy('part_number')->get();
        return view('stock-takes.edit', compact('stockTake', 'parts'));
    }

    public function update(StockTakeRequest $request, $id)
    {
        $stockTake = StockTake::findOrFail($id);
        if ($stockTake->adjust_date !== null) {
            return redirect()->route('stock-takes.show', $stockTake)->with('error', 'Cannot update a posted stock take.');
        }
        $validated = $request->validated();
        $stockTake->update($validated);
        return redirect()->route('stock-takes.index')->with('success', 'Stock take updated.');
    }

    public function destroy($id)
    {
        $stockTake = StockTake::findOrFail($id);
        if ($stockTake->adjust_date !== null) {
            return redirect()->route('stock-takes.show', $stockTake)->with('error', 'Cannot delete a posted stock take.');
        }
        $stockTake->delete();
        return redirect()->route('stock-takes.index')->with('success', 'Stock take deleted.');
    }

    public function post($id)
    {
        $stockTake = StockTake::findOrFail($id);

        if ($stockTake->adjust_date !== null) {
            return back()->with('error', 'This stock take is already posted.');
        }

        $diff = $stockTake->physical_qty - $stockTake->system_qty;

        DB::transaction(function () use ($stockTake, $diff) {
            $today = now();

            // Set adjust_date to today
            $stockTake->update([
                'adjust_date' => $today,
            ]);

            if ($diff != 0) {
                $type2 = $diff > 0 ? '20' : '21'; // 20: ADJ+, 21: ADJ-
                $type1 = $diff > 0 ? 'I' : 'O';
                $quantity = abs($diff);

                // Generate adjustment voucher number: ADJ-YYYYMM-XXXX
                $prefix = 'ADJ-' . date('Ym') . '-';
                $lastAdj = TransactionHeader::where('voucher_number', 'like', $prefix . '%')
                    ->orderBy('voucher_number', 'desc')
                    ->first();
                $seq = 1;
                if ($lastAdj) {
                    $lastSeq = (int) substr($lastAdj->voucher_number, -4);
                    $seq = $lastSeq + 1;
                }
                $voucherNumber = $prefix . str_pad($seq, 4, '0', STR_PAD_LEFT);

                // Retrieve part for description/cost
                $part = Part::where('part_number', $stockTake->part_number)->first();
                $desc = $part ? $part->description : 'Stock Adjustment';
                $unitCost = $part ? ($part->avg_cost > 0 ? $part->avg_cost : $part->last_cost) : 0.00;
                $amount = $quantity * $unitCost;

                // Create Transaction Header
                TransactionHeader::create([
                    'transaction_type1' => $type1,
                    'transaction_type2' => $type2,
                    'voucher_number'    => $voucherNumber,
                    'voucher_date'      => $today,
                    'sparepart_amount'  => $amount,
                    'total_amount'      => $amount,
                    'status'            => 'POST',
                    'notes'             => "Stock Take Adjustment for Part {$stockTake->part_number}",
                ]);

                // Create Transaction Detail
                $trxDetail = TransactionDetail::create([
                    'transaction_type1' => $type1,
                    'transaction_type2' => $type2,
                    'voucher_number'    => $voucherNumber,
                    'voucher_date'      => $today,
                    'part_number'       => $stockTake->part_number,
                    'description'       => substr($desc, 0, 25),
                    'quantity'          => $quantity,
                    'uom'               => $part ? $part->unit : null,
                    'conversion_factor' => 1.0000,
                    'stock_qty'         => $quantity,
                    'unit_price'        => $unitCost,
                    'net_price'         => $unitCost,
                    'amount'            => $amount,
                    'status'            => 'P',
                ]);

                app(\App\Services\LedgerPostingService::class)->postTransaction($trxDetail);

                // Update Part stock_qty
                if ($part) {
                    if ($type1 === 'I') {
                        $part->increment('stock_qty', $quantity);
                    } else {
                        $part->decrement('stock_qty', $quantity);
                    }
                }
            }
        });

        return redirect()->route('stock-takes.show', $stockTake)->with('success', 'Stock take adjustment posted successfully.');
    }
}
