<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;

class BackupController extends Controller
{
    public function index()
    {
        $path = config('backup.path');
        File::ensureDirectoryExists($path);

        $files = collect(File::files($path))
            ->sortByDesc(fn ($f) => $f->getMTime())
            ->map(fn ($f) => [
                'name' => $f->getFilename(),
                'size' => round($f->getSize() / 1024, 1).' KB',
                'date' => date('Y-m-d H:i', $f->getMTime()),
            ]);

        return view('backup.index', compact('files'));
    }

    // بک‌آپ دستی (کلیک دکمه)
    public function manual()
    {
        $exitCode = Artisan::call('backup:database');
        if ($exitCode !== 0) {
            Log::error('Manual database backup failed.', ['output' => Artisan::output()]);

            return back()->withErrors(['backup' => 'بک‌آپ ناموفق بود؛ تنظیمات دیتابیس و ابزار بک‌آپ را بررسی کنید.']);
        }

        return back()->with('success', 'بک‌آپ دستی با موفقیت گرفته شد.');
    }

    public function download($filename)
    {
        $directory = realpath(config('backup.path'));
        abort_unless($directory !== false && basename($filename) === $filename, 404);

        $path = realpath($directory.DIRECTORY_SEPARATOR.$filename);
        abort_unless(
            $path !== false
                && dirname($path) === $directory
                && preg_match('/^backup-\d{4}-\d{2}-\d{2}_\d{2}-\d{2}-\d{2}(?:-\d+)?\.(?:sql|sqlite)$/', basename($path)),
            404
        );

        return response()->download($path);
    }
}
