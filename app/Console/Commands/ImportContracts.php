<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ImportContracts extends Command
{
    protected $signature = 'rde:import-contracts {--truncate : Truncate tables first}';
    protected $description = 'Import contracts from MSTCONPR.DBF';

    public function handle()
    {
        if ($this->option('truncate')) {
            DB::table('contracts')->truncate();
            DB::table('contract_jobs')->truncate();
            $this->info('Truncated contracts and contract_jobs tables.');
        }

        $this->info('Importing contracts from MSTCONPR.DBF...');
        $output = shell_exec('python3 ' . base_path('import_dbf.py') . ' MSTCONPR 2>/dev/null');
        $lines = array_filter(explode("\n", trim($output)));

        if (empty($lines)) {
            $this->warn('No data received from MSTCONPR.DBF (may be empty).');
            return 0;
        }

        $bar = $this->output->createProgressBar(count($lines));
        $bar->start();

        $contractNumbers = [];
        $jobBatch = [];
        $contractCount = 0;
        $jobCount = 0;

        foreach ($lines as $line) {
            $data = json_decode($line, true);
            if (!$data) continue;

            $ccont = $data['ccont'] ?? null;
            if (!$ccont) continue;

            if (!in_array($ccont, $contractNumbers)) {
                $contractNumbers[] = $ccont;
                DB::table('contracts')->insertOrIgnore([
                    'contract_number' => $ccont,
                    'sales_amount' => 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $contractCount++;
            }

            $cjobd = $data['cjobd'] ?? null;
            $mjobd = $data['mjobd'] ?? null;
            $qunit = $data['qunit'] ?? 0;
            $punit = $data['punit'] ?? 0;

            $jobBatch[] = [
                'contract_number' => $ccont,
                'job_description_code' => $cjobd,
                'description' => $mjobd,
                'units' => $qunit,
                'unit_price' => $punit,
                'created_at' => now(),
                'updated_at' => now(),
            ];
            $jobCount++;

            if (count($jobBatch) >= 100) {
                DB::table('contract_jobs')->insert($jobBatch);
                $jobBatch = [];
            }

            $bar->advance();
        }

        if (!empty($jobBatch)) DB::table('contract_jobs')->insert($jobBatch);

        $bar->finish();
        $this->newLine();
        $this->info("Imported {$contractCount} contracts with {$jobCount} job items.");
        return 0;
    }
}
