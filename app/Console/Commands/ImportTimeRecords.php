<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ImportTimeRecords extends Command
{
    protected $signature = 'rde:import-time-records {--truncate : Truncate table first}';
    protected $description = 'Import time records from TIMREC.DBF';

    public function handle()
    {
        if ($this->option('truncate')) {
            DB::table('time_records')->truncate();
            $this->info('Truncated time_records table.');
        }

        $this->info('Importing time records from TIMREC.DBF...');
        $output = shell_exec('python3 ' . base_path('import_dbf.py') . ' TIMREC 2>/dev/null');
        $lines = array_filter(explode("\n", trim($output)));

        if (empty($lines)) {
            $this->warn('No data received from TIMREC.DBF (may be empty).');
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
                'employee_code' => $data['cempl'] ?? null,
                'job_number' => $data['cjobn'] ?? null,
                'job_type' => $data['cjobt'] ?? null,
                'job_unit' => $data['cjobu'] ?? 0,
                'operation_code' => $data['copcd'] ?? null,
                'operation_desc' => $data['eopcd'] ?? null,
                'work_date' => $data['dwork'] ?? null,
                'start_time' => $data['tstrt'] ?? null,
                'stop_time' => $data['tstop'] ?? null,
                'work_hours' => $data['nhrwk'] ?? 0,
                'created_at' => now(),
                'updated_at' => now(),
            ];
            $count++;
            if (count($batch) >= 100) {
                DB::table('time_records')->insert($batch);
                $batch = [];
            }
            $bar->advance();
        }

        if (!empty($batch)) DB::table('time_records')->insert($batch);
        $bar->finish();
        $this->newLine();
        $this->info("Imported {$count} time records.");
        return 0;
    }
}
