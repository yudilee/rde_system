<?php

namespace App\Http\Controllers;

use App\Models\VendorPeriodBalance;
use App\Http\Requests\VendorPeriodBalanceRequest;
use App\Traits\HandlesBatchActions;
use Illuminate\Http\Request;

class VendorPeriodBalanceController extends Controller
{
    use HandlesBatchActions;

    protected function getModelClass(): string
    {
        return \App\Models\VendorPeriodBalance::class;
    }

    public function index(Request $request)
    {
        $search = $request->get('search');
        $sort = $request->get('sort');
        $direction = $request->get('direction');
        $query = VendorPeriodBalance::when($search, function ($q) use ($search) {
            $q->where('vendor_code', 'like', "%{$search}%");
        })->sort($sort, $direction);

        if ($request->get('export') === 'csv') {
            $rows = $query->get();
            return \App\Helpers\CsvExport::stream('vendor-period-balances', ['Vendor#', 'Year', 'Month', 'Balance'], $rows->map(fn($r) => [$r->vendor_code, $r->period_year, $r->period_month, $r->balance]));
        }

        $vendorPeriodBalances = $query->paginate(15);

        return view('vendor-period-balances.index', compact('vendorPeriodBalances', 'search', 'sort', 'direction'));
    }

    public function create()
    {
        return view('vendor-period-balances.create');
    }

    public function store(VendorPeriodBalanceRequest $request)
    {
        $validated = $request->validated();

        VendorPeriodBalance::create($validated);

        return redirect()->route('vendor-period-balances.index')->with('success', 'Vendor Period Balance created successfully.');
    }

    public function show(VendorPeriodBalance $vendorPeriodBalance)
    {
        return view('vendor-period-balances.show', compact('vendorPeriodBalance'));
    }

    public function edit(VendorPeriodBalance $vendorPeriodBalance)
    {
        return view('vendor-period-balances.edit', compact('vendorPeriodBalance'));
    }

    public function update(VendorPeriodBalanceRequest $request, VendorPeriodBalance $vendorPeriodBalance)
    {
        $validated = $request->validated();

        $vendorPeriodBalance->update($validated);

        return redirect()->route('vendor-period-balances.index')->with('success', 'Vendor Period Balance updated successfully.');
    }

    public function destroy(VendorPeriodBalance $vendorPeriodBalance)
    {
        $vendorPeriodBalance->delete();
        return redirect()->route('vendor-period-balances.index')->with('success', 'Vendor Period Balance deleted successfully.');
    }
}
