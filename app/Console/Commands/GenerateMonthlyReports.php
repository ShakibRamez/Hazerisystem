<?php

namespace App\Console\Commands;

use App\Helpers\JalaliHelper;
use App\Models\Transaction;
use App\Services\PayrollService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class GenerateMonthlyReports extends Command
{
    protected $signature = 'reports:generate-monthly';

    protected $description = 'تولید و آرشیو خودکار گزارش معاش و صورت‌حساب حسابداری (HTML قابل چاپ) برای ماه شمسی که تازه تمام شده';

    public function handle()
    {
        $path = storage_path('app/reports');
        File::ensureDirectoryExists($path);

        // یک روز قبل را مبنا قرار می‌دهیم تا مطمئن شویم داخل ماه شمسیِ تازه تمام‌شده هستیم
        [$jy, $jm] = JalaliHelper::partsFromCarbon(now()->subDay());
        $monthLabel = JalaliHelper::$monthNames[$jm].'-'.$jy;

        // --- گزارش معاش ---
        [$start, $end] = JalaliHelper::monthRange($jy, $jm);
        $report = app(PayrollService::class)->reportForMonth($jy, $jm)['rows'];
        $totalNet = array_sum(array_column($report, 'net'));
        $generatedAt = JalaliHelper::toJalali(now());

        $salaryHtml = view('exports.salary-pdf', [
            'report' => $report, 'monthLabel' => JalaliHelper::$monthNames[$jm].' '.$jy,
            'totalNet' => $totalNet, 'generatedAt' => $generatedAt,
        ])->render();

        File::put($path."/salary-{$monthLabel}.html", $salaryHtml);

        // --- صورت‌حساب حسابداری همان بازه ---
        $transactions = Transaction::with('worker')
            ->whereBetween('date', [$start->format('Y-m-d'), $end->format('Y-m-d')])
            ->orderBy('date', 'desc')->get();
        $totalIncomeAfn = $transactions->where('type', 'income')->sum(fn ($t) => $t->afn_equivalent);
        $totalExpenseAfn = $transactions->where('type', 'expense')->sum(fn ($t) => $t->afn_equivalent);

        $accountingHtml = view('exports.transactions-pdf', compact('transactions', 'totalIncomeAfn', 'totalExpenseAfn', 'generatedAt'))->render();
        File::put($path."/accounting-{$monthLabel}.html", $accountingHtml);

        // فقط ۲۴ فایل آخر (معادل یک سال) نگه داشته می‌شود
        $files = collect(File::files($path))->sortByDesc(fn ($f) => $f->getMTime());
        $files->slice(24)->each(fn ($f) => File::delete($f->getPathname()));

        $this->info("گزارش‌های ماه {$monthLabel} با موفقیت آرشیو شدند.");
    }
}
