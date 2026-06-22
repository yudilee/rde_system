<?php

namespace App\Services;

use App\Models\JobOrder;
use App\Models\MaterialRequirement;
use App\Models\PurchaseRequisition;
use App\Models\Part;
use App\Models\DocumentLink;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ProcurementPlanningService
{
    /**
     * Plan procurement for shortages on a Job Order.
     * Groups shortages by preferred vendor and creates draft Purchase Requisitions.
     */
    public function planProcurement(JobOrder $job): array
    {
        $shortages = MaterialRequirement::where('job_number', $job->job_number)
            ->where('status', 'S')
            ->get();

        if ($shortages->isEmpty()) {
            return [
                'success' => true,
                'message' => 'No shortages found for Job Order #' . $job->job_number,
                'requisitions_created' => 0,
            ];
        }

        $createdPRs = [];

        DB::transaction(function () use ($job, $shortages, &$createdPRs) {
            // Group by preferred vendor (fallback to generic if no vendor configured)
            $groupedShortages = $shortages->groupBy(function ($shortage) {
                $part = Part::where('part_number', $shortage->part_number)->first();
                return $part->vendor1_code ?? 'GENERIC';
            });

            foreach ($groupedShortages as $vendorCode => $vendorShortages) {
                // Generate a unique voucher number
                // Standard format: PR-YYYYMM-XXXX
                $prefix = 'PR-' . date('Ym') . '-';
                $lastPR = PurchaseRequisition::where('voucher_number', 'like', $prefix . '%')
                    ->orderBy('voucher_number', 'desc')
                    ->first();
                $seq = 1;
                if ($lastPR) {
                    $lastSeq = (int) substr($lastPR->voucher_number, -4);
                    $seq = $lastSeq + 1;
                }
                $voucherNumber = $prefix . str_pad($seq, 4, '0', STR_PAD_LEFT);

                foreach ($vendorShortages as $shortage) {
                    $pr = PurchaseRequisition::create([
                        'voucher_number'   => $voucherNumber,
                        'voucher_date'     => Carbon::now(),
                        'part_number'      => $shortage->part_number,
                        'description'      => $shortage->description,
                        'quantity'         => $shortage->quantity,
                        'quantity_ordered' => 0,
                        'status'           => 'draft',
                        'workflow_status'  => 'draft',
                        'priority'         => 'Medium',
                        'notes'            => "Auto-created from Job Order #{$job->job_number} unit #{$shortage->job_unit} shortages.",
                    ]);

                    // Link PR to the Job Order
                    DocumentLink::link($pr, $job, 'source', 'Auto-created PR for job order shortages');
                    // Link PR to the MaterialRequirement
                    DocumentLink::link($pr, $shortage, 'reference', 'PR linked to material requirement shortage');

                    // Update MaterialRequirement status to 'ordered' or similar (let's keep it 'S' but add requisition link)
                    $shortage->update([
                        'requisition_code' => substr($voucherNumber, 0, 6),
                    ]);

                    $createdPRs[$voucherNumber][] = $pr;
                }
            }
        });

        return [
            'success' => true,
            'message' => 'Procurement plan generated successfully.',
            'requisitions_created' => count($createdPRs),
            'voucher_numbers' => array_keys($createdPRs),
        ];
    }
}
