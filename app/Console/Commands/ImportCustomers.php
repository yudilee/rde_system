<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ImportCustomers extends Command
{
    protected $signature = 'rde:import-customers {--truncate : Truncate table first}';
    protected $description = 'Import customers from MSTCST.DBF';

    public function handle()
    {
        if ($this->option('truncate')) {
            DB::table('customers')->truncate();
            $this->info('Truncated customers table.');
        }

        $this->info('Importing customers from MSTCST.DBF...');

        $output = shell_exec('python3 ' . base_path('import_dbf.py') . ' MSTCST 2>/dev/null');
        $lines = array_filter(explode("\n", trim($output)));

        if (empty($lines)) {
            $this->error('No data received from DBF reader.');
            return 1;
        }

        $bar = $this->output->createProgressBar(count($lines));
        $bar->start();

        $count = 0;
        $errors = 0;

        foreach ($lines as $line) {
            $data = json_decode($line, true);
            if (!$data) continue;

            try {
                DB::table('customers')->insertOrIgnore([
                    'customer_code' => $data['ccust'] ?? null,
                    'name1' => $data['ename1'] ?? null,
                    'address1_line1' => $data['eadd11'] ?? null,
                    'address1_line2' => $data['eadd12'] ?? null,
                    'city1' => $data['ecity1'] ?? null,
                    'zip1' => $data['ezip1'] ?? null,
                    'phone' => $data['ephone'] ?? null,
                    'name2' => $data['ename2'] ?? null,
                    'address2_line1' => $data['eadd21'] ?? null,
                    'address2_line2' => $data['eadd22'] ?? null,
                    'city2' => $data['ecity2'] ?? null,
                    'zip2' => $data['ezip2'] ?? null,
                    'name3' => $data['ename3'] ?? null,
                    'contact_person1' => $data['epers1'] ?? null,
                    'position1' => $data['epos1'] ?? null,
                    'contact_person2' => $data['epers2'] ?? null,
                    'position2' => $data['epos2'] ?? null,
                    'contact_person3' => $data['epers3'] ?? null,
                    'position3' => $data['epos3'] ?? null,
                    'sales_code' => $data['csals'] ?? null,
                    'npwp' => $data['enpwp'] ?? null,
                    'last_visit_date' => $data['dlvst'] ?? null,
                    'last_record_date' => $data['drec'] ?? null,
                    'notes' => $data['mnote'] ?? null,
                    'product1' => $data['cprod1'] ?? null,
                    'product2' => $data['cprod2'] ?? null,
                    'product3' => $data['cprod3'] ?? null,
                    'file_no' => $data['cfilno'] ?? null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $count++;
            } catch (\Exception $e) {
                $errors++;
            }

            $bar->advance();
        }

        $bar->finish();
        $this->newLine();
        $this->info("Imported {$count} customers.");

        return 0;
    }
}
