<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class ExportToSeeder extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:export-to-seeder';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Export current database master data to PrivateDataSeeder.php';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info("Exporting database tables to PrivateDataSeeder.php...");

        $tables = [
            'parts',
            'part_uom_conversions',
            'customers',
            'vendors',
            'employees',
            'accounts',
            'account_mappings',
            'groups',
            'material_groups',
            'constants',
            'number_sequences',
            'production_stages',
            'production_stage_transitions',
            'stage_checklists',
            'bom_headers',
            'bom_lines',
            'bom_revisions',
            'routings',
            'routing_operations'
        ];

        $code = "<?php\n\nnamespace Database\Seeders;\n\nuse Illuminate\Database\Seeder;\nuse Illuminate\Support\Facades\DB;\n\nclass PrivateDataSeeder extends Seeder\n{\n    public function run(): void\n    {\n";
        $code .= "        // Disable foreign key constraints\n";
        $code .= "        if (DB::getDriverName() === 'sqlite') {\n";
        $code .= "            DB::statement('PRAGMA foreign_keys = OFF;');\n";
        $code .= "        } else {\n";
        $code .= "            DB::statement('SET FOREIGN_KEY_CHECKS=0;');\n";
        $code .= "        }\n\n";

        foreach ($tables as $table) {
            $this->info("Processing table: {$table}");
            $code .= "        // Truncate/Delete table {$table}\n";
            $code .= "        DB::table('{$table}')->delete();\n";

            $rows = DB::table($table)->get()->map(function($row) {
                return (array)$row;
            })->toArray();

            if (empty($rows)) {
                $code .= "        // No data in {$table}\n\n";
                continue;
            }

            $chunks = array_chunk($rows, 100);
            foreach ($chunks as $chunk) {
                $code .= "        DB::table('{$table}')->insert([\n";
                foreach ($chunk as $row) {
                    $code .= "            " . $this->formatRow($row) . ",\n";
                }
                $code .= "        ]);\n";
            }
            $code .= "\n";
        }

        $code .= "        // Enable foreign key constraints\n";
        $code .= "        if (DB::getDriverName() === 'sqlite') {\n";
        $code .= "            DB::statement('PRAGMA foreign_keys = ON;');\n";
        $code .= "        } else {\n";
        $code .= "            DB::statement('SET FOREIGN_KEY_CHECKS=1;');\n";
        $code .= "        }\n";
        $code .= "    }\n}\n";

        $seederPath = database_path('seeders/PrivateDataSeeder.php');
        File::put($seederPath, $code);

        $this->info("Export completed! Seeder written to: {$seederPath}");
        $this->comment("Reminder: database/seeders/PrivateDataSeeder.php is added to .gitignore so it won't be pushed to GitHub. You can share this file privately with your colleagues.");
    }

    /**
     * Format row array using modern PHP array syntax.
     */
    private function formatRow(array $row): string
    {
        $exported = var_export($row, true);
        
        // Convert old array() to modern [] syntax
        $exported = preg_replace('/array\s*\(/', '[', $exported);
        $exported = preg_replace('/\)$/', ']', $exported);
        
        // Clean up indentation and carriage returns
        $exported = str_replace("\r", "", $exported);
        $lines = explode("\n", $exported);
        
        $indentedLines = array_map(function($line) {
            return "            " . $line;
        }, $lines);
        
        return trim(implode("\n", $indentedLines));
    }
}
