<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ImportVendors extends Command
{
    protected $signature = 'rde:import-vendors {--truncate : Truncate tables first}';
    protected $description = 'Import vendors from MSTVND.DBF';

    public function handle()
    {
        if ($this->option('truncate')) {
            DB::table('vendors')->truncate();
            DB::table('vendor_period_balances')->truncate();
            $this->info('Truncated vendors and vendor_period_balances tables.');
        }

        $this->info('Importing vendors from MSTVND.DBF...');

        $output = shell_exec('python3 ' . base_path('import_dbf.py') . ' MSTVND 2>/dev/null');
        $lines = array_filter(explode("\n", trim($output)));

        if (empty($lines)) {
            $this->error('No data received from DBF reader.');
            return 1;
        }

        $bar = $this->output->createProgressBar(count($lines));
        $bar->start();

        $count = 0;

        foreach ($lines as $line) {
            $data = json_decode($line, true);
            if (!$data) continue;

            $vendorCode = $data['cvndr'] ?? null;

            try {
                DB::table('vendors')->insertOrIgnore([
                    'vendor_code' => $vendorCode,
                    'name' => $data['ename'] ?? null,
                    'address' => $data['eaddr'] ?? null,
                    'city' => $data['ecity'] ?? null,
                    'phone' => $data['ephon'] ?? null,
                    'npwp' => $data['enpwp'] ?? null,
                    'pkp' => $data['epkp'] ?? null,
                    'payment_ytd' => $data['apytd'] ?? 0,
                    'payment_mtd' => $data['apmtd'] ?? 0,
                    'notes' => $data['mnote'] ?? null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            } catch (\Exception $e) {
            }

            for ($i = 0; $i <= 12; $i++) {
                $nperdKey = 'nperd' . $i;
                $abalcKey = 'abalc' . $i;

                $nperd = $data[$nperdKey] ?? null;
                $abalc = $data[$abalcKey] ?? null;

                if ($nperd !== null && $abalc !== null && $nperd !== '' && $abalc !== '') {
                    $nperdStr = (string) $nperd;
                    if (strlen($nperdStr) >= 6) {
                        $year = (int) substr($nperdStr, 0, 4);
                        $month = (int) substr($nperdStr, 4, 2);

                        if ($year > 1900 && $year < 2100 && $month >= 1 && $month <= 12) {
                            try {
                                DB::table('vendor_period_balances')->insertOrIgnore([
                                    'vendor_code' => $vendorCode,
                                    'period_year' => $year,
                                    'period_month' => $month,
                                    'balance' => (float) $abalc,
                                    'created_at' => now(),
                                    'updated_at' => now(),
                                ]);
                            } catch (\Exception $e) {
                            }
                        }
                    }
                }
            }

            $count++;

            $bar->advance();
        }

        $bar->finish();
        $this->newLine();
        $this->info("Imported {$count} vendors.");

        return 0;
    }
}
