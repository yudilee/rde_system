<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ImportParts extends Command
{
    protected $signature = 'rde:import-parts {--truncate : Truncate table first}';
    protected $description = 'Import parts from MSTPRT.DBF';

    public function handle()
    {
        if ($this->option('truncate')) {
            DB::table('parts')->truncate();
            $this->info('Truncated parts table.');
        }

        $this->info('Importing parts from MSTPRT.DBF...');

        $output = shell_exec('python3 ' . base_path('import_dbf.py') . ' MSTPRT 2>/dev/null');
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
                'part_number' => $data['cpart'] ?? null,
                'description' => $data['edesc'] ?? null,
                'description_long' => $data['mdesc'] ?? null,
                'replacement_part' => $data['crepl'] ?? null,
                'location' => $data['cloc'] ?? null,
                'unit' => $data['eunit'] ?? null,
                'created_date' => $data['dcreat'] ?? null,
                'avg_cost' => $data['acstv'] ?? 0,
                'last_cost' => $data['acstp'] ?? 0,
                'sales_price' => $data['psales'] ?? 0,
                'stock_qty' => $data['qstok'] ?? 0,
                'po_req_qty' => $data['qpchrd'] ?? 0,
                'open_po_qty' => $data['qopord'] ?? 0,
                'last_order_date' => $data['dlsord'] ?? null,
                'qty_received_mtd' => $data['qrcvm'] ?? 0,
                'qty_received_ytd' => $data['qrcvy'] ?? 0,
                'last_receipt_date' => $data['dlrcv'] ?? null,
                'qty_sold_mtd' => $data['qsolm'] ?? 0,
                'qty_sold_ytd' => $data['qsoly'] ?? 0,
                'last_sale_date' => $data['dlsol'] ?? null,
                'qty_return_mtd' => $data['qretm'] ?? 0,
                'qty_return_ytd' => $data['qrety'] ?? 0,
                'min_stock' => $data['qmstk'] ?? 0,
                'max_stock' => $data['qmord'] ?? 0,
                'profit_percent' => $data['pprof'] ?? 0,
                'price1' => $data['plprc1'] ?? 0,
                'price1_date' => $data['dlprc1'] ?? null,
                'vendor1_code' => $data['cvndr1'] ?? null,
                'price2' => $data['plprc2'] ?? 0,
                'price2_date' => $data['dlprc2'] ?? null,
                'vendor2_code' => $data['cvndr2'] ?? null,
                'price3' => $data['plprc3'] ?? 0,
                'price3_date' => $data['dlprc3'] ?? null,
                'vendor3_code' => $data['cvndr3'] ?? null,
                'account_code' => $data['caccnt'] ?? null,
                'status_flags' => $data['fstat'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ];

            $count++;

            if (count($batch) >= 100) {
                DB::table('parts')->insert($batch);
                $batch = [];
            }

            $bar->advance();
        }

        if (!empty($batch)) {
            DB::table('parts')->insert($batch);
        }

        $bar->finish();
        $this->newLine();
        $this->info("Imported {$count} parts.");

        return 0;
    }
}
