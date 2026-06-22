<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Process\Process;

class BackupDatabase extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:backup-database {--filename= : Custom name for the backup file}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Backup the database (SQLite, MySQL, or PostgreSQL) and maintain 30-day retention';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting database backup...');

        $connection = config('database.default');
        $config = config("database.connections.{$connection}");

        $backupDir = storage_path('app/backups');
        if (!File::exists($backupDir)) {
            File::makeDirectory($backupDir, 0755, true);
        }

        $timestamp = now()->format('Y-m-d_H-i-s');
        $customName = $this->option('filename');

        switch ($connection) {
            case 'sqlite':
                $dbFile = $config['database'];
                if ($dbFile === ':memory:') {
                    $this->error('Cannot backup an in-memory SQLite database.');
                    return 1;
                }

                if (!File::exists($dbFile)) {
                    $this->error("Database file not found at {$dbFile}");
                    return 1;
                }

                $filename = $customName ?: "backup-{$timestamp}.sqlite";
                $backupPath = $backupDir . '/' . $filename;

                File::copy($dbFile, $backupPath);
                $this->info("Backup successfully saved to: {$backupPath}");
                break;

            case 'mysql':
                $filename = $customName ?: "backup-{$timestamp}.sql";
                $backupPath = $backupDir . '/' . $filename;

                // Create command for mysqldump
                $cmd = sprintf(
                    'mysqldump --user="%s" --password="%s" --host="%s" --port="%s" "%s" > "%s"',
                    $config['username'],
                    $config['password'],
                    $config['host'],
                    $config['port'],
                    $config['database'],
                    $backupPath
                );

                $process = Process::fromShellCommandline($cmd);
                $process->run();

                if (!$process->isSuccessful()) {
                    $this->error('MySQL backup failed: ' . $process->getErrorOutput());
                    return 1;
                }

                $this->info("Backup successfully saved to: {$backupPath}");
                break;

            case 'pgsql':
                $filename = $customName ?: "backup-{$timestamp}.sql";
                $backupPath = $backupDir . '/' . $filename;

                // Set password via env variable PGPASSWORD to avoid prompt
                $cmd = sprintf(
                    'pg_dump --host="%s" --port="%s" --username="%s" --dbname="%s" > "%s"',
                    $config['host'],
                    $config['port'],
                    $config['username'],
                    $config['database'],
                    $backupPath
                );

                $process = Process::fromShellCommandline($cmd);
                $process->run(null, [
                    'PGPASSWORD' => $config['password']
                ]);

                if (!$process->isSuccessful()) {
                    $this->error('PostgreSQL backup failed: ' . $process->getErrorOutput());
                    return 1;
                }

                $this->info("Backup successfully saved to: {$backupPath}");
                break;

            default:
                $this->error("Unsupported database driver: {$connection}");
                return 1;
        }

        $this->cleanupOldBackups($backupDir);

        return 0;
    }

    /**
     * Clean up backups older than 30 days.
     */
    protected function cleanupOldBackups(string $dir): void
    {
        $this->info('Checking for expired backups (30-day retention)...');
        $files = File::files($dir);
        $now = time();
        $retentionPeriod = 30 * 24 * 60 * 60; // 30 days in seconds
        $deletedCount = 0;

        foreach ($files as $file) {
            if ($now - $file->getMTime() > $retentionPeriod) {
                File::delete($file->getPathname());
                $deletedCount++;
            }
        }

        if ($deletedCount > 0) {
            $this->info("Deleted {$deletedCount} expired backup file(s).");
        } else {
            $this->info('No expired backups found.');
        }
    }
}
