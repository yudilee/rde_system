<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ImportAccountsPayable extends Command
{
    protected $signature = 'rde:import-ap {--truncate : Truncate table first}';
    protected $description = 'Import accounts payable from MSTAPY.DBF';

    public function handle()
    {
        if ($this->option('truncate')) {
            DB::table('accounts_payable')->truncate();
            $this->info('Truncated accounts_payable table.');
        }

        $this->info('Importing accounts payable from MSTAPY.DBF...');
        $output = shell_exec('python3 ' . base_path('import_dbf.py') . ' MSTAPY 2>/dev/null');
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
                'vendor_code' => $data['cvncs'] ?? null,
                'voucher_number' => $data['cvchr'] ?? null,
                'voucher_date' => $data['dvchr'] ?? null,
                'reference_voucher' => $data['crfvc'] ?? null,
                'tax_amount' => $data['atax'] ?? 0,
                'total_amount' => $data['atotl'] ?? 0,
                'paid_amount' => $data['apaid'] ?? 0,
                'notes' => $data['mnote'] ?? null,
                'account1' => $data['cacc1'] ?? null,
                'account2' => $data['cacc2'] ?? null,
                'status' => $data['fstat'] ?? null,
                'last_paid_date' => $data['dlpaid'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ];
            $count++;
            if (count($batch) >= 100) {
                DB::table('accounts_payable')->insert($batch);
                $batch = [];
            }
            $bar->advance();
        }

        if (!empty($batch)) DB::table('accounts_payable')->insert($batch);
        $bar->finish();
        $this->newLine();
        $this->info("Imported {$count} accounts payable.");
        return 0;
    }
}
