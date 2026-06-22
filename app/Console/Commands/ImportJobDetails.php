<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ImportJobDetails extends Command
{
    protected $signature = 'rde:import-job-details {--truncate : Truncate table first}';
    protected $description = 'Import job details from MSTJOB1.DBF';

    public function handle()
    {
        if ($this->option('truncate')) {
            DB::table('job_details')->truncate();
            $this->info('Truncated job_details table.');
        }

        $this->info('Importing job details from MSTJOB1.DBF...');

        $output = shell_exec('python3 ' . base_path('import_dbf.py') . ' MSTJOB1 2>/dev/null');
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
                'job_number' => $data['cjobn'] ?? null,
                'job_type' => $data['cjobt'] ?? null,
                'job_unit' => $data['cjobu'] ?? 0,
                'cost0' => $data['acst0'] ?? 0,
                'cost1' => $data['acst1'] ?? 0,
                'cost2' => $data['acst2'] ?? 0,
                'cost3' => $data['acst3'] ?? 0,
                'total_cost' => $data['atcst'] ?? 0,
                'status' => $data['fstat'] ?? null,
                'status2' => $data['fstat2'] ?? null,
                'chassis' => $data['cchas'] ?? null,
                'engineer' => $data['cengn'] ?? null,
                'police_number' => $data['cpoln'] ?? null,
                'product' => $data['cprod'] ?? null,
                'received_by' => $data['crecv'] ?? null,
                'receive_date' => $data['drecv'] ?? null,
                'finish_code' => $data['cfins'] ?? null,
                'finish_date' => $data['dfins'] ?? null,
                'delivery_code' => $data['cdelv'] ?? null,
                'delivery_date' => $data['ddelv'] ?? null,
                'acc_date' => $data['dacct'] ?? null,
                'actual_date' => $data['dactl'] ?? null,
                'last_operation_date' => $data['dlopr'] ?? null,
                'last_operation_time' => $data['tlopr'] ?? null,
                'operation_code' => $data['copcd'] ?? null,
                'operation_desc' => $data['eopcd'] ?? null,
                'notes' => $data['mnote'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ];

            $count++;

            if (count($batch) >= 100) {
                DB::table('job_details')->insert($batch);
                $batch = [];
            }

            $bar->advance();
        }

        if (!empty($batch)) {
            DB::table('job_details')->insert($batch);
        }

        $bar->finish();
        $this->newLine();
        $this->info("Imported {$count} job details.");

        return 0;
    }
}
