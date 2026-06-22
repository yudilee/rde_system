<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ImportAvrg extends Command
{
    protected $signature = 'rde:import-avrg {--truncate : Truncate table first}';
    protected $description = 'Import average costs from MSTAVG.DBF';

    public function handle()
    {
        if ($this->option('truncate')) {
            DB::table('average_costs')->truncate();
            $this->info('Truncated average_costs table.');
        }

        $this->info('Importing average costs from MSTAVG.DBF...');

        $output = shell_exec('python3 ' . base_path('import_dbf.py') . ' MSTAVG 2>/dev/null');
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
                'part_number' => $data['cpart'] ?? null,
                'quantity' => $data['qty'] ?? 0,
                'unit_cost' => $data['punit'] ?? 0,
                'created_at' => now(),
                'updated_at' => now(),
            ];

            $count++;

            if (count($batch) >= 100) {
                DB::table('average_costs')->insert($batch);
                $batch = [];
            }

            $bar->advance();
        }

        if (!empty($batch)) {
            DB::table('average_costs')->insert($batch);
        }

        $bar->finish();
        $this->newLine();
        $this->info("Imported {$count} average costs.");

        return 0;
    }
}
