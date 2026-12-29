<?php

namespace App\Http\Controllers;

use App\Helpers\JalaliHelper;
use App\Models\Attendance;
use App\Models\Worker;
use App\Rules\ValidJalaliDate;
use App\Services\PayrollService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class AttendanceController extends Controller
{
    // نمایش حاضری روزانه (تاریخ به شمسی)
    public function index(Request $request)
    {
        if ($request->filled('date')) {
            $request->validate(['date' => ['string', new ValidJalaliDate]]);
        }

        [$ty, $tm, $td] = JalaliHelper::todayParts();
        $jalaliDate = $request->get('date', sprintf('%04d/%02d/%02d', $ty, $tm, $td));
        $gregorianDate = JalaliHelper::toGregorian($jalaliDate)->format('Y-m-d');

        $workers = Worker::where('is_active', true)->orderBy('full_name')->get();
        $existing = Attendance::where('date', $gregorianDate)->pluck('status', 'worker_id');

        return view('attendance.index', compact('workers', 'jalaliDate', 'existing'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'jalali_date' => ['required', new ValidJalaliDate],
            'status' => 'nullable|array',
            'status.*' => 'nullable|in:present,absent,half,clear',
        ]);

        $gregorianDate = JalaliHelper::toGregorian($request->jalali_date)->format('Y-m-d');

        foreach (Worker::where('is_active', true)->pluck('id') as $workerId) {
            $status = $request->status[$workerId] ?? null;

            if ($status === null || $status === 'clear') {
                // اگر گزینه‌ای انتخاب نشده یا «پاک کردن» زده شده، رکورد حذف می‌شود
                Attendance::where('worker_id', $workerId)->where('date', $gregorianDate)->delete();

                continue;
            }

            if (! in_array($status, ['present', 'absent', 'half'])) {
                continue;
            }

            Attendance::updateOrCreate(
                ['worker_id' => $workerId, 'date' => $gregorianDate],
                ['status' => $status]
            );
        }

        return redirect()->route('attendance.index', ['date' => $request->jalali_date])
            ->with('success', 'حاضری روز '.$request->jalali_date.' ثبت شد. هرگاه اشتباهی ثبت شود، همین‌جا دوباره اصلاح کنید.');
    }

    // تقویم ماهانه شمسی
    public function calendar(Request $request)
    {
        [$ty, $tm] = JalaliHelper::todayParts();
        $month = $request->validate([
            'jy' => 'sometimes|integer|between:1,9999',
            'jm' => 'sometimes|integer|between:1,12',
        ]);
        $jy = (int) ($month['jy'] ?? $ty);
        $jm = (int) ($month['jm'] ?? $tm);

        [$start, , $daysInMonth] = JalaliHelper::monthRange($jy, $jm);

        $workers = Worker::where('is_active', true)->orderBy('full_name')->get();

        $endGregorian = $start->copy()->addDays($daysInMonth - 1);
        $records = Attendance::whereBetween('date', [$start->format('Y-m-d'), $endGregorian->format('Y-m-d')])->get();

        // ماتریس [worker_id][روز شمسی] = status
        $matrix = [];
        $startTs = strtotime($start->format('Y-m-d').' 00:00:00 UTC');
        foreach ($records as $r) {
            $recTs = strtotime($r->date->format('Y-m-d').' 00:00:00 UTC');
            $dayIndex = (int) round(($recTs - $startTs) / 86400) + 1; // شماره روز در ماه شمسی
            $matrix[$r->worker_id][$dayIndex] = $r->status;
        }

        return view('attendance.calendar', [
            'workers' => $workers,
            'jy' => $jy,
            'jm' => $jm,
            'monthName' => JalaliHelper::$monthNames[$jm],
            'daysInMonth' => $daysInMonth,
            'matrix' => $matrix,
            'startGregorian' => $start,
        ]);
    }

    // ذخیره یک سلول از تقویم (AJAX) - هم برای مدیر و هم مسئول قابل استفاده
    public function toggleCell(Request $request)
    {
        $request->validate([
            'worker_id' => 'required|exists:workers,id',
            'gregorian_date' => 'required|date',
            'status' => 'required|in:present,absent,half,clear',
        ]);

        if ($request->status === 'clear') {
            Attendance::where('worker_id', $request->worker_id)
                ->where('date', $request->gregorian_date)
                ->delete();

            return response()->json(['success' => true, 'cleared' => true]);
        }

        Attendance::updateOrCreate(
            ['worker_id' => $request->worker_id, 'date' => $request->gregorian_date],
            ['status' => $request->status]
        );

        return response()->json(['success' => true]);
    }

    // گزارش ماهانه حاضری + محاسبه معاش (ثابت یا روزمزد)
    public function report(Request $request)
    {
        [$ty, $tm] = JalaliHelper::todayParts();
        $month = $request->validate([
            'jy' => 'sometimes|integer|between:1,9999',
            'jm' => 'sometimes|integer|between:1,12',
        ]);
        $jy = (int) ($month['jy'] ?? $ty);
        $jm = (int) ($month['jm'] ?? $tm);

        $report = app(PayrollService::class)->reportForMonth($jy, $jm)['rows'];

        return view('attendance.report', [
            'report' => $report,
            'jy' => $jy,
            'jm' => $jm,
            'monthName' => JalaliHelper::$monthNames[$jm],
        ]);
    }

    public function paySalary(Request $request, PayrollService $payroll)
    {
        $data = $request->validate([
            'worker_id' => 'required|exists:workers,id',
            'jy' => 'required|integer|min:1|max:9999',
            'jm' => 'required|integer|between:1,12',
        ]);

        try {
            $paid = $payroll->pay((int) $data['worker_id'], (int) $data['jy'], (int) $data['jm']);
        } catch (ValidationException $exception) {
            return back()->withErrors($exception->errors());
        }

        if (! $paid) {
            return back()->withErrors(['payroll' => 'معاش این کارگر برای ماه انتخاب‌شده قبلاً ثبت شده است.']);
        }

        return back()->with('success', 'معاش کارگر در حسابداری ثبت شد.');
    }
}
