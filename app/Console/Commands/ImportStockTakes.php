<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ImportStockTakes extends Command
{
    protected $signature = 'rde:import-stock-takes {--truncate : Truncate tables first}';
    protected $description = 'Import stock takes from STKTAK.DBF and STKTAK1.DBF';

    public function handle()
    {
        if ($this->option('truncate')) {
            DB::table('stock_takes')->truncate();
            DB::table('stock_differences')->truncate();
            $this->info('Truncated stock_takes and stock_differences tables.');
        }

        $this->info('Importing stock takes from STKTAK.DBF...');
        $output = shell_exec('python3 ' . base_path('import_dbf.py') . ' STKTAK 2>/dev/null');
        $lines = array_filter(explode("\n", trim($output)));

        if (!empty($lines)) {
            $bar = $this->output->createProgressBar(count($lines));
            $bar->start();
            $batch = [];
            $count = 0;
            foreach ($lines as $line) {
                $data = json_decode($line, true);
                if (!$data) continue;
                $batch[] = [
                    'part_number' => $data['cpart'] ?? null,
                    'system_qty' => $data['qstok'] ?? 0,
                    'physical_qty' => $data['qphys'] ?? 0,
                    'stock_date' => $data['dstok'] ?? null,
                    'stock_time' => $data['tstok'] ?? null,
                    'current_date' => $data['dcurr'] ?? null,
                    'adjust_date' => $data['dajst'] ?? null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
                $count++;
                if (count($batch) >= 100) {
                    DB::table('stock_takes')->insert($batch);
                    $batch = [];
                }
                $bar->advance();
            }
            if (!empty($batch)) DB::table('stock_takes')->insert($batch);
            $bar->finish();
            $this->newLine();
            $this->info("Imported {$count} stock takes.");
        }

        $this->info('Importing stock differences from STKTAK1.DBF...');
        $output = shell_exec('python3 ' . base_path('import_dbf.py') . ' STKTAK1 2>/dev/null');
        $lines = array_filter(explode("\n", trim($output)));

        if (!empty($lines)) {
            $bar = $this->output->createProgressBar(count($lines));
            $bar->start();
            $batch = [];
            $count = 0;
            foreach ($lines as $line) {
                $data = json_decode($line, true);
                if (!$data) continue;
                $batch[] = [
                    'part_number' => $data['cpart'] ?? null,
                    'system_qty' => $data['qstok'] ?? 0,
                    'physical_qty' => $data['qphys'] ?? 0,
                    'stock_date' => $data['dstok'] ?? null,
                    'stock_time' => $data['tstok'] ?? null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
                $count++;
                if (count($batch) >= 100) {
                    DB::table('stock_differences')->insert($batch);
                    $batch = [];
                }
                $bar->advance();
            }
            if (!empty($batch)) DB::table('stock_differences')->insert($batch);
            $bar->finish();
            $this->newLine();
            $this->info("Imported {$count} stock differences.");
        }

        return 0;
    }
}
