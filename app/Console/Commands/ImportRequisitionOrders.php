<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ImportRequisitionOrders extends Command
{
    protected $signature = 'app:import-requisition-orders';
    protected $description = 'Import RequisitionOrders from DBF';
    protected $dbfFile = 'REQORD.DBF';

    public function handle()
    {
        $this->info("Importing requisition orders...");

        $dbfPath = base_path("database/import/{$this->dbfFile}");
        if (!file_exists($dbfPath)) {
            $this->error("DBF file not found: {$dbfPath}");
            return 1;
        }

        $dbf = dbase_open($dbfPath, 0);
        if (!$dbf) {
            $this->error("Cannot open DBF file: {$dbfPath}");
            return 1;
        }

        $numRecords = dbase_numrecords($dbf);
        $bar = $this->output->createProgressBar($numRecords);
        $bar->start();

        $rows = [];
        $count = 0;

        for ($i = 1; $i <= $numRecords; $i++) {
            $record = dbase_get_record_with_names($dbf, $i);
            if (!$record) continue;

            $row = [];
            foreach ($record as $field => $value) {
                $field = strtolower($field);
                if ($field === 'deleted') {
                    if ((int)$value === 1) {
                        $row['deleted_at'] = now();
                    }
                    continue;
                }
                $row[$field] = is_string($value) ? trim($value) : $value;
            }

            $row['created_at'] = now();
            $row['updated_at'] = now();

            $rows[] = $row;
            $count++;

            if (count($rows) >= 100) {
                DB::table('requisition_orders')->upsert($rows, 'requisition_number');
                $rows = [];
            }

            $bar->advance();
        }

        dbase_close($dbf);

        if (!empty($rows)) {
            DB::table('requisition_orders')->upsert($rows, 'requisition_number');
        }

        $bar->finish();
        $this->newLine();
        $this->info("Imported {$count} requisition orders.");

        return 0;
    }
}
