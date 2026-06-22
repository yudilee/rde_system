<?php

namespace App\Services;

use App\Models\JobOrder;
use App\Models\BomHeader;
use App\Models\BomLine;
use App\Models\MaterialRequirement;
use App\Models\StockReservation;
use App\Models\Part;
use App\Models\DocumentLink;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class BomExplosionService
{
    /**
     * Explode the BOM for a Job Order and generate Material Requirements.
     */
    public function explode(JobOrder $job): void
    {
        // 1. Find the active BOM for the job's description code
        $bom = BomHeader::where('job_code', $job->job_description_code)
            ->where('status', 'active')
            ->first();

        if (!$bom) {
            // Fallback to searching by code
            $bom = BomHeader::where('bom_code', $job->job_description_code)
                ->where('status', 'active')
                ->first();
        }

        if (!$bom) {
            throw new \RuntimeException("No active BOM found for job description code: {$job->job_description_code}");
        }

        // Link Job Order to the BOM Header
        DocumentLink::link($bom, $job, 'reference', 'BOM used for Job Order');

        DB::transaction(function () use ($job, $bom) {
            // Delete any existing requirements and reservations for this job to avoid duplicates if re-exploding
            MaterialRequirement::where('job_number', $job->job_number)->delete();
            
            // Release reserved stock first
            StockReservation::where('job_number', $job->job_number)->delete();

            // Total units/vehicles to produce
            $units = $job->units > 0 ? $job->units : 1;

            // Explode each unit separately so we can track issues/stages per physical unit
            for ($unitNo = 1; $unitNo <= $units; $unitNo++) {
                $requirements = [];
                $this->explodeNode($bom, 1.0, $requirements);

                foreach ($requirements as $req) {
                    $partNo = $req['part_number'];
                    $qtyNeeded = $req['quantity'];
                    $stageCode = $req['stage_code'];

                    // Retrieve part
                    $part = Part::where('part_number', $partNo)->first();
                    $desc = $part ? $part->description : $req['description'];

                    // Check stock availability (calculating dynamically)
                    $stockQty = $part ? $part->stock_qty : 0;
                    $reservedQty = StockReservation::where('part_number', $partNo)
                        ->where('status', 'reserved')
                        ->sum(DB::raw('quantity_reserved - quantity_issued'));
                        
                    $availableQty = $stockQty - $reservedQty;
                    if ($availableQty < 0) {
                        $availableQty = 0;
                    }

                    $qtyToReserve = min($qtyNeeded, $availableQty);
                    $qtyShort = $qtyNeeded - $qtyToReserve;

                    // Create Material Requirement
                    $mr = MaterialRequirement::create([
                        'job_number'        => $job->job_number,
                        'job_type'          => $job->job_type,
                        'job_unit'          => $unitNo,
                        'part_number'       => $partNo,
                        'quantity'          => $qtyNeeded,
                        'uom'               => $req['uom'] ?? ($part ? $part->unit : null),
                        'conversion_factor' => 1.0000,
                        'stock_qty'         => $qtyNeeded,
                        'request_group'     => substr($req['material_group'] ?? '', 0, 2),
                        'request_sequence'  => substr($stageCode ?? '', 0, 3),
                        'requisition_date'  => Carbon::now(),
                        'status'            => $qtyShort > 0 ? 'S' : 'A', // 'S' for short, 'A' for available
                        'notes'             => $qtyShort > 0 ? "Short by " . number_format($qtyShort, 2) : "Fully allocated",
                    ]);

                    // If we reserved some stock, create StockReservation
                    if ($qtyToReserve > 0) {
                        StockReservation::create([
                            'part_number'       => $partNo,
                            'job_number'        => $job->job_number,
                            'job_unit'          => $unitNo,
                            'quantity_reserved' => $qtyToReserve,
                            'quantity_issued'   => 0,
                            'status'            => 'reserved',
                            'reserved_at'       => Carbon::now(),
                        ]);
                    }
                }
            }
        });
    }

    /**
     * Recursively explode a BOM node.
     */
    protected function explodeNode(BomHeader $bom, float $multiplier, array &$requirements): void
    {
        foreach ($bom->bomLines as $line) {
            $lineQty = $line->quantity * (1 + $line->scrap_factor) * $multiplier;

            if ($line->component_type === 'part') {
                $partNo = $line->part_number;
                $part = Part::where('part_number', $partNo)->first();
                $baseUom = $part ? $part->unit : $line->unit;

                // Multiply by the conversion factor to get base UOM stock quantity
                $conversionFactor = $line->conversion_factor ?? 1.0000;
                $lineStockQty = $lineQty * $conversionFactor;

                if (!isset($requirements[$partNo])) {
                    $requirements[$partNo] = [
                        'part_number'    => $partNo,
                        'description'    => $line->description,
                        'quantity'       => 0.0,
                        'uom'            => $baseUom,
                        'conversion_factor' => 1.0000,
                        'stock_qty'      => 0.0,
                        'stage_code'     => $line->stage_code,
                        'material_group' => $line->material_group,
                    ];
                }
                $requirements[$partNo]['quantity'] += $lineStockQty;
                $requirements[$partNo]['stock_qty'] += $lineStockQty;
            } elseif ($line->component_type === 'sub_bom' && $line->child_bom_id) {
                $childBom = BomHeader::find($line->child_bom_id);
                if ($childBom) {
                    $this->explodeNode($childBom, $lineQty, $requirements);
                }
            } elseif ($line->component_type === 'phantom' && $line->child_bom_id) {
                $childBom = BomHeader::find($line->child_bom_id);
                if ($childBom) {
                    $this->explodeNode($childBom, $lineQty, $requirements);
                }
            }
        }
    }
}
