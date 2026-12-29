<?php

namespace App\Http\Controllers;

use App\Helpers\JalaliHelper;
use App\Models\Attendance;
use App\Models\Worker;
use App\Rules\ValidJalaliDate;
use App\Services\PayrollService;
use Illuminate\Support\Facades\DB;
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
        $existing = Attendance::whereDate('date', $gregorianDate)->pluck('status', 'worker_id');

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
        $workerIds = Worker::where('is_active', true)->pluck('id');
        $isAdmin = $request->user()->isAdmin();

        DB::transaction(function () use ($request, $gregorianDate, $workerIds, $isAdmin) {
            $existing = Attendance::whereIn('worker_id', $workerIds)
                ->whereDate('date', $gregorianDate)
                ->lockForUpdate()
                ->get()
                ->keyBy('worker_id');

            foreach ($workerIds as $workerId) {
                $attendance = $existing->get($workerId);
                $status = $request->input('status.'.$workerId);

                if (! $isAdmin && $attendance && $status !== null && $status !== $attendance->status) {
                    abort(403, 'اصلاح یا پاک کردن حاضری ثبت‌شده فقط برای مدیر سیستم مجاز است.');
                }
            }

            foreach ($workerIds as $workerId) {
                $attendance = $existing->get($workerId);
                $status = $request->input('status.'.$workerId);

                if (! $isAdmin && $attendance) {
                    continue;
                }

                if ($status === null) {
                    continue;
                }

                if ($status === 'clear') {
                    $attendance?->delete();

                    continue;
                }

                if ($attendance) {
                    $attendance->update(['status' => $status]);
                } else {
                    Attendance::create([
                        'worker_id' => $workerId,
                        'date' => $gregorianDate,
                        'status' => $status,
                    ]);
                }
            }
        });

        return redirect()->route('attendance.index', ['date' => $request->jalali_date])
            ->with('success', 'حاضری روز '.$request->jalali_date.' ثبت شد.');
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

    // ذخیره یک سلول از تقویم (AJAX)
    public function toggleCell(Request $request)
    {
        $data = $request->validate([
            'worker_id' => 'required|exists:workers,id',
            'gregorian_date' => 'required|date',
            'status' => 'required|in:present,absent,half,clear',
        ]);

        return DB::transaction(function () use ($request, $data) {
            $attendance = Attendance::where('worker_id', $data['worker_id'])
                ->whereDate('date', $data['gregorian_date'])
                ->lockForUpdate()
                ->first();

            if (! $request->user()->isAdmin() && $attendance) {
                if ($data['status'] !== $attendance->status) {
                    abort(403, 'اصلاح یا پاک کردن حاضری ثبت‌شده فقط برای مدیر سیستم مجاز است.');
                }

                return response()->json(['success' => true]);
            }

            if ($data['status'] === 'clear') {
                $attendance?->delete();

                return response()->json(['success' => true, 'cleared' => true]);
            }

            if ($attendance) {
                $attendance->update(['status' => $data['status']]);
            } else {
                Attendance::create([
                    'worker_id' => $data['worker_id'],
                    'date' => $data['gregorian_date'],
                    'status' => $data['status'],
                ]);
            }

            return response()->json(['success' => true]);
        });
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
