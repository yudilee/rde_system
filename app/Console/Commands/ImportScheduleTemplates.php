<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ImportScheduleTemplates extends Command
{
    protected $signature = 'rde:import-schedule-templates {--truncate : Truncate table first}';
    protected $description = 'Import schedule templates from SCHDTEMP.DBF';

    public function handle()
    {
        if ($this->option('truncate')) {
            DB::table('schedule_templates')->truncate();
            $this->info('Truncated schedule_templates table.');
        }

        $this->info('Importing schedule templates from SCHDTEMP.DBF...');
        $output = shell_exec('python3 ' . base_path('import_dbf.py') . ' SCHDTEMP 2>/dev/null');
        $lines = array_filter(explode("\n", trim($output)));

        if (empty($lines)) {
            $this->warn('No data received from SCHDTEMP.DBF (may be empty).');
            return 0;
        }

        $bar = $this->output->createProgressBar(count($lines));
        $bar->start();
        $batch = [];
        $count = 0;

        foreach ($lines as $line) {
            $data = json_decode($line, true);
            if (!$data) continue;

            $workDate = $data['dwork'] ?? null;
            if ($workDate && strlen($workDate) == 8) {
                $workDate = substr($workDate, 0, 4) . '-' . substr($workDate, 4, 2) . '-' . substr($workDate, 6, 2);
            }

            $batch[] = [
                'sequence_code' => $data['cseq'] ?? null,
                'sequence_number' => $data['nseq'] ?? null,
                'job_number' => $data['cjobn'] ?? null,
                'job_type' => $data['cjobt'] ?? null,
                'job_unit' => $data['njobu'] ?? null,
                'operation_code' => $data['copcd'] ?? null,
                'work_date' => $workDate,
                'work_hours' => $data['nhrwk'] ?? 0,
                'start_time' => $data['tstrt'] ?? null,
                'stop_time' => $data['tstop'] ?? null,
                'status' => $data['cstat'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ];
            $count++;
            if (count($batch) >= 100) {
                DB::table('schedule_templates')->insert($batch);
                $batch = [];
            }
            $bar->advance();
        }

        if (!empty($batch)) DB::table('schedule_templates')->insert($batch);
        $bar->finish();
        $this->newLine();
        $this->info("Imported {$count} schedule templates.");
        return 0;
    }
}
