<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ImportVisitHistory extends Command
{
    protected $signature = 'rde:import-visit-history {--truncate : Truncate table first}';
    protected $description = 'Import visit history from CSTHST.DBF';

    public function handle()
    {
        if ($this->option('truncate')) {
            DB::table('visit_history')->truncate();
            $this->info('Truncated visit_history table.');
        }

        $this->info('Importing visit history from CSTHST.DBF...');
        $output = shell_exec('python3 ' . base_path('import_dbf.py') . ' CSTHST 2>/dev/null');
        $lines = array_filter(explode("\n", trim($output)));

        if (empty($lines)) {
            $this->warn('No data received from CSTHST.DBF (may be empty).');
            return 0;
        }

        $bar = $this->output->createProgressBar(count($lines));
        $bar->start();
        $batch = [];
        $count = 0;

        foreach ($lines as $line) {
            $data = json_decode($line, true);
            if (!$data) continue;

            $visitDate = $data['dvisit'] ?? ($data['ddate'] ?? null);
            if ($visitDate && strlen($visitDate) == 8) {
                $visitDate = substr($visitDate, 0, 4) . '-' . substr($visitDate, 4, 2) . '-' . substr($visitDate, 6, 2);
            }

            $batch[] = [
                'customer_code' => $data['ccust'] ?? null,
                'sales_code' => $data['csals'] ?? null,
                'visit_date' => $visitDate,
                'visit_time' => $data['tvisit'] ?? ($data['ttime'] ?? null),
                'notes' => $data['mnote'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ];
            $count++;
            if (count($batch) >= 100) {
                DB::table('visit_history')->insert($batch);
                $batch = [];
            }
            $bar->advance();
        }

        if (!empty($batch)) DB::table('visit_history')->insert($batch);
        $bar->finish();
        $this->newLine();
        $this->info("Imported {$count} visit history records.");
        return 0;
    }
}
