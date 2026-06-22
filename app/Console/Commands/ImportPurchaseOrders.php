<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ImportPurchaseOrders extends Command
{
    protected $signature = 'rde:import-purchase-orders {--truncate : Truncate tables first}';
    protected $description = 'Import purchase orders from PCHORH.DBF and PCHORD.DBF';

    public function handle()
    {
        if ($this->option('truncate')) {
            DB::table('purchase_order_headers')->truncate();
            DB::table('purchase_order_details')->truncate();
            $this->info('Truncated purchase_order_headers and purchase_order_details tables.');
        }

        $this->info('Importing purchase order headers from PCHORH.DBF...');
        $output = shell_exec('python3 ' . base_path('import_dbf.py') . ' PCHORH 2>/dev/null');
        $lines = array_filter(explode("\n", trim($output)));

        if (!empty($lines)) {
            $bar = $this->output->createProgressBar(count($lines));
            $bar->start();
            $batch = [];
            $count = 0;
            foreach ($lines as $line) {
                $data = json_decode($line, true);
                if (!$data) continue;
                $batch[] = [
                    'voucher_number' => $data['cvchr'] ?? null,
                    'voucher_date' => $data['dvchr'] ?? null,
                    'vendor_code' => $data['cvncs'] ?? null,
                    'vendor_name' => $data['mvncs'] ?? null,
                    'sparepart_amount' => $data['asprt'] ?? 0,
                    'tax_type' => $data['ctax'] ?? null,
                    'tax_amount' => $data['atax'] ?? 0,
                    'total_amount' => $data['atotl'] ?? 0,
                    'notes' => $data['mnote'] ?? null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
                $count++;
                if (count($batch) >= 100) {
                    DB::table('purchase_order_headers')->insert($batch);
                    $batch = [];
                }
                $bar->advance();
            }
            if (!empty($batch)) DB::table('purchase_order_headers')->insert($batch);
            $bar->finish();
            $this->newLine();
            $this->info("Imported {$count} purchase order headers.");
        }

        $this->info('Importing purchase order details from PCHORD.DBF...');
        $output = shell_exec('python3 ' . base_path('import_dbf.py') . ' PCHORD 2>/dev/null');
        $lines = array_filter(explode("\n", trim($output)));

        if (!empty($lines)) {
            $bar = $this->output->createProgressBar(count($lines));
            $bar->start();
            $batch = [];
            $count = 0;
            foreach ($lines as $line) {
                $data = json_decode($line, true);
                if (!$data) continue;
                $batch[] = [
                    'voucher_number' => $data['cvchr'] ?? null,
                    'voucher_date' => $data['dvchr'] ?? null,
                    'part_number' => $data['cpart'] ?? null,
                    'description' => $data['mdesc'] ?? null,
                    'quantity' => $data['qtrn'] ?? 0,
                    'quantity_received' => $data['qrecv'] ?? 0,
                    'unit_price' => $data['punit'] ?? 0,
                    'discount_percent' => $data['adisc'] ?? 0,
                    'net_price' => $data['pnett'] ?? 0,
                    'amount' => $data['amnt'] ?? 0,
                    'status' => $data['fstat'] ?? null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
                $count++;
                if (count($batch) >= 100) {
                    DB::table('purchase_order_details')->insert($batch);
                    $batch = [];
                }
                $bar->advance();
            }
            if (!empty($batch)) DB::table('purchase_order_details')->insert($batch);
            $bar->finish();
            $this->newLine();
            $this->info("Imported {$count} purchase order details.");
        }

        return 0;
    }
}
