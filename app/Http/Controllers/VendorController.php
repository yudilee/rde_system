<?php

namespace App\Http\Controllers;

use App\Models\Vendor;
use App\Models\VendorPeriodBalance;
use App\Models\AccountsPayable;
use App\Http\Requests\VendorRequest;
use App\Traits\HandlesBatchActions;
use Illuminate\Http\Request;

class VendorController extends Controller
{
    use HandlesBatchActions;

    protected function getModelClass(): string
    {
        return \App\Models\Vendor::class;
    }

    public function index(Request $request)
    {
        $search = $request->get('search');
        $sort = $request->get('sort');
        $direction = $request->get('direction');
        $query = Vendor::when($search, function ($q) use ($search) {
            $q->where('vendor_code', 'like', "%{$search}%")
              ->orWhere('name', 'like', "%{$search}%")
              ->orWhere('phone', 'like', "%{$search}%");
        })->sort($sort, $direction);

        if ($request->get('export') === 'csv') {
            $rows = $query->get();
            return \App\Helpers\CsvExport::stream('vendors', ['Code', 'Name', 'Address', 'City', 'Phone', 'NPWP'], $rows->map(fn($r) => [$r->vendor_code, $r->name, $r->address, $r->city, $r->phone, $r->npwp]));
        }

        $vendors = $query->paginate(15);

        return view('vendors.index', compact('vendors', 'search', 'sort', 'direction'));
    }

    public function create()
    {
        return view('vendors.create');
    }

    public function store(VendorRequest $request)
    {
        $validated = $request->validated();

        Vendor::create($validated);

        return redirect()->route('vendors.index')->with('success', 'Vendor created successfully.');
    }

    public function show(Vendor $vendor)
    {
        $periodBalances = VendorPeriodBalance::where('vendor_code', $vendor->vendor_code)
            ->orderBy('period_year', 'desc')
            ->orderBy('period_month', 'desc')
            ->get();
        $apList = AccountsPayable::where('vendor_code', $vendor->vendor_code)
            ->orderBy('voucher_date', 'desc')->paginate(15);

        return view('vendors.show', compact('vendor', 'periodBalances', 'apList'));
    }

    public function edit(Vendor $vendor)
    {
        return view('vendors.edit', compact('vendor'));
    }

    public function update(VendorRequest $request, Vendor $vendor)
    {
        $validated = $request->validated();

        $vendor->update($validated);

        return redirect()->route('vendors.index')->with('success', 'Vendor updated successfully.');
    }

    public function destroy(Vendor $vendor)
    {
        $vendor->delete();
        return redirect()->route('vendors.index')->with('success', 'Vendor deleted successfully.');
    }
}
