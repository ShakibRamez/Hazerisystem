<?php

namespace App\Http\Controllers;

use App\Helpers\JalaliHelper;
use App\Models\Advance;
use App\Models\Project;
use App\Models\Transaction;
use App\Models\Worker;
use App\Services\PayrollService;
use App\Support\CsvFormulaGuard;
use Illuminate\Http\Request;

class ExportController extends Controller
{
    private function buildSalaryReport(int $jy, int $jm): array
    {
        return app(PayrollService::class)->reportForMonth($jy, $jm)['rows'];
    }

    private function csvResponse(string $filename, array $headers, \Closure $rowsCallback)
    {
        return response()->streamDownload(function () use ($headers, $rowsCallback) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF"); // BOM تا اکسل فارسی را درست بخواند
            $this->writeCsvRow($handle, $headers);
            $rowsCallback($handle);
            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function writeCsvRow($handle, array $values): void
    {
        fputcsv($handle, array_map([CsvFormulaGuard::class, 'sanitize'], $values));
    }

    private function selectedMonth(Request $request): array
    {
        [$todayYear, $todayMonth] = JalaliHelper::todayParts();
        $month = $request->validate([
            'jy' => 'sometimes|integer|between:1,9999',
            'jm' => 'sometimes|integer|between:1,12',
        ]);

        return [
            (int) ($month['jy'] ?? $todayYear),
            (int) ($month['jm'] ?? $todayMonth),
        ];
    }

    // ==================== گزارش معاش ====================
    public function salaryExcel(Request $request)
    {
        [$jy, $jm] = $this->selectedMonth($request);
        $report = $this->buildSalaryReport($jy, $jm);

        return $this->csvResponse("salary-report-{$jy}-{$jm}.csv",
            ['کارگر', 'نام پدر', 'نوع حقوق', 'روز حاضر', 'نیم‌روز', 'روز غایب', 'معاش ناخالص', 'کسر پیش‌پرداخت', 'معاش خالص'],
            function ($handle) use ($report) {
                foreach ($report as $row) {
                    $this->writeCsvRow($handle, [
                        $row['worker']->full_name.' '.$row['worker']->nickname,
                        $row['worker']->father_name,
                        $row['worker']->salary_type === 'fixed' ? 'ثابت' : 'روزمزد',
                        $row['present'], $row['half'], $row['absent'],
                        $row['gross'], $row['advance'], $row['net'],
                    ]);
                }
            }
        );
    }

    public function salaryPdf(Request $request)
    {
        [$jy, $jm] = $this->selectedMonth($request);

        $report = $this->buildSalaryReport($jy, $jm);
        $monthLabel = JalaliHelper::$monthNames[$jm].' '.$jy;
        $totalNet = array_sum(array_column($report, 'net'));
        $generatedAt = JalaliHelper::toJalali(now());

        return view('exports.salary-pdf', compact('report', 'monthLabel', 'totalNet', 'generatedAt'));
    }

    // ==================== حسابداری ====================
    public function transactionsExcel()
    {
        $transactions = Transaction::with('worker')->orderBy('date', 'desc')->get();

        return $this->csvResponse('transactions.csv',
            ['تاریخ (شمسی)', 'نوع', 'کتگوری', 'ارز', 'مبلغ', 'معادل افغانی', 'توضیحات', 'کارگر مرتبط'],
            function ($handle) use ($transactions) {
                foreach ($transactions as $t) {
                    $this->writeCsvRow($handle, [
                        JalaliHelper::toJalali($t->date),
                        $t->type === 'income' ? 'دخل' : 'خرج',
                        $t->category,
                        $t->currency ?? 'AFN',
                        $t->amount,
                        $t->afn_equivalent,
                        $t->description,
                        $t->worker->full_name ?? '-',
                    ]);
                }
            }
        );
    }

    public function transactionsPdf()
    {
        $transactions = Transaction::with('worker')->orderBy('date', 'desc')->get();
        $totalIncomeAfn = $transactions->where('type', 'income')->sum(fn ($t) => $t->afn_equivalent);
        $totalExpenseAfn = $transactions->where('type', 'expense')->sum(fn ($t) => $t->afn_equivalent);
        $generatedAt = JalaliHelper::toJalali(now());

        return view('exports.transactions-pdf', compact('transactions', 'totalIncomeAfn', 'totalExpenseAfn', 'generatedAt'));
    }

    // ==================== کارگران ====================
    public function workersExcel()
    {
        $workers = Worker::orderBy('full_name')->get();

        return $this->csvResponse('workers-list.csv',
            ['نام', 'نام پدر', 'تخلص', 'نوع حقوق', 'مبلغ', 'شماره تماس', 'وضعیت'],
            function ($handle) use ($workers) {
                foreach ($workers as $w) {
                    $this->writeCsvRow($handle, [
                        $w->full_name, $w->father_name, $w->nickname,
                        $w->salary_type === 'fixed' ? 'ثابت' : 'روزمزد',
                        $w->salary_type === 'fixed' ? $w->monthly_salary : $w->daily_wage,
                        $w->phone, $w->is_active ? 'فعال' : 'غیرفعال',
                    ]);
                }
            }
        );
    }

    public function workersPdf()
    {
        $workers = Worker::orderBy('full_name')->get();
        $generatedAt = JalaliHelper::toJalali(now());

        return view('exports.workers-pdf', compact('workers', 'generatedAt'));
    }

    // ==================== پیش‌پرداخت ====================
    public function advancesExcel()
    {
        $advances = Advance::with('worker')->orderBy('date', 'desc')->get();

        return $this->csvResponse('advances-list.csv',
            ['کارگر', 'مبلغ اصلی', 'مانده', 'تاریخ (شمسی)', 'توضیحات', 'وضعیت'],
            function ($handle) use ($advances) {
                foreach ($advances as $a) {
                    $this->writeCsvRow($handle, [
                        ($a->worker->full_name ?? '-').' '.($a->worker->nickname ?? ''),
                        $a->amount,
                        $a->remaining_amount,
                        JalaliHelper::toJalali($a->date),
                        $a->note,
                        $a->is_settled ? 'تسویه‌شده' : 'در انتظار کسر',
                    ]);
                }
            }
        );
    }

    public function advancesPdf()
    {
        $advances = Advance::with('worker')->orderBy('date', 'desc')->get();
        $generatedAt = JalaliHelper::toJalali(now());

        return view('exports.advances-pdf', compact('advances', 'generatedAt'));
    }

    // ==================== پروژه ====================
    public function projectExcel(Project $project)
    {
        $transactions = $project->transactions()->with('worker')->orderBy('date', 'desc')->get();

        return $this->csvResponse('project-'.$project->id.'.csv',
            ['تاریخ (شمسی)', 'نوع', 'کتگوری', 'مبلغ', 'معادل افغانی', 'توضیحات'],
            function ($handle) use ($transactions) {
                foreach ($transactions as $t) {
                    $this->writeCsvRow($handle, [
                        JalaliHelper::toJalali($t->date),
                        $t->type === 'income' ? 'دخل' : 'خرج',
                        $t->category,
                        $t->amount.' '.$t->currency,
                        $t->afn_equivalent,
                        $t->description,
                    ]);
                }
            }
        );
    }

    public function projectPdf(Project $project)
    {
        $project = Project::withFinancialTotals()->findOrFail($project->id);
        $transactions = $project->transactions()->with('worker')->orderBy('date', 'desc')->get();
        $generatedAt = JalaliHelper::toJalali(now());

        return view('exports.project-pdf', compact('project', 'transactions', 'generatedAt'));
    }
}
