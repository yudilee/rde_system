<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ImportLedgerAdjustments extends Command
{
    protected $signature = 'rde:import-ledger-adjustments {--truncate : Truncate table first}';
    protected $description = 'Import ledger adjustments from LDGADJ.DBF';

    public function handle()
    {
        if ($this->option('truncate')) {
            DB::table('ledger_adjustments')->truncate();
            $this->info('Truncated ledger_adjustments table.');
        }

        $this->info('Importing ledger adjustments from LDGADJ.DBF...');
        $output = shell_exec('python3 ' . base_path('import_dbf.py') . ' LDGADJ 2>/dev/null');
        $lines = array_filter(explode("\n", trim($output)));

        if (empty($lines)) {
            $this->warn('No data received from LDGADJ.DBF (may be empty).');
            return 0;
        }

        $bar = $this->output->createProgressBar(count($lines));
        $bar->start();
        $batch = [];
        $count = 0;

        foreach ($lines as $line) {
            $data = json_decode($line, true);
            if (!$data) continue;

            $adjDate = $data['dadj'] ?? ($data['ddate'] ?? null);
            if ($adjDate && strlen($adjDate) == 8) {
                $adjDate = substr($adjDate, 0, 4) . '-' . substr($adjDate, 4, 2) . '-' . substr($adjDate, 6, 2);
            }

            $batch[] = [
                'account_code' => $data['cacc'] ?? null,
                'description' => $data['edesc'] ?? null,
                'amount' => $data['namount'] ?? 0,
                'date' => $adjDate,
                'reference' => $data['cref'] ?? null,
                'flag' => $data['cflag'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ];
            $count++;
            if (count($batch) >= 100) {
                DB::table('ledger_adjustments')->insert($batch);
                $batch = [];
            }
            $bar->advance();
        }

        if (!empty($batch)) DB::table('ledger_adjustments')->insert($batch);
        $bar->finish();
        $this->newLine();
        $this->info("Imported {$count} ledger adjustments.");
        return 0;
    }
}
