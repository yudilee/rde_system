<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ImportTaxOut extends Command
{
    protected $signature = 'rde:import-tax-out {--truncate : Truncate table first}';
    protected $description = 'Import tax out from TAXOUT.DBF';

    public function handle()
    {
        if ($this->option('truncate')) {
            DB::table('tax_out')->truncate();
            $this->info('Truncated tax_out table.');
        }

        $this->info('Importing tax out from TAXOUT.DBF...');
        $output = shell_exec('python3 ' . base_path('import_dbf.py') . ' TAXOUT 2>/dev/null');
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
                'tax_amount' => $data['atax'] ?? 0,
                'type' => $data['ftype'] ?? null,
                'status' => $data['fstat'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ];
            $count++;
            if (count($batch) >= 100) {
                DB::table('tax_out')->insert($batch);
                $batch = [];
            }
            $bar->advance();
        }

        if (!empty($batch)) DB::table('tax_out')->insert($batch);
        $bar->finish();
        $this->newLine();
        $this->info("Imported {$count} tax out records.");
        return 0;
    }
}
