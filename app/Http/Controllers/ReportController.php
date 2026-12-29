<?php

namespace App\Http\Controllers;

use App\Helpers\JalaliHelper;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;

class ReportController extends Controller
{
    public function index()
    {
        [$ty, $tm] = JalaliHelper::todayParts();

        $path = storage_path('app/reports');
        File::ensureDirectoryExists($path);

        $archive = collect(File::files($path))
            ->sortByDesc(fn ($f) => $f->getMTime())
            ->map(fn ($f) => [
                'name' => $f->getFilename(),
                'size' => round($f->getSize() / 1024, 1).' KB',
                'date' => date('Y-m-d H:i', $f->getMTime()),
            ])->values();

        return view('reports.index', [
            'jy' => $ty,
            'jm' => $tm,
            'archive' => $archive,
        ]);
    }

    // تولید فوری آرشیو گزارش ماه جاری (دستی)
    public function generateNow()
    {
        Artisan::call('reports:generate-monthly');

        return back()->with('success', 'گزارش‌های ماه جاری تولید و در آرشیو ذخیره شدند.');
    }

    public function downloadArchive(string $filename)
    {
        $directory = realpath(storage_path('app/reports'));
        abort_unless($directory !== false && basename($filename) === $filename, 404);

        $path = realpath($directory.DIRECTORY_SEPARATOR.$filename);
        abort_unless(
            $path !== false
                && dirname($path) === $directory
                && preg_match('/^(?:salary|accounting)-.+\.html$/u', basename($path)),
            404
        );

        // فایل‌های html مستقیم در مرورگر باز می‌شوند تا بشود از همان‌جا چاپ کرد
        if (str_ends_with($filename, '.html')) {
            return response(File::get($path), 200, ['Content-Type' => 'text/html; charset=UTF-8']);
        }

        return response()->download($path);
    }
}
