<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ImportTimeHindrances extends Command
{
    protected $signature = 'rde:import-time-hindrances {--truncate : Truncate table first}';
    protected $description = 'Import time hindrances from TIMHIN.DBF';

    public function handle()
    {
        if ($this->option('truncate')) {
            DB::table('time_hindrances')->truncate();
            $this->info('Truncated time_hindrances table.');
        }

        $this->info('Importing time hindrances from TIMHIN.DBF...');
        $output = shell_exec('python3 ' . base_path('import_dbf.py') . ' TIMHIN 2>/dev/null');
        $lines = array_filter(explode("\n", trim($output)));

        if (empty($lines)) {
            $this->warn('No data received from TIMHIN.DBF (may be empty).');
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
                'job_number' => $data['cjobn'] ?? null,
                'job_type' => $data['cjobt'] ?? null,
                'job_unit' => $data['njobu'] ?? null,
                'hindrance_code' => $data['chinc'] ?? null,
                'hindrance_description' => $data['ehinc'] ?? null,
                'work_date' => $workDate,
                'start_time' => $data['tstrt'] ?? null,
                'stop_time' => $data['tstop'] ?? null,
                'work_hours' => $data['nhrwk'] ?? 0,
                'created_at' => now(),
                'updated_at' => now(),
            ];
            $count++;
            if (count($batch) >= 100) {
                DB::table('time_hindrances')->insert($batch);
                $batch = [];
            }
            $bar->advance();
        }

        if (!empty($batch)) DB::table('time_hindrances')->insert($batch);
        $bar->finish();
        $this->newLine();
        $this->info("Imported {$count} time hindrances.");
        return 0;
    }
}
