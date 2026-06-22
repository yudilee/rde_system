<?php

namespace App\Http\Controllers;

use App\Models\JobDelivery;
use App\Http\Requests\JobDeliveryRequest;
use App\Traits\HandlesBatchActions;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\AccountsReceivable;
use App\Models\TaxOut;
use App\Models\DocumentLink;
use App\Models\ContractJob;
use App\Models\JobOrder;

class JobDeliveryController extends Controller
{
    use HandlesBatchActions;

    protected function getModelClass(): string
    {
        return \App\Models\JobDelivery::class;
    }

    public function index(Request $request)
    {
        $search = $request->get('search');
        $sort = $request->get('sort');
        $direction = $request->get('direction');

        $query = JobDelivery::when($search, function ($q) use ($search) {
            $q->where('delivery_code', 'like', "%{$search}%")
              ->orWhere('job_number', 'like', "%{$search}%")
              ->orWhere('chassis', 'like', "%{$search}%")
              ->orWhere('police_number', 'like', "%{$search}%");
        });

        // Map sort fields to database columns
        $sortMap = [
            'delivery_number' => 'delivery_code',
            'invoice_number'  => 'invoice_code',
            'chassis_number'  => 'chassis',
            'engine_number'   => 'engineer',
            'product_number'  => 'product',
            'vehicle_type'    => 'voucher_type',
            'accounting_date' => 'acc_date',
        ];
        $dbSort = $sortMap[$sort] ?? $sort;

        $direction = in_array($direction, ['asc', 'desc']) ? $direction : 'asc';
        if ($dbSort && in_array($dbSort, ['delivery_code', 'delivery_date', 'job_number', 'invoice_code', 'contract_number', 'chassis'])) {
            $query->orderBy($dbSort, $direction);
        } else {
            $query->orderBy('id', 'desc');
        }

        if ($request->get('export') === 'csv') {
            $rows = $query->get();
            return \App\Helpers\CsvExport::stream('job_deliveries', ['Delivery#', 'Job#', 'Chassis', 'Police#', 'Vehicle'], $rows->map(fn($r) => [$r->delivery_number, $r->job_number, $r->chassis_number, $r->police_number, $r->vehicle_type]));
        }

        $jobDeliveries = $query->paginate(15);

        return view('job-deliveries.index', compact('jobDeliveries', 'search', 'sort', 'direction'));
    }

    public function create()
    {
        return view('job-deliveries.create');
    }

    public function store(JobDeliveryRequest $request)
    {
        $validated = $request->validated();
        
        $data = [
            'delivery_code' => $validated['delivery_number'] ?? null,
            'delivery_date' => $validated['delivery_date'] ?? null,
            'acc_date' => $validated['accounting_date'] ?? null,
            'contract_number' => $validated['contract_number'] ?? null,
            'job_number' => $validated['job_number'] ?? null,
            'job_type' => $validated['job_type'] ?? null,
            'job_unit' => $validated['job_unit'] ?? null,
            'voucher_type' => $validated['vehicle_type'] ?? null,
            'job_description_code' => $validated['job_description_code'] ?? null,
            'invoice_code' => $validated['invoice_number'] ?? null,
            'description' => $validated['description'] ?? null,
            'chassis' => $validated['chassis_number'] ?? null,
            'engineer' => $validated['engine_number'] ?? null,
            'product' => $validated['product_number'] ?? null,
            'police_number' => $validated['police_number'] ?? null,
        ];
        
        JobDelivery::create($data);

        return redirect()->route('job-deliveries.index')->with('success', 'Job Delivery created successfully.');
    }

    public function show(JobDelivery $jobDelivery)
    {
        return view('job-deliveries.show', compact('jobDelivery'));
    }

    public function edit(JobDelivery $jobDelivery)
    {
        return view('job-deliveries.edit', compact('jobDelivery'));
    }

    public function update(JobDeliveryRequest $request, JobDelivery $jobDelivery)
    {
        $validated = $request->validated();
        
        $data = [
            'delivery_code' => $validated['delivery_number'] ?? null,
            'delivery_date' => $validated['delivery_date'] ?? null,
            'acc_date' => $validated['accounting_date'] ?? null,
            'contract_number' => $validated['contract_number'] ?? null,
            'job_number' => $validated['job_number'] ?? null,
            'job_type' => $validated['job_type'] ?? null,
            'job_unit' => $validated['job_unit'] ?? null,
            'voucher_type' => $validated['vehicle_type'] ?? null,
            'job_description_code' => $validated['job_description_code'] ?? null,
            'invoice_code' => $validated['invoice_number'] ?? null,
            'description' => $validated['description'] ?? null,
            'chassis' => $validated['chassis_number'] ?? null,
            'engineer' => $validated['engine_number'] ?? null,
            'product' => $validated['product_number'] ?? null,
            'police_number' => $validated['police_number'] ?? null,
        ];
        
        $jobDelivery->update($data);

        return redirect()->route('job-deliveries.index')->with('success', 'Job Delivery updated successfully.');
    }

    public function destroy(JobDelivery $jobDelivery)
    {
        $jobDelivery->delete();
        return redirect()->route('job-deliveries.index')->with('success', 'Job Delivery deleted successfully.');
    }

    public function generateInvoice(JobDelivery $jobDelivery)
    {
        if ($jobDelivery->invoice_code) {
            return redirect()->back()->with('error', 'Invoice already generated for this delivery.');
        }

        // Find unit price from contract jobs
        $unitPrice = ContractJob::where('contract_number', $jobDelivery->contract_number)
            ->where('job_description_code', $jobDelivery->job_description_code)
            ->value('unit_price') ?: 0.00;

        // Generate INV-YYYYMM-XXXX number sequence
        $prefix = 'INV-' . date('Ym') . '-';
        $lastAr = AccountsReceivable::where('voucher_number', 'like', $prefix . '%')
            ->orderBy('voucher_number', 'desc')
            ->first();
        $seq = 1;
        if ($lastAr) {
            $lastSeq = (int) substr($lastAr->voucher_number, -4);
            $seq = $lastSeq + 1;
        }
        $invoiceNumber = $prefix . str_pad($seq, 4, '0', STR_PAD_LEFT);

        $taxAmount = round($unitPrice * 0.11, 2); // 11% VAT
        $totalAmount = $unitPrice + $taxAmount;

        // Find customer code from job order
        $jobOrder = JobOrder::where('job_number', $jobDelivery->job_number)->first();
        $customerCode = $jobOrder?->customer_code ?: ($jobDelivery->contract?->customer_code ?? 'CUST-GEN');

        DB::transaction(function () use ($jobDelivery, $invoiceNumber, $unitPrice, $taxAmount, $totalAmount, $customerCode, $seq) {
            // Create AccountsReceivable
            $ar = AccountsReceivable::create([
                'customer_code'     => $customerCode,
                'voucher_number'    => $invoiceNumber,
                'voucher_type'      => 'S', // Sales
                'voucher_date'      => now()->format('Y-m-d'),
                'reference_voucher' => $jobDelivery->delivery_code,
                'tax_amount'        => $taxAmount,
                'total_amount'      => $totalAmount,
                'paid_amount'       => 0,
                'paid_amount2'      => 0,
                'status'            => 'OP', // Open
                'notes'             => "Invoice for Job Delivery " . $jobDelivery->delivery_code,
            ]);

            // Create TaxOut
            TaxOut::create([
                'tax_voucher'    => 'TXO-' . date('Ym') . '-' . str_pad($seq, 4, '0', STR_PAD_LEFT),
                'tax_date'       => now()->format('Y-m-d'),
                'report_date'    => now()->format('Y-m-d'),
                'voucher_number' => $invoiceNumber,
                'voucher_date'   => now()->format('Y-m-d'),
                'tax_amount'     => $taxAmount,
                'type'           => '11', // VAT
                'status'         => 'P', // Posted
            ]);

            // Link the models via document_links
            DocumentLink::link($jobDelivery, $ar, 'source', 'Generated invoice from job delivery');

            // Update JobDelivery
            $jobDelivery->update([
                'invoice_code' => $invoiceNumber,
            ]);
        });

        return redirect()->route('job-deliveries.show', $jobDelivery)->with('success', 'Invoice ' . $invoiceNumber . ' generated successfully.');
    }
}
