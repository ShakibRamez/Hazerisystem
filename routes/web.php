<?php

use App\Http\Controllers\AdvanceController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\BackupController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExchangeController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\Owner\OwnerAccountController;
use App\Http\Controllers\Owner\OwnerAuthController;
use App\Http\Controllers\Owner\OwnerPanelController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\UserAccountController;
use App\Http\Controllers\WorkerController;
use Illuminate\Support\Facades\Route;

// ==================== پنل مالک سیستم (کاملاً جدا، رمز و ورود مستقل) ====================
Route::prefix('owner-panel')->name('owner.')->group(function () {
    Route::middleware('guest:owner')->group(function () {
        Route::get('/login', [OwnerAuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [OwnerAuthController::class, 'login'])->name('login.submit')->middleware('throttle:6,1');
    });
    Route::middleware(['auth:owner', 'account.active:owner'])->group(function () {
        Route::get('/', [OwnerPanelController::class, 'index'])->name('dashboard');
        Route::post('/toggle', [OwnerPanelController::class, 'toggle'])->name('toggle');
        Route::resource('accounts', OwnerAccountController::class)
            ->parameters(['accounts' => 'owner'])
            ->except(['show']);
        Route::patch('/accounts/{owner}/status', [OwnerAccountController::class, 'toggleStatus'])->name('accounts.status');
        Route::post('/logout', [OwnerAuthController::class, 'logout'])->name('logout');
    });
});

// ورود / خروج
Route::post('/locale', [LocaleController::class, 'update'])->name('locale.update');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.submit')->middleware('throttle:6,1');
});
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

Route::redirect('/', '/dashboard');

// همه صفحات زیر نیاز به ورود دارند
Route::middleware(['auth', 'account.active:web'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // کارگران
    Route::resource('workers', WorkerController::class)->except(['show']);

    // حاضری
    Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance.index');
    Route::post('/attendance', [AttendanceController::class, 'store'])->name('attendance.store');
    Route::get('/attendance/calendar', [AttendanceController::class, 'calendar'])->name('attendance.calendar');
    Route::post('/attendance/toggle', [AttendanceController::class, 'toggleCell'])->name('attendance.toggle');
    Route::get('/attendance/report', [AttendanceController::class, 'report'])->name('attendance.report');
    Route::post('/attendance/pay-salary', [AttendanceController::class, 'paySalary'])->name('attendance.pay-salary');

    // پیش‌پرداخت / قرض
    Route::get('/advances', [AdvanceController::class, 'index'])->name('advances.index');
    Route::post('/advances', [AdvanceController::class, 'store'])->name('advances.store');
    Route::patch('/advances/{advance}/settle', [AdvanceController::class, 'settle'])->name('advances.settle');
    Route::delete('/advances/{advance}', [AdvanceController::class, 'destroy'])->name('advances.destroy');

    // حسابداری
    Route::get('/accounting', [TransactionController::class, 'index'])->name('accounting.index');
    Route::post('/accounting', [TransactionController::class, 'store'])->name('accounting.store');
    Route::delete('/accounting/{transaction}', [TransactionController::class, 'destroy'])->name('accounting.destroy');

    // پروژه‌ها
    Route::resource('projects', ProjectController::class);
    Route::get('/export/project-excel/{project}', [ExportController::class, 'projectExcel'])->name('export.project-excel');
    Route::get('/export/project-pdf/{project}', [ExportController::class, 'projectPdf'])->name('export.project-pdf');

    // خروجی Excel / PDF
    Route::get('/export/salary-excel', [ExportController::class, 'salaryExcel'])->name('export.salary-excel');
    Route::get('/export/salary-pdf', [ExportController::class, 'salaryPdf'])->name('export.salary-pdf');
    Route::get('/export/transactions-excel', [ExportController::class, 'transactionsExcel'])->name('export.transactions-excel');
    Route::get('/export/transactions-pdf', [ExportController::class, 'transactionsPdf'])->name('export.transactions-pdf');
    Route::get('/export/workers-excel', [ExportController::class, 'workersExcel'])->name('export.workers-excel');
    Route::get('/export/workers-pdf', [ExportController::class, 'workersPdf'])->name('export.workers-pdf');
    Route::get('/export/advances-excel', [ExportController::class, 'advancesExcel'])->name('export.advances-excel');
    Route::get('/export/advances-pdf', [ExportController::class, 'advancesPdf'])->name('export.advances-pdf');

    // مرکز گزارش‌ها (شامل آرشیو خودکار ماهانه)
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::post('/reports/generate-now', [ReportController::class, 'generateNow'])->name('reports.generate-now');
    Route::get('/reports/archive/{filename}', [ReportController::class, 'downloadArchive'])->name('reports.download-archive');

    // صرافی
    Route::get('/exchange', [ExchangeController::class, 'index'])->name('exchange.index');
    Route::post('/exchange', [ExchangeController::class, 'store'])->name('exchange.store');

    // بک‌آپ - فقط مدیر (admin)
    Route::middleware('role:admin')->group(function () {
        Route::resource('user-accounts', UserAccountController::class)
            ->parameters(['user-accounts' => 'user'])
            ->except(['show']);
        Route::patch('/user-accounts/{user}/status', [UserAccountController::class, 'toggleStatus'])->name('user-accounts.status');

        Route::get('/backup', [BackupController::class, 'index'])->name('backup.index');
        Route::post('/backup/manual', [BackupController::class, 'manual'])->name('backup.manual');
        Route::get('/backup/download/{filename}', [BackupController::class, 'download'])->name('backup.download');

        // تنظیمات عمومی سیستم
        Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
        Route::post('/settings', [SettingsController::class, 'update'])->name('settings.update');
    });
});
