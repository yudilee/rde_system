<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ImportScheduleEmployees extends Command
{
    protected $signature = 'rde:import-schedule-employees {--truncate : Truncate table first}';
    protected $description = 'Import schedule employees from SCHDEMPL.DBF';

    public function handle()
    {
        if ($this->option('truncate')) {
            DB::table('schedule_employees')->truncate();
            $this->info('Truncated schedule_employees table.');
        }

        $this->info('Importing schedule employees from SCHDEMPL.DBF...');
        $output = shell_exec('python3 ' . base_path('import_dbf.py') . ' SCHDEMPL 2>/dev/null');
        $lines = array_filter(explode("\n", trim($output)));

        if (empty($lines)) {
            $this->warn('No data received from SCHDEMPL.DBF (may be empty).');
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
                'sequence_code' => $data['cseq'] ?? null,
                'sequence_number' => $data['nseq'] ?? null,
                'employee_code' => $data['cempl'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ];
            $count++;
            if (count($batch) >= 100) {
                DB::table('schedule_employees')->insert($batch);
                $batch = [];
            }
            $bar->advance();
        }

        if (!empty($batch)) DB::table('schedule_employees')->insert($batch);
        $bar->finish();
        $this->newLine();
        $this->info("Imported {$count} schedule employees.");
        return 0;
    }
}
