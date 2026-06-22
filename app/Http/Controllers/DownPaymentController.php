<?php

namespace App\Http\Controllers;

use App\Models\DownPayment;
use App\Http\Requests\DownPaymentRequest;
use App\Traits\HandlesBatchActions;
use Illuminate\Http\Request;

class DownPaymentController extends Controller
{
    use HandlesBatchActions;

    protected function getModelClass(): string
    {
        return \App\Models\DownPayment::class;
    }

    public function index(Request $request)
    {
        $search = $request->get('search');
        $sort = $request->get('sort');
        $direction = $request->get('direction');
        $query = DownPayment::when($search, function ($q) use ($search) {
            $q->where('payment_code', 'like', "%{$search}%")
              ->orWhere('contract_number', 'like', "%{$search}%")
              ->orWhere('voucher_number', 'like', "%{$search}%");
        })->sort($sort, $direction);

        if ($request->get('export') === 'csv') {
            $rows = $query->get();
            return \App\Helpers\CsvExport::stream('down-payments', ['Payment#', 'Date', 'Contract', 'Voucher', 'Amount', 'Tax'], $rows->map(fn($r) => [$r->payment_code, $r->payment_date?->format('d/m/Y'), $r->contract_number, $r->voucher_number, $r->amount, $r->tax_amount]));
        }

        $downPayments = $query->paginate(15);

        return view('down-payments.index', compact('downPayments', 'search', 'sort', 'direction'));
    }

    public function create()
    {
        return view('down-payments.create');
    }

    public function store(DownPaymentRequest $request)
    {
        $validated = $request->validated();

        DownPayment::create($validated);

        return redirect()->route('down-payments.index')->with('success', 'Down Payment created successfully.');
    }

    public function show(DownPayment $downPayment)
    {
        return view('down-payments.show', compact('downPayment'));
    }

    public function edit(DownPayment $downPayment)
    {
        return view('down-payments.edit', compact('downPayment'));
    }

    public function update(DownPaymentRequest $request, DownPayment $downPayment)
    {
        $validated = $request->validated();

        $downPayment->update($validated);

        return redirect()->route('down-payments.index')->with('success', 'Down Payment updated successfully.');
    }

    public function destroy(DownPayment $downPayment)
    {
        $downPayment->delete();
        return redirect()->route('down-payments.index')->with('success', 'Down Payment deleted successfully.');
    }
}
