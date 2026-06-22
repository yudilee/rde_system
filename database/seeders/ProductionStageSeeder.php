<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ProductionStage;
use App\Models\ProductionStageTransition;
use App\Models\StageChecklist;
use Illuminate\Support\Facades\DB;

class ProductionStageSeeder extends Seeder
{
    public function run(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            DB::statement('PRAGMA foreign_keys = OFF;');
        } else {
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        }
        
        StageChecklist::truncate();
        ProductionStageTransition::truncate();
        ProductionStage::truncate();
        
        if (DB::getDriverName() === 'sqlite') {
            DB::statement('PRAGMA foreign_keys = ON;');
        } else {
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }

        // 1. Seed stages
        $stages = [
            'CHASSIS_IN' => ProductionStage::create([
                'code'         => 'CHASSIS_IN',
                'name'         => 'Chassis In',
                'sequence'     => 1,
                'color'        => '#3B82F6', // Blue
                'department'   => 'Receiving',
                'is_start'     => true,
                'is_terminal'  => false,
                'stage_type'   => 'in_progress',
                'planned_days' => 3,
            ]),
            'FABRICATION' => ProductionStage::create([
                'code'         => 'FABRICATION',
                'name'         => 'Fabrication',
                'sequence'     => 2,
                'color'        => '#F59E0B', // Amber
                'department'   => 'Metal Shop',
                'is_start'     => false,
                'is_terminal'  => false,
                'stage_type'   => 'in_progress',
                'planned_days' => 14,
            ]),
            'PAINT' => ProductionStage::create([
                'code'         => 'PAINT',
                'name'         => 'Painting',
                'sequence'     => 3,
                'color'        => '#10B981', // Green
                'department'   => 'Paint Shop',
                'is_start'     => false,
                'is_terminal'  => false,
                'stage_type'   => 'in_progress',
                'planned_days' => 5,
            ]),
            'ELECTRICAL' => ProductionStage::create([
                'code'         => 'ELECTRICAL',
                'name'         => 'Electrical',
                'sequence'     => 4,
                'color'        => '#6366F1', // Indigo
                'department'   => 'Wiring Shop',
                'is_start'     => false,
                'is_terminal'  => false,
                'stage_type'   => 'in_progress',
                'planned_days' => 4,
            ]),
            'INTERIOR' => ProductionStage::create([
                'code'         => 'INTERIOR',
                'name'         => 'Interior Upholstery',
                'sequence'     => 5,
                'color'        => '#8B5CF6', // Purple
                'department'   => 'Upholstery',
                'is_start'     => false,
                'is_terminal'  => false,
                'stage_type'   => 'in_progress',
                'planned_days' => 7,
            ]),
            'QC' => ProductionStage::create([
                'code'         => 'QC',
                'name'         => 'Quality Control',
                'sequence'     => 6,
                'color'        => '#EF4444', // Red
                'department'   => 'QC & Audit',
                'is_start'     => false,
                'is_terminal'  => false,
                'stage_type'   => 'qc',
                'planned_days' => 2,
            ]),
            'READY' => ProductionStage::create([
                'code'         => 'READY',
                'name'         => 'Ready / Finished',
                'sequence'     => 7,
                'color'        => '#14B8A6', // Teal
                'department'   => 'Delivery Yard',
                'is_start'     => false,
                'is_terminal'  => false,
                'stage_type'   => 'completed',
                'planned_days' => 0,
            ]),
            'DELIVERED' => ProductionStage::create([
                'code'         => 'DELIVERED',
                'name'         => 'Delivered',
                'sequence'     => 8,
                'color'        => '#6B7280', // Gray
                'department'   => 'Logistics',
                'is_start'     => false,
                'is_terminal'  => true,
                'stage_type'   => 'completed',
                'planned_days' => 0,
            ]),
        ];

        // 2. Seed transitions
        $transitions = [
            ProductionStageTransition::create([
                'from_stage_id' => $stages['CHASSIS_IN']->id,
                'to_stage_id'   => $stages['FABRICATION']->id,
                'transition_name'=> 'Start Fabrication',
            ]),
            ProductionStageTransition::create([
                'from_stage_id' => $stages['FABRICATION']->id,
                'to_stage_id'   => $stages['PAINT']->id,
                'transition_name'=> 'Send to Painting',
            ]),
            ProductionStageTransition::create([
                'from_stage_id' => $stages['PAINT']->id,
                'to_stage_id'   => $stages['ELECTRICAL']->id,
                'transition_name'=> 'Begin Electrical Work',
            ]),
            ProductionStageTransition::create([
                'from_stage_id' => $stages['ELECTRICAL']->id,
                'to_stage_id'   => $stages['INTERIOR']->id,
                'transition_name'=> 'Start Interior Upholstery',
            ]),
            ProductionStageTransition::create([
                'from_stage_id' => $stages['INTERIOR']->id,
                'to_stage_id'   => $stages['QC']->id,
                'transition_name'=> 'Submit for Inspection',
            ]),
            
            // QC Transitions
            $qcPass = ProductionStageTransition::create([
                'from_stage_id' => $stages['QC']->id,
                'to_stage_id'   => $stages['READY']->id,
                'transition_name'=> 'QC Pass',
                'requires_checklist' => true,
            ]),
            ProductionStageTransition::create([
                'from_stage_id' => $stages['QC']->id,
                'to_stage_id'   => $stages['FABRICATION']->id,
                'transition_name'=> 'QC Fail (Redo Fabrication)',
                'required_role'  => 'supervisor',
            ]),

            // Ready to Delivered
            ProductionStageTransition::create([
                'from_stage_id' => $stages['READY']->id,
                'to_stage_id'   => $stages['DELIVERED']->id,
                'transition_name'=> 'Mark Delivered',
            ]),
        ];

        // 3. Seed checklists
        $checklists = [
            StageChecklist::create([
                'transition_id' => $qcPass->id,
                'item_text'     => 'Body panels alignment and welding inspection completed',
                'is_mandatory'  => true,
                'sequence'      => 1,
            ]),
            StageChecklist::create([
                'transition_id' => $qcPass->id,
                'item_text'     => 'High-pressure water leakage test passed',
                'is_mandatory'  => true,
                'sequence'      => 2,
            ]),
            StageChecklist::create([
                'transition_id' => $qcPass->id,
                'item_text'     => 'Electrical routing & 12V auxiliary testing verified',
                'is_mandatory'  => true,
                'sequence'      => 3,
            ]),
            StageChecklist::create([
                'transition_id' => $qcPass->id,
                'item_text'     => 'Interior panels, wood trim & premium seats aligned',
                'is_mandatory'  => true,
                'sequence'      => 4,
            ]),
            StageChecklist::create([
                'transition_id' => $qcPass->id,
                'item_text'     => '10km test drive completed',
                'is_mandatory'  => false,
                'sequence'      => 5,
            ]),
        ];
    }
}
