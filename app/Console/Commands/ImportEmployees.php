<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ImportEmployees extends Command
{
    protected $signature = 'rde:import-employees {--truncate : Truncate table first}';
    protected $description = 'Import employees from MSTEMP.DBF';

    public function handle()
    {
        if ($this->option('truncate')) {
            DB::table('employees')->truncate();
            $this->info('Truncated employees table.');
        }

        $this->info('Importing employees from MSTEMP.DBF...');
        $output = shell_exec('python3 ' . base_path('import_dbf.py') . ' MSTEMP 2>/dev/null');
        $lines = array_filter(explode("\n", trim($output)));

        if (empty($lines)) {
            $this->warn('No data received from MSTEMP.DBF (may be empty).');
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
                'name' => $data['ename'] ?? null,
                'job_title' => $data['ejob'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ];
            $count++;
            if (count($batch) >= 100) {
                DB::table('employees')->insert($batch);
                $batch = [];
            }
            $bar->advance();
        }

        if (!empty($batch)) DB::table('employees')->insert($batch);
        $bar->finish();
        $this->newLine();
        $this->info("Imported {$count} employees.");
        return 0;
    }
}
