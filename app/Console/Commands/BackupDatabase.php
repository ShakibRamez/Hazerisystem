<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class BackupDatabase extends Command
{
    protected $signature = 'backup:database';
    protected $description = 'گرفتن بک‌آپ از دیتابیس MySQL (خودکار یا دستی)';

    public function handle()
    {
        $path = storage_path('app/backups');
        File::ensureDirectoryExists($path);

        $filename = 'backup-' . now()->format('Y-m-d_H-i-s') . '.sql';
        $filePath = $path . DIRECTORY_SEPARATOR . $filename;

        $db     = config('database.connections.mysql.database');
        $user   = config('database.connections.mysql.username');
        $pass   = config('database.connections.mysql.password');
        $host   = config('database.connections.mysql.host');

        // مسیر mysqldump را در صورت نیاز اصلاح کنید (مثلاً در ویندوز/Laragon)
        $mysqldump = env('MYSQLDUMP_PATH', 'mysqldump');

        $passPart = $pass ? "-p{$pass}" : '';
        $command = "{$mysqldump} --host={$host} --user={$user} {$passPart} {$db} > \"{$filePath}\"";

        exec($command, $output, $resultCode);

        if ($resultCode !== 0 || !File::exists($filePath)) {
            $this->error('بک‌آپ‌گیری ناموفق بود. مسیر mysqldump را بررسی کنید.');
            return 1;
        }

        // فقط ۱۰ بک‌آپ آخر نگه داشته می‌شود
        $files = collect(File::files($path))->sortByDesc(fn ($f) => $f->getMTime());
        $files->slice(10)->each(fn ($f) => File::delete($f->getPathname()));

        $this->info('بک‌آپ با موفقیت ذخیره شد: ' . $filename);
        return 0;
    }
}
