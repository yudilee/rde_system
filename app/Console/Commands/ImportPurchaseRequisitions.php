<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ImportPurchaseRequisitions extends Command
{
    protected $signature = 'rde:import-purchase-requisitions {--truncate : Truncate table first}';
    protected $description = 'Import purchase requisitions from PCHREQ.DBF';

    public function handle()
    {
        if ($this->option('truncate')) {
            DB::table('purchase_requisitions')->truncate();
            $this->info('Truncated purchase_requisitions table.');
        }

        $this->info('Importing purchase requisitions from PCHREQ.DBF...');
        $output = shell_exec('python3 ' . base_path('import_dbf.py') . ' PCHREQ 2>/dev/null');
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

            $vn = $data['cvchr'] ?? null;
            if (!$vn) continue;
            $batch[] = [
                'voucher_number' => $vn,
                'voucher_date' => $data['dvchr'] ?? null,
                'requisition_type' => $data['creqs'] ?? null,
                'job_number' => $data['cjobn'] ?? null,
                'job_type' => $data['cjobt'] ?? null,
                'part_number' => $data['cpart'] ?? null,
                'description' => $data['edesc'] ?? null,
                'quantity' => $data['qtrn'] ?? 0,
                'quantity_ordered' => $data['qord'] ?? 0,
                'priority' => $data['cprty'] ?? 0,
                'notes' => $data['mnote'] ?? null,
                'status' => $data['fstat'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ];
            $count++;
            if (count($batch) >= 100) {
                DB::table('purchase_requisitions')->insert($batch);
                $batch = [];
            }
            $bar->advance();
        }

        if (!empty($batch)) DB::table('purchase_requisitions')->insert($batch);
        $bar->finish();
        $this->newLine();
        $this->info("Imported {$count} purchase requisitions.");
        return 0;
    }
}
