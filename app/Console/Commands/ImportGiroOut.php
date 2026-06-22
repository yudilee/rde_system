<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ImportGiroOut extends Command
{
    protected $signature = 'rde:import-giro-out {--truncate : Truncate table first}';
    protected $description = 'Import giro out from GIROIN.DBF (no GIROOUT file found)';

    public function handle()
    {
        if ($this->option('truncate')) {
            DB::table('giro_out')->truncate();
            $this->info('Truncated giro_out table.');
        }

        $this->info('Importing giro out from GIROIN.DBF...');
        $output = shell_exec('python3 ' . base_path('import_dbf.py') . ' GIROIN 2>/dev/null');
        $lines = array_filter(explode("\n", trim($output)));

        if (empty($lines)) {
            $this->warn('No data received from GIROIN.DBF (may be empty).');
            return 0;
        }

        $bar = $this->output->createProgressBar(count($lines));
        $bar->start();
        $batch = [];
        $count = 0;

        foreach ($lines as $line) {
            $data = json_decode($line, true);
            if (!$data) continue;

            $entryDate = $data['dentry'] ?? ($data['ddate'] ?? null);
            if ($entryDate && strlen($entryDate) == 8) {
                $entryDate = substr($entryDate, 0, 4) . '-' . substr($entryDate, 4, 2) . '-' . substr($entryDate, 6, 2);
            }

            $cancelDate = $data['dcancel'] ?? null;
            if ($cancelDate && strlen($cancelDate) == 8) {
                $cancelDate = substr($cancelDate, 0, 4) . '-' . substr($cancelDate, 4, 2) . '-' . substr($cancelDate, 6, 2);
            }

            $batch[] = [
                'buku_code' => $data['cbuku'] ?? null,
                'nomor_urut' => $data['cnomor'] ?? null,
                'account1' => $data['cacc1'] ?? null,
                'account2' => $data['cacc2'] ?? null,
                'entry_date' => $entryDate,
                'amount' => $data['namount'] ?? 0,
                'description' => $data['edesc'] ?? null,
                'is_debet' => $data['ldebet'] ?? false,
                'cancel_code' => $data['ccancel'] ?? null,
                'cancel_date' => $cancelDate,
                'print_count' => $data['nprint'] ?? 0,
                'memo1' => $data['memo1'] ?? 0,
                'memo2' => $data['memo2'] ?? 0,
                'memo3' => $data['memo3'] ?? 0,
                'memo4' => $data['memo4'] ?? 0,
                'memo5' => $data['memo5'] ?? 0,
                'memo6' => $data['memo6'] ?? 0,
                'memo7' => $data['memo7'] ?? 0,
                'cmemo1' => $data['cmemo1'] ?? null,
                'cmemo2' => $data['cmemo2'] ?? null,
                'cmemo3' => $data['cmemo3'] ?? null,
                'cmemo4' => $data['cmemo4'] ?? null,
                'cmemo5' => $data['cmemo5'] ?? null,
                'cmemo6' => $data['cmemo6'] ?? null,
                'cmemo7' => $data['cmemo7'] ?? null,
                'notes' => $data['mnote'] ?? null,
                'last_flag' => $data['cflag'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ];
            $count++;
            if (count($batch) >= 100) {
                DB::table('giro_out')->insert($batch);
                $batch = [];
            }
            $bar->advance();
        }

        if (!empty($batch)) DB::table('giro_out')->insert($batch);
        $bar->finish();
        $this->newLine();
        $this->info("Imported {$count} giro out records.");
        return 0;
    }
}
