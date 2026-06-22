<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ImportTaxIn extends Command
{
    protected $signature = 'rde:import-tax-in {--truncate : Truncate table first}';
    protected $description = 'Import tax in from TAXIN.DBF';

    public function handle()
    {
        if ($this->option('truncate')) {
            DB::table('tax_in')->truncate();
            $this->info('Truncated tax_in table.');
        }

        $this->info('Importing tax in from TAXIN.DBF...');
        $output = shell_exec('python3 ' . base_path('import_dbf.py') . ' TAXIN 2>/dev/null');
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
                'tax_voucher' => $data['cvtax'] ?? null,
                'tax_date' => $data['dvtax'] ?? null,
                'report_date' => $data['drtax'] ?? null,
                'voucher_number' => $data['cvchr'] ?? null,
                'voucher_date' => $data['dvchr'] ?? null,
                'vat_amount' => $data['avctax'] ?? 0,
                'luxury_tax' => $data['arltax'] ?? 0,
                'status' => $data['fstat'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ];
            $count++;
            if (count($batch) >= 100) {
                DB::table('tax_in')->insert($batch);
                $batch = [];
            }
            $bar->advance();
        }

        if (!empty($batch)) DB::table('tax_in')->insert($batch);
        $bar->finish();
        $this->newLine();
        $this->info("Imported {$count} tax in records.");
        return 0;
    }
}
