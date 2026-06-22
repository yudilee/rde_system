<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ImportMaterialGroups extends Command
{
    protected $signature = 'rde:import-material-groups {--truncate : Truncate table first}';
    protected $description = 'Import material groups from MSTGRP.DBF';

    public function handle()
    {
        if ($this->option('truncate')) {
            DB::table('material_groups')->truncate();
            $this->info('Truncated material_groups table.');
        }

        $this->info('Importing material groups from MSTGRP.DBF...');
        $output = shell_exec('python3 ' . base_path('import_dbf.py') . ' MSTGRP 2>/dev/null');
        $lines = array_filter(explode("\n", trim($output)));

        if (empty($lines)) {
            $this->warn('No data received from MSTGRP.DBF (may be empty).');
            return 0;
        }

        $bar = $this->output->createProgressBar(count($lines));
        $bar->start();
        $batch = [];
        $count = 0;

        foreach ($lines as $line) {
            $data = json_decode($line, true);
            if (!$data) continue;

            $batch[] = [
                'part_number' => $data['cpart'] ?? null,
                'group_name' => $data['egrup'] ?? null,
                'notes' => $data['mnote'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ];
            $count++;
            if (count($batch) >= 100) {
                DB::table('material_groups')->insert($batch);
                $batch = [];
            }
            $bar->advance();
        }

        if (!empty($batch)) DB::table('material_groups')->insert($batch);
        $bar->finish();
        $this->newLine();
        $this->info("Imported {$count} material groups.");
        return 0;
    }
}
