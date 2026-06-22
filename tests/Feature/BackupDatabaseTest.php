<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Illuminate\Support\Facades\File;

class BackupDatabaseTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        // Clean up backups directory before test
        $backupDir = storage_path('app/backups');
        if (File::exists($backupDir)) {
            File::deleteDirectory($backupDir);
        }
    }

    protected function tearDown(): void
    {
        // Clean up backups directory after test
        $backupDir = storage_path('app/backups');
        if (File::exists($backupDir)) {
            File::deleteDirectory($backupDir);
        }
        parent::tearDown();
    }

    public function test_backup_database_command_saves_sqlite_backup()
    {
        // Mock SQLite database file path to a temporary file
        $tempDb = tempnam(sys_get_temp_dir(), 'test_db');
        file_put_contents($tempDb, 'dummy sqlite content');

        config(['database.default' => 'sqlite']);
        config(['database.connections.sqlite.database' => $tempDb]);

        $this->artisan('app:backup-database')
            ->expectsOutput('Starting database backup...')
            ->expectsOutputToContain('Backup successfully saved to')
            ->assertExitCode(0);

        $backupDir = storage_path('app/backups');
        $this->assertTrue(File::exists($backupDir));
        $files = File::files($backupDir);
        $this->assertCount(1, $files);
        $this->assertEquals('dummy sqlite content', file_get_contents($files[0]->getPathname()));

        unlink($tempDb);
    }

    public function test_backup_database_command_fails_for_in_memory_sqlite()
    {
        config(['database.default' => 'sqlite']);
        config(['database.connections.sqlite.database' => ':memory:']);

        $this->artisan('app:backup-database')
            ->expectsOutput('Starting database backup...')
            ->expectsOutput('Cannot backup an in-memory SQLite database.')
            ->assertExitCode(1);
    }

    public function test_backup_database_command_cleans_up_old_backups()
    {
        $backupDir = storage_path('app/backups');
        File::makeDirectory($backupDir, 0755, true);

        // Create a backup file that is 31 days old
        $oldFile = $backupDir . '/backup-old.sqlite';
        file_put_contents($oldFile, 'old backup');
        touch($oldFile, time() - (31 * 24 * 60 * 60)); // set modified time to 31 days ago

        // Create a backup file that is 10 days old
        $recentFile = $backupDir . '/backup-recent.sqlite';
        file_put_contents($recentFile, 'recent backup');
        touch($recentFile, time() - (10 * 24 * 60 * 60));

        // Mock database backup success
        $tempDb = tempnam(sys_get_temp_dir(), 'test_db');
        file_put_contents($tempDb, 'live db content');
        config(['database.default' => 'sqlite']);
        config(['database.connections.sqlite.database' => $tempDb]);

        $this->artisan('app:backup-database')
            ->assertExitCode(0);

        // Old file should be deleted, recent file and new backup file should remain
        $this->assertFalse(File::exists($oldFile));
        $this->assertTrue(File::exists($recentFile));
        $this->assertCount(2, File::files($backupDir));

        unlink($tempDb);
    }
}
