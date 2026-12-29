<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use PDO;
use Tests\TestCase;

class SqliteBackupTest extends TestCase
{
    use RefreshDatabase;

    public function test_sqlite_database_is_backed_up_as_a_readable_database_file(): void
    {
        $testDirectory = storage_path('framework/testing/backup-'.bin2hex(random_bytes(6)));
        $backupDirectory = $testDirectory.DIRECTORY_SEPARATOR.'backups';
        File::ensureDirectoryExists($testDirectory);

        try {
            $databasePath = $testDirectory.DIRECTORY_SEPARATOR.'source.sqlite';
            $source = new PDO('sqlite:'.$databasePath);
            $source->exec('CREATE TABLE backup_probe (value TEXT NOT NULL)');
            $source->exec("INSERT INTO backup_probe (value) VALUES ('preserved')");
            $source = null;

            config([
                'database.connections.backup_test' => [
                    'driver' => 'sqlite',
                    'database' => $databasePath,
                    'prefix' => '',
                    'foreign_key_constraints' => true,
                ],
                'database.default' => 'backup_test',
                'backup.path' => $backupDirectory,
            ]);
            DB::purge('backup_test');

            $this->artisan('backup:database')->assertExitCode(0);

            $backups = File::files($backupDirectory);
            $this->assertCount(1, $backups);
            $backup = new PDO('sqlite:'.$backups[0]->getPathname());
            $this->assertSame('preserved', $backup->query('SELECT value FROM backup_probe')->fetchColumn());
        } finally {
            DB::purge('backup_test');
            config(['database.default' => 'sqlite']);
            File::deleteDirectory($testDirectory);
        }
    }
}
