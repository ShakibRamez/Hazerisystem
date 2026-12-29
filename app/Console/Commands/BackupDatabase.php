<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Symfony\Component\Process\Process;

class BackupDatabase extends Command
{
    protected $signature = 'backup:database';

    protected $description = 'Create a database backup';

    public function handle(): int
    {
        $path = config('backup.path');
        File::ensureDirectoryExists($path);

        $connectionName = config('database.default');
        $connection = DB::connection();
        $driver = $connection->getDriverName();
        $extension = $driver === 'sqlite' ? 'sqlite' : 'sql';
        $filename = 'backup-'.now()->format('Y-m-d_H-i-s-u').'.'.$extension;
        $filePath = $path.DIRECTORY_SEPARATOR.$filename;

        if ($driver === 'sqlite') {
            return $this->backupSqlite($filePath);
        }

        if ($driver !== 'mysql') {
            $this->error("Database driver [{$driver}] is not supported for backups.");

            return self::FAILURE;
        }

        return $this->backupMysql($filePath, config('database.connections.'.$connectionName));
    }

    private function backupSqlite(string $filePath): int
    {
        $database = DB::connection()->getDatabaseName();
        if ($database === ':memory:') {
            $this->error('An in-memory SQLite database cannot be backed up to a persistent file.');

            return self::FAILURE;
        }

        try {
            $pdo = DB::connection()->getPdo();
            $pdo->exec('VACUUM INTO '.$pdo->quote($filePath));
        } catch (\PDOException $exception) {
            File::delete($filePath);
            $this->error('SQLite backup failed: '.$exception->getMessage());

            return self::FAILURE;
        }

        return $this->finishBackup($filePath);
    }

    private function backupMysql(string $filePath, array $connection): int
    {
        $mysqldump = config('backup.mysqldump_path');

        if (! $mysqldump || ! $connection['database'] || ! $connection['host'] || ! $connection['username']) {
            $this->error('MySQL backup configuration is incomplete.');

            return self::FAILURE;
        }

        $process = new Process([
            $mysqldump,
            '--host='.$connection['host'],
            '--user='.$connection['username'],
            '--result-file='.$filePath,
            $connection['database'],
        ]);
        $process->setTimeout(null);
        $process->run(null, ['MYSQL_PWD' => $connection['password']]);

        if (! $process->isSuccessful()) {
            File::delete($filePath);
            $this->error('MySQL backup failed: '.trim($process->getErrorOutput()));

            return self::FAILURE;
        }

        return $this->finishBackup($filePath);
    }

    private function finishBackup(string $filePath): int
    {
        if (! File::exists($filePath) || File::size($filePath) === 0) {
            File::delete($filePath);
            $this->error('Backup command completed without creating a valid backup file.');

            return self::FAILURE;
        }

        $path = dirname($filePath);
        $files = collect(File::files($path))
            ->filter(fn ($file) => preg_match('/^backup-\d{4}-\d{2}-\d{2}_\d{2}-\d{2}-\d{2}(?:-\d+)?\.(?:sql|sqlite)$/', $file->getFilename()))
            ->sortByDesc(fn ($file) => $file->getMTime());
        $files->slice(10)->each(fn ($file) => File::delete($file->getPathname()));

        $this->info('Backup created: '.basename($filePath));

        return self::SUCCESS;
    }
}
