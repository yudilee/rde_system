<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ImportProspects extends Command
{
    protected $signature = 'rde:import-prospects {--truncate : Truncate table first}';
    protected $description = 'Import prospects from MSTCSTP.DBF';

    public function handle()
    {
        if ($this->option('truncate')) {
            DB::table('prospects')->truncate();
            $this->info('Truncated prospects table.');
        }

        $this->info('Importing prospects from MSTCSTP.DBF...');
        $output = shell_exec('python3 ' . base_path('import_dbf.py') . ' MSTCSTP 2>/dev/null');
        $lines = array_filter(explode("\n", trim($output)));

        if (empty($lines)) {
            $this->warn('No data received from MSTCSTP.DBF (may be empty).');
            return 0;
        }

        $bar = $this->output->createProgressBar(count($lines));
        $bar->start();
        $batch = [];
        $count = 0;

        foreach ($lines as $line) {
            $data = json_decode($line, true);
            if (!$data) continue;

            $lastVisit = $data['dlvst'] ?? null;
            if ($lastVisit && strlen($lastVisit) == 8) {
                $lastVisit = substr($lastVisit, 0, 4) . '-' . substr($lastVisit, 4, 2) . '-' . substr($lastVisit, 6, 2);
            }

            $regDate = $data['drec'] ?? null;
            if ($regDate && strlen($regDate) == 8) {
                $regDate = substr($regDate, 0, 4) . '-' . substr($regDate, 4, 2) . '-' . substr($regDate, 6, 2);
            }

            $batch[] = [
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
                'contact_person1' => $data['epers1'] ?? null,
                'position1' => $data['epos1'] ?? null,
                'contact_person2' => $data['epers2'] ?? null,
                'position2' => $data['epos2'] ?? null,
                'contact_person3' => $data['epers3'] ?? null,
                'position3' => $data['epos3'] ?? null,
                'sales_code' => $data['csals'] ?? null,
                'npwp' => $data['enpwp'] ?? null,
                'product1' => $data['cprod1'] ?? null,
                'product2' => $data['cprod2'] ?? null,
                'product3' => $data['cprod3'] ?? null,
                'last_visit_date' => $lastVisit,
                'registration_date' => $regDate,
                'notes' => $data['mnote'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ];
            $count++;
            if (count($batch) >= 100) {
                DB::table('prospects')->insert($batch);
                $batch = [];
            }
            $bar->advance();
        }

        if (!empty($batch)) DB::table('prospects')->insert($batch);
        $bar->finish();
        $this->newLine();
        $this->info("Imported {$count} prospects.");
        return 0;
    }
}
