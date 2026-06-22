<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ImportAccountsReceivable extends Command
{
    protected $signature = 'rde:import-ar {--truncate : Truncate table first}';
    protected $description = 'Import accounts receivable from MSTARC.DBF';

    public function handle()
    {
        if ($this->option('truncate')) {
            DB::table('accounts_receivable')->truncate();
            $this->info('Truncated accounts_receivable table.');
        }

        $this->info('Importing accounts receivable from MSTARC.DBF...');
        $output = shell_exec('python3 ' . base_path('import_dbf.py') . ' MSTARC 2>/dev/null');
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
                'customer_code' => $data['cvncs'] ?? null,
                'voucher_number' => $data['cvchr'] ?? null,
                'voucher_type' => $data['cvtyp'] ?? null,
                'voucher_date' => $data['dvchr'] ?? null,
                'reference_voucher' => $data['crfvc'] ?? null,
                'tax_amount' => $data['atax'] ?? 0,
                'total_amount' => $data['atotl'] ?? 0,
                'paid_amount' => $data['apaid'] ?? 0,
                'paid_amount2' => $data['apaid2'] ?? 0,
                'status' => $data['fstat'] ?? null,
                'notes' => $data['mnote'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ];
            $count++;
            if (count($batch) >= 100) {
                DB::table('accounts_receivable')->insert($batch);
                $batch = [];
            }
            $bar->advance();
        }

        if (!empty($batch)) DB::table('accounts_receivable')->insert($batch);
        $bar->finish();
        $this->newLine();
        $this->info("Imported {$count} accounts receivable.");
        return 0;
    }
}
