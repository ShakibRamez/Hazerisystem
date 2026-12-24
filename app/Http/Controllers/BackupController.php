<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\File;

class BackupController extends Controller
{
    public function index()
    {
        $path = storage_path('app/backups');
        File::ensureDirectoryExists($path);

        $files = collect(File::files($path))
            ->sortByDesc(fn ($f) => $f->getMTime())
            ->map(fn ($f) => [
                'name' => $f->getFilename(),
                'size' => round($f->getSize() / 1024, 1) . ' KB',
                'date' => date('Y-m-d H:i', $f->getMTime()),
            ]);

        return view('backup.index', compact('files'));
    }

    // بک‌آپ دستی (کلیک دکمه)
    public function manual()
    {
        \Artisan::call('backup:database');
        return back()->with('success', 'بک‌آپ دستی با موفقیت گرفته شد.');
    }

    public function download($filename)
    {
        $path = storage_path('app/backups/' . $filename);
        abort_unless(File::exists($path), 404);
        return response()->download($path);
    }
}
