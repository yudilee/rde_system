<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ImportLedgers extends Command
{
    protected $signature = 'rde:import-ledgers {--truncate : Truncate table first}';
    protected $description = 'Import ledgers from LEDGER.DBF';

    public function handle()
    {
        if ($this->option('truncate')) {
            DB::table('ledgers')->truncate();
            $this->info('Truncated ledgers table.');
        }

        $this->info('Importing ledgers from LEDGER.DBF...');
        $output = shell_exec('python3 ' . base_path('import_dbf.py') . ' LEDGER 2>/dev/null');
        $lines = array_filter(explode("\n", trim($output)));

        if (empty($lines)) {
            $this->warn('No data received from LEDGER.DBF (may be empty).');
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
                'account_code' => $data['cacc'] ?? ($data['cakun'] ?? null),
                'description' => $data['edesc'] ?? null,
                'reference' => $data['cref'] ?? null,
                'reference_date' => $data['dref'] ?? null,
                'amount' => $data['namount'] ?? ($data['nnilai'] ?? 0),
                'transaction_id' => $data['ctrn'] ?? null,
                'area' => $data['carea'] ?? null,
                'fact' => $data['cfact'] ?? null,
                'corrected' => $data['lcorr'] ?? false,
                'flag' => $data['cflag'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ];
            $count++;
            if (count($batch) >= 100) {
                DB::table('ledgers')->insert($batch);
                $batch = [];
            }
            $bar->advance();
        }

        if (!empty($batch)) DB::table('ledgers')->insert($batch);
        $bar->finish();
        $this->newLine();
        $this->info("Imported {$count} ledger entries.");
        return 0;
    }
}
