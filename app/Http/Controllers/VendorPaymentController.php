<?php

namespace App\Http\Controllers;

use App\Models\VendorPayment;
use App\Http\Requests\VendorPaymentRequest;
use App\Traits\HandlesBatchActions;
use Illuminate\Http\Request;

class VendorPaymentController extends Controller
{
    use HandlesBatchActions;

    protected function getModelClass(): string
    {
        return \App\Models\VendorPayment::class;
    }

    public function index(Request $request)
    {
        $search = $request->get('search');
        $sort = $request->get('sort');
        $direction = $request->get('direction');
        $query = VendorPayment::when($search, function ($q) use ($search) {
            $q->where('voucher_number', 'like', "%{$search}%")
              ->orWhere('vendor_code', 'like', "%{$search}%")
              ->orWhere('payment_code', 'like', "%{$search}%");
        })->sort($sort, $direction);

        if ($request->get('export') === 'csv') {
            $rows = $query->get();
            return \App\Helpers\CsvExport::stream('vendor-payments', ['Voucher#', 'Payment#', 'Date', 'Vendor', 'Amount'], $rows->map(fn($r) => [$r->voucher_number, $r->payment_code, $r->payment_date?->format('d/m/Y'), $r->vendor_code, $r->amount]));
        }

        $vendorPayments = $query->paginate(15);

        return view('vendor-payments.index', compact('vendorPayments', 'search', 'sort', 'direction'));
    }

    public function create()
    {
        return view('vendor-payments.create');
    }

    public function store(VendorPaymentRequest $request)
    {
        $validated = $request->validated();

        VendorPayment::create($validated);

        return redirect()->route('vendor-payments.index')->with('success', 'Vendor Payment created successfully.');
    }

    public function show(VendorPayment $vendorPayment)
    {
        return view('vendor-payments.show', compact('vendorPayment'));
    }

    public function edit(VendorPayment $vendorPayment)
    {
        return view('vendor-payments.edit', compact('vendorPayment'));
    }

    public function update(VendorPaymentRequest $request, VendorPayment $vendorPayment)
    {
        $validated = $request->validated();

        $vendorPayment->update($validated);

        return redirect()->route('vendor-payments.index')->with('success', 'Vendor Payment updated successfully.');
    }

    public function destroy(VendorPayment $vendorPayment)
    {
        $vendorPayment->delete();
        return redirect()->route('vendor-payments.index')->with('success', 'Vendor Payment deleted successfully.');
    }
}
