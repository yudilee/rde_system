<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ImportProformas extends Command
{
    protected $signature = 'rde:import-proformas {--truncate : Truncate table first}';
    protected $description = 'Import proformas from MSTPRO.DBF';

    public function handle()
    {
        if ($this->option('truncate')) {
            DB::table('proformas')->truncate();
            $this->info('Truncated proformas table.');
        }

        $this->info('Importing proformas from MSTPRO.DBF...');
        $output = shell_exec('python3 ' . base_path('import_dbf.py') . ' MSTPRO 2>/dev/null');
        $lines = array_filter(explode("\n", trim($output)));

        if (empty($lines)) {
            $this->warn('No data received from MSTPRO.DBF (may be empty).');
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
                'proforma_number' => $data['cprof'] ?? null,
                'job_description_code' => $data['cjdsc'] ?? null,
                'price_unit' => $data['cprice'] ?? null,
                'num_units' => $data['nunits'] ?? null,
                'status' => $data['cstat'] ?? null,
                'total_sparepart' => $data['ntsp'] ?? 0,
                'total_labor' => $data['ntlab'] ?? 0,
                'total_overhead' => $data['ntoh'] ?? 0,
                'total_profit' => $data['ntprof'] ?? 0,
                'grand_total' => $data['ngtot'] ?? 0,
                'job_number' => $data['cjobn'] ?? null,
                'job_type' => $data['cjobt'] ?? null,
                'description' => $data['edesc'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ];
            $count++;
            if (count($batch) >= 100) {
                DB::table('proformas')->insert($batch);
                $batch = [];
            }
            $bar->advance();
        }

        if (!empty($batch)) DB::table('proformas')->insert($batch);
        $bar->finish();
        $this->newLine();
        $this->info("Imported {$count} proformas.");
        return 0;
    }
}
