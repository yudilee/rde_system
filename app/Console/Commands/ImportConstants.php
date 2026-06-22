<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ImportConstants extends Command
{
    protected $signature = 'rde:import-constants {--truncate : Truncate table first}';
    protected $description = 'Import constants from RCDECONST.DBF';

    public function handle()
    {
        if ($this->option('truncate')) {
            DB::table('constants')->truncate();
            $this->info('Truncated constants table.');
        }

        $this->info('Importing constants from RCDECONST.DBF...');
        $output = shell_exec('python3 ' . base_path('import_dbf.py') . ' RDECONST 2>/dev/null');
        $lines = array_filter(explode("\n", trim($output)));

        if (empty($lines)) {
            $this->error('No data received from DBF reader.');
            return 1;
        }

        $bar = $this->output->createProgressBar(count($lines));
        $bar->start();
        $batch = [];
        $count = 0;

        foreach ($lines as $line) {
            $data = json_decode($line, true);
            if (!$data) continue;

            $batch[] = [
                'type' => $data['ctype'] ?? null,
                'code' => $data['ccode'] ?? null,
                'char_value' => $data['cconst'] ?? null,
                'numeric_value' => $data['nconst'] ?? 0,
                'date_value' => $data['dconst'] ?? null,
                'description' => $data['enote'] ?? null,
                'notes' => $data['mnote'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ];
            $count++;
            if (count($batch) >= 100) {
                DB::table('constants')->insert($batch);
                $batch = [];
            }
            $bar->advance();
        }

        if (!empty($batch)) DB::table('constants')->insert($batch);
        $bar->finish();
        $this->newLine();
        $this->info("Imported {$count} constants.");
        return 0;
    }
}
