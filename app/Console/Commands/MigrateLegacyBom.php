<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\BomHeader;
use App\Models\BomLine;
use App\Models\JobDescription;
use Illuminate\Support\Facades\DB;

class MigrateLegacyBom extends Command
{
    protected $signature = 'app:migrate-legacy-bom';
    protected $description = 'Migrate legacy job_materials flat table to multi-level bom_headers and bom_lines';

    public function handle()
    {
        $this->info('Starting legacy BOM migration...');

        // Retrieve distinct job codes from job_materials
        $jobCodes = DB::table('job_materials')
            ->distinct()
            ->pluck('job_description_code');

        if ($jobCodes->isEmpty()) {
            $this->warn('No materials found in job_materials table to migrate.');
            return 0;
        }

        $migratedCount = 0;

        DB::transaction(function () use ($jobCodes, &$migratedCount) {
            foreach ($jobCodes as $code) {
                // Find description
                $jobDesc = JobDescription::where('job_code', $code)->first();
                $name = $jobDesc ? $jobDesc->description : "BOM for Job " . $code;

                // Create or find BOM header
                $bomHeader = BomHeader::firstOrCreate([
                    'bom_code' => 'BOM-' . $code,
                ], [
                    'bom_name'     => $name,
                    'bom_type'     => 'manufactured',
                    'job_code'     => $code,
                    'revision'     => 1,
                    'status'       => 'active',
                    'effective_from' => now()->toDateString(),
                    'notes'        => 'Migrated from legacy job_materials flat table.',
                ]);

                // Get all materials for this job
                $materials = DB::table('job_materials')
                    ->where('job_description_code', $code)
                    ->whereNull('deleted_at')
                    ->get();

                $lineNo = 1;
                foreach ($materials as $material) {
                    // Check if line already exists to prevent duplicate runs
                    $exists = BomLine::where('bom_id', $bomHeader->id)
                        ->where('part_number', $material->part_number)
                        ->exists();

                    if (!$exists) {
                        BomLine::create([
                            'bom_id'         => $bomHeader->id,
                            'line_number'    => $lineNo++,
                            'component_type' => 'part',
                            'part_number'    => $material->part_number,
                            'description'    => $material->description,
                            'quantity'       => $material->quantity,
                            'unit'           => 'pcs', // Default fallback
                            'material_group' => $material->group_code,
                            'scrap_factor'   => 0.0000,
                            'is_optional'    => false,
                            'is_configurable'=> false,
                        ]);
                    }
                }

                $migratedCount++;
            }
        });

        $this->info("BOM migration complete! Migrated {$migratedCount} BOMs.");
        return 0;
    }
}
