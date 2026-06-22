<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ImportJobOrders extends Command
{
    protected $signature = 'rde:import-job-orders {--truncate : Truncate table first}';
    protected $description = 'Import job orders from MSTJOB.DBF';

    public function handle()
    {
        if ($this->option('truncate')) {
            DB::table('job_orders')->truncate();
            $this->info('Truncated job_orders table.');
        }

        $this->info('Importing job orders from MSTJOB.DBF...');

        $output = shell_exec('python3 ' . base_path('import_dbf.py') . ' MSTJOB 2>/dev/null');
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
                'job_date' => $data['djob'] ?? null,
                'contract_number' => $data['ccont'] ?? null,
                'units' => $data['nunit'] ?? 0,
                'job_description_code' => $data['cjobd'] ?? null,
                'notes' => $data['mdesc'] ?? null,
                'units_finished' => $data['nfins'] ?? 0,
                'finish_date' => $data['dfins'] ?? null,
                'chassis' => $data['cchas'] ?? null,
                'police_number' => $data['cpoln'] ?? null,
                'customer_code' => $data['ccust'] ?? null,
                'customer_name' => $data['ename1'] ?? null,
                'customer_address' => $data['eaddr1'] ?? null,
                'customer_city' => $data['ecity1'] ?? null,
                'customer_name2' => $data['ename2'] ?? null,
                'customer_address2' => $data['eaddr2'] ?? null,
                'customer_city2' => $data['ecity2'] ?? null,
                'sparepart_cost' => $data['asprt'] ?? 0,
                'memo' => $data['mjob'] ?? null,
                'status' => $data['fstat'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ];

            $count++;

            if (count($batch) >= 100) {
                DB::table('job_orders')->insert($batch);
                $batch = [];
            }

            $bar->advance();
        }

        if (!empty($batch)) {
            DB::table('job_orders')->insert($batch);
        }

        $bar->finish();
        $this->newLine();
        $this->info("Imported {$count} job orders.");

        return 0;
    }
}
