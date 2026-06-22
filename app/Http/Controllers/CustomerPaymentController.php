<?php

namespace App\Http\Controllers;

use App\Models\CustomerPayment;
use App\Http\Requests\CustomerPaymentRequest;
use App\Traits\HandlesBatchActions;
use Illuminate\Http\Request;

class CustomerPaymentController extends Controller
{
    use HandlesBatchActions;

    protected function getModelClass(): string
    {
        return \App\Models\CustomerPayment::class;
    }

    public function index(Request $request)
    {
        $search = $request->get('search');
        $sort = $request->get('sort');
        $direction = $request->get('direction');
        $query = CustomerPayment::when($search, function ($q) use ($search) {
            $q->where('payment_code', 'like', "%{$search}%")
              ->orWhere('customer_code', 'like', "%{$search}%")
              ->orWhere('voucher_number', 'like', "%{$search}%");
        })->sort($sort, $direction);

        if ($request->get('export') === 'csv') {
            $rows = $query->get();
            return \App\Helpers\CsvExport::stream('customer-payments', ['Payment#', 'Date', 'Customer', 'Voucher', 'Amount', 'Status'], $rows->map(fn($r) => [$r->payment_code, $r->payment_date?->format('d/m/Y'), $r->customer_code, $r->voucher_number, $r->amount, $r->status]));
        }

        $customerPayments = $query->paginate(15);

        return view('customer-payments.index', compact('customerPayments', 'search', 'sort', 'direction'));
    }

    public function create()
    {
        return view('customer-payments.create');
    }

    public function store(CustomerPaymentRequest $request)
    {
        $validated = $request->validated();

        CustomerPayment::create($validated);

        return redirect()->route('customer-payments.index')->with('success', 'Customer Payment created successfully.');
    }

    public function show(CustomerPayment $customerPayment)
    {
        return view('customer-payments.show', compact('customerPayment'));
    }

    public function edit(CustomerPayment $customerPayment)
    {
        return view('customer-payments.edit', compact('customerPayment'));
    }

    public function update(CustomerPaymentRequest $request, CustomerPayment $customerPayment)
    {
        $validated = $request->validated();

        $customerPayment->update($validated);

        return redirect()->route('customer-payments.index')->with('success', 'Customer Payment updated successfully.');
    }

    public function destroy(CustomerPayment $customerPayment)
    {
        $customerPayment->delete();
        return redirect()->route('customer-payments.index')->with('success', 'Customer Payment deleted successfully.');
    }
}
