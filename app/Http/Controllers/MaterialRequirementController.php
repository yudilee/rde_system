<?php

namespace App\Http\Controllers;

use App\Models\MaterialRequirement;
use App\Http\Requests\MaterialRequirementRequest;
use App\Traits\HandlesBatchActions;
use Illuminate\Http\Request;

class MaterialRequirementController extends Controller
{
    use HandlesBatchActions;

    protected function getModelClass(): string
    {
        return \App\Models\MaterialRequirement::class;
    }

    public function index(Request $request)
    {
        $search = $request->get('search');
        $sort = $request->get('sort');
        $direction = $request->get('direction');
        $query = MaterialRequirement::when($search, function ($q) use ($search) {
            $q->where('requisition_number', 'like', "%{$search}%")
              ->orWhere('part_number', 'like', "%{$search}%");
        })->sort($sort, $direction);

        if ($request->get('export') === 'csv') {
            $rows = $query->get();
            return \App\Helpers\CsvExport::stream('material_requirements', ['Requisition#', 'Part#', 'Quantity', 'Unit', 'Due Date'], $rows->map(fn($r) => [$r->requisition_number, $r->part_number, $r->quantity, $r->unit, $r->due_date]));
        }

        $materialRequirements = $query->paginate(15);

        return view('material-requirements.index', compact('materialRequirements', 'search', 'sort', 'direction'));
    }

    public function create()
    {
        return view('material-requirements.create');
    }

    public function store(MaterialRequirementRequest $request)
    {
        $validated = $request->validated();
        MaterialRequirement::create($validated);
        return redirect()->route('material-requirements.index')->with('success', 'Material Requirement created successfully.');
    }

    public function show(MaterialRequirement $materialRequirement)
    {
        return view('material-requirements.show', compact('materialRequirement'));
    }

    public function edit(MaterialRequirement $materialRequirement)
    {
        return view('material-requirements.edit', compact('materialRequirement'));
    }

    public function update(MaterialRequirementRequest $request, MaterialRequirement $materialRequirement)
    {
        $validated = $request->validated();
        $materialRequirement->update($validated);
        return redirect()->route('material-requirements.index')->with('success', 'Material Requirement updated successfully.');
    }

    public function destroy(MaterialRequirement $materialRequirement)
    {
        $materialRequirement->delete();
        return redirect()->route('material-requirements.index')->with('success', 'Material Requirement deleted successfully.');
    }

    public function batchCreatePr(Request $request)
    {
        $ids = $request->input('ids');
        if (is_string($ids)) {
            $ids = explode(',', $ids);
        }
        if (empty($ids)) {
            return back()->with('error', 'No material requirements selected.');
        }

        $requirements = MaterialRequirement::whereIn('id', $ids)->get();
        if ($requirements->isEmpty()) {
            return back()->with('error', 'No valid material requirements found.');
        }

        $createdPRs = [];

        \Illuminate\Support\Facades\DB::transaction(function () use ($requirements, &$createdPRs) {
            // Group by preferred vendor (fallback to generic if no vendor configured)
            $groupedRequirements = $requirements->groupBy(function ($req) {
                $part = \App\Models\Part::where('part_number', $req->part_number)->first();
                return $part->vendor1_code ?? 'GENERIC';
            });

            foreach ($groupedRequirements as $vendorCode => $group) {
                // Generate a unique voucher number
                $prefix = 'PR-' . date('Ym') . '-';
                $lastPR = \App\Models\PurchaseRequisition::where('voucher_number', 'like', $prefix . '%')
                    ->orderBy('voucher_number', 'desc')
                    ->first();
                $seq = 1;
                if ($lastPR) {
                    $lastSeq = (int) substr($lastPR->voucher_number, -4);
                    $seq = $lastSeq + 1;
                }
                $voucherNumber = $prefix . str_pad($seq, 4, '0', STR_PAD_LEFT);

                foreach ($group as $req) {
                    $part = \App\Models\Part::where('part_number', $req->part_number)->first();
                    $desc = $part ? $part->description : ($req->description ?? $req->part_number);

                    $pr = \App\Models\PurchaseRequisition::create([
                        'voucher_number'   => $voucherNumber,
                        'voucher_date'     => now(),
                        'part_number'      => $req->part_number,
                        'description'      => substr($desc, 0, 25),
                        'quantity'         => $req->quantity,
                        'quantity_ordered' => 0,
                        'status'           => 'draft',
                        'workflow_status'  => 'draft',
                        'priority'         => 0,
                        'notes'            => "Batch-created from Material Requirement.",
                    ]);

                    // Link PR to the Job Order if job_number is present
                    if ($req->job_number) {
                        $job = \App\Models\JobOrder::where('job_number', $req->job_number)->first();
                        if ($job) {
                            \App\Models\DocumentLink::link($pr, $job, 'source', 'PR created from job material requirements');
                        }
                    }

                    // Link PR to the MaterialRequirement
                    \App\Models\DocumentLink::link($pr, $req, 'reference', 'PR linked to material requirement');

                    // Update MaterialRequirement status and requisition_code
                    $req->update([
                        'requisition_code' => substr($voucherNumber, 0, 6),
                        'status' => 'ordered',
                    ]);

                    $createdPRs[$voucherNumber][] = $pr;
                }
            }
        });

        $count = count($createdPRs);
        return back()->with('success', "Successfully created {$count} Purchase Requisitions: " . implode(', ', array_keys($createdPRs)));
    }
}
