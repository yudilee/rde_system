<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ImportSchedules extends Command
{
    protected $signature = 'rde:import-schedules {--truncate : Truncate table first}';
    protected $description = 'Import schedules from SCHEDULE.DBF';

    public function handle()
    {
        if ($this->option('truncate')) {
            DB::table('schedules')->truncate();
            $this->info('Truncated schedules table.');
        }

        $this->info('Importing schedules from SCHEDULE.DBF...');
        $output = shell_exec('python3 ' . base_path('import_dbf.py') . ' SCHEDULE 2>/dev/null');
        $lines = array_filter(explode("\n", trim($output)));

        if (empty($lines)) {
            $this->warn('No data received from SCHEDULE.DBF (may be empty).');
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
                'sequence_code' => $data['cseqc'] ?? null,
                'sequence_number' => $data['cseqn'] ?? 0,
                'job_number' => $data['cjobn'] ?? null,
                'job_type' => $data['cjobt'] ?? null,
                'job_unit' => $data['cjobu'] ?? 0,
                'operation_code' => $data['copcd'] ?? null,
                'work_date' => $data['dwork'] ?? null,
                'work_hours' => $data['nhrwk'] ?? 0,
                'start_time' => $data['tstrt'] ?? null,
                'stop_time' => $data['tstop'] ?? null,
                'flags' => $data['flag'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ];
            $count++;
            if (count($batch) >= 100) {
                DB::table('schedules')->insert($batch);
                $batch = [];
            }
            $bar->advance();
        }

        if (!empty($batch)) DB::table('schedules')->insert($batch);
        $bar->finish();
        $this->newLine();
        $this->info("Imported {$count} schedules.");
        return 0;
    }
}
