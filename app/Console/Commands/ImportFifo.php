<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ImportFifo extends Command
{
    protected $signature = 'rde:import-fifo {--truncate : Truncate table first}';
    protected $description = 'Import FIFO layers from MSTFIF.DBF';

    public function handle()
    {
        if ($this->option('truncate')) {
            DB::table('fifo_layers')->truncate();
            $this->info('Truncated fifo_layers table.');
        }

        $this->info('Importing FIFO layers from MSTFIF.DBF...');

        $output = shell_exec('python3 ' . base_path('import_dbf.py') . ' MSTFIF 2>/dev/null');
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
                'unit_cost' => $data['pfifo'] ?? 0,
                'total_cost' => $data['afifo'] ?? 0,
                'created_at' => now(),
                'updated_at' => now(),
            ];

            $count++;

            if (count($batch) >= 100) {
                DB::table('fifo_layers')->insert($batch);
                $batch = [];
            }

            $bar->advance();
        }

        if (!empty($batch)) {
            DB::table('fifo_layers')->insert($batch);
        }

        $bar->finish();
        $this->newLine();
        $this->info("Imported {$count} FIFO layers.");

        return 0;
    }
}
