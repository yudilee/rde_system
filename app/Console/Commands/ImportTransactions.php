<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ImportTransactions extends Command
{
    protected $signature = 'rde:import-transactions {--truncate : Truncate table first}';
    protected $description = 'Import transaction details from TRNPRD.DBF';

    public function handle()
    {
        if ($this->option('truncate')) {
            DB::table('transaction_details')->truncate();
            $this->info('Truncated transaction_details table.');
        }

        $this->info('Importing transaction details from TRNPRD.DBF...');

        $output = shell_exec('python3 ' . base_path('import_dbf.py') . ' TRNPRD 2>/dev/null');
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
                'transaction_type1' => $data['ctrn1'] ?? null,
                'transaction_type2' => $data['ctrn2'] ?? null,
                'voucher_number' => $data['cvchr'] ?? null,
                'voucher_date' => $data['dvchr'] ?? null,
                'reference_voucher' => $data['crfvc'] ?? null,
                'part_number' => $data['cpart'] ?? null,
                'description' => $data['edesc'] ?? null,
                'job_number' => $data['cjobn'] ?? null,
                'job_type' => $data['cjobt'] ?? null,
                'job_unit' => $data['cjobu'] ?? 0,
                'quantity' => $data['qtrn'] ?? 0,
                'unit_price' => $data['punit'] ?? 0,
                'discount_percent' => $data['adisc'] ?? 0,
                'net_price' => $data['pnett'] ?? 0,
                'amount' => $data['amnt'] ?? 0,
                'fifo_cost' => $data['acfif'] ?? 0,
                'avg_cost' => $data['acavg'] ?? 0,
                'std_cost' => $data['acstd'] ?? 0,
                'status' => $data['fstat'] ?? null,
                'account_code' => $data['cacc1'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ];

            $count++;

            if (count($batch) >= 100) {
                DB::table('transaction_details')->insert($batch);
                $batch = [];
            }

            $bar->advance();
        }

        if (!empty($batch)) {
            DB::table('transaction_details')->insert($batch);
        }

        $bar->finish();
        $this->newLine();
        $this->info("Imported {$count} transaction details.");

        return 0;
    }
}
