<?php

namespace App\Http\Controllers;

use App\Models\Part;
use App\Models\FifoLayer;
use App\Models\AverageCost;
use App\Models\TransactionDetail;
use App\Http\Requests\PartRequest;
use App\Traits\HandlesBatchActions;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PartController extends Controller
{
    use HandlesBatchActions;

    protected function getModelClass(): string
    {
        return \App\Models\Part::class;
    }

    public function index(Request $request)
    {
        $search = $request->get('search');
        $filter = $request->get('filter');
        $sort = $request->get('sort');
        $direction = $request->get('direction');

        $query = Part::query();

        if ($filter === 'low_stock') {
            $query->where(function ($q) {
                $q->whereColumn('stock_qty', '<=', 'min_stock')->where('min_stock', '>', 0);
            })->orWhere('stock_qty', '<', 0);
        }

        $query->when($search, function ($q) use ($search) {
            $q->where('part_number', 'like', "%{$search}%")
              ->orWhere('description', 'like', "%{$search}%")
              ->orWhere('account_code', 'like', "%{$search}%");
        })->sort($sort, $direction);

        if ($request->get('export') === 'csv') {
            $rows = $query->get();
            return \App\Helpers\CsvExport::stream('parts', ['Part#', 'Description', 'Unit', 'Location', 'Stock Qty', 'Avg Cost', 'Last Cost', 'Sales Price'], $rows->map(fn($r) => [$r->part_number, $r->description, $r->unit, $r->location, $r->stock_qty, $r->avg_cost, $r->last_cost, $r->sales_price]));
        }

        $parts = $query->paginate(15);

        return view('parts.index', compact('parts', 'search', 'filter', 'sort', 'direction'));
    }

    public function create()
    {
        return view('parts.create');
    }

    public function store(PartRequest $request)
    {
        $validated = $request->validated();

        DB::transaction(function () use ($validated) {
            $part = Part::create(collect($validated)->except('uom_conversions')->toArray());

            if (!empty($validated['uom_conversions'])) {
                foreach ($validated['uom_conversions'] as $conv) {
                    $part->uomConversions()->create($conv);
                }
            }
        });

        return redirect()->route('parts.index')->with('success', 'Part created successfully.');
    }

    public function show(Part $part)
    {
        $fifoLayers = FifoLayer::where('part_number', $part->part_number)->get();
        $avgCost = AverageCost::where('part_number', $part->part_number)->first();
        $recentTransactions = TransactionDetail::where('part_number', $part->part_number)
            ->orderBy('voucher_date', 'desc')->take(20)->get();

        return view('parts.show', compact('part', 'fifoLayers', 'avgCost', 'recentTransactions'));
    }

    public function edit(Part $part)
    {
        return view('parts.edit', compact('part'));
    }

    public function update(PartRequest $request, Part $part)
    {
        $validated = $request->validated();

        DB::transaction(function () use ($part, $validated) {
            $part->update(collect($validated)->except('uom_conversions')->toArray());

            $part->uomConversions()->delete();
            if (!empty($validated['uom_conversions'])) {
                foreach ($validated['uom_conversions'] as $conv) {
                    $part->uomConversions()->create($conv);
                }
            }
        });

        return redirect()->route('parts.index')->with('success', 'Part updated successfully.');
    }

    public function destroy(Part $part)
    {
        $part->delete();
        return redirect()->route('parts.index')->with('success', 'Part deleted successfully.');
    }

    public function stockHistory(Part $part)
    {
        $transactions = TransactionDetail::where('part_number', $part->part_number)
            ->orderBy('voucher_date', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('parts.stock-history', compact('part', 'transactions'));
    }
}
