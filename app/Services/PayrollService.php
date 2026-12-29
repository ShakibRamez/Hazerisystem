<?php

namespace App\Services;

use App\Helpers\JalaliHelper;
use App\Models\Advance;
use App\Models\Attendance;
use App\Models\Transaction;
use App\Models\Worker;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PayrollService
{
    public function reportForMonth(int $year, int $month): array
    {
        [$start, $end] = JalaliHelper::monthRange($year, $month);
        $workers = Worker::where('is_active', true)->orderBy('full_name')->get();
        $workerIds = $workers->modelKeys();

        $attendanceByWorker = Attendance::whereIn('worker_id', $workerIds)
            ->whereBetween('date', [$start->format('Y-m-d'), $end->format('Y-m-d')])
            ->get()
            ->groupBy('worker_id');

        $advancesByWorker = Advance::whereIn('worker_id', $workerIds)
            ->whereDate('date', '<=', $end->format('Y-m-d'))
            ->where('remaining_amount', '>', 0)
            ->get()
            ->groupBy('worker_id');

        $paymentsByWorker = Transaction::whereIn('worker_id', $workerIds)
            ->whereDate('payroll_period', $start->format('Y-m-d'))
            ->get()
            ->keyBy('worker_id');

        $monthLabel = 'معاش '.JalaliHelper::$monthNames[$month].' '.$year;
        $legacyPaymentsByWorker = Transaction::whereIn('worker_id', $workerIds)
            ->where('type', 'expense')
            ->where('category', 'معاش کارگر')
            ->where('description', $monthLabel)
            ->get()
            ->keyBy('worker_id');

        $report = [];
        foreach ($workers as $worker) {
            $records = $attendanceByWorker->get($worker->id, collect());
            $present = $records->where('status', 'present')->count();
            $half = $records->where('status', 'half')->count();
            $absent = $records->where('status', 'absent')->count();
            $totalDays = $present + ($half * 0.5);
            $gross = round($worker->computeGrossWage($totalDays), 2);

            $payment = $paymentsByWorker->get($worker->id)
                ?? $legacyPaymentsByWorker->get($worker->id);
            if ($payment && $payment->payroll_gross !== null) {
                $gross = (float) $payment->payroll_gross;
                $advance = (float) $payment->payroll_advance_deduction;
                $net = (float) $payment->amount;
            } elseif ($payment) {
                $net = (float) $payment->amount;
                $advance = max(0, round($gross - $net, 2));
            } else {
                $advance = round($advancesByWorker->get($worker->id, collect())->sum('remaining_amount'), 2);
                $net = max(0, round($gross - $advance, 2));
            }

            $report[] = [
                'worker' => $worker,
                'present' => $present,
                'half' => $half,
                'absent' => $absent,
                'totalDays' => $totalDays,
                'gross' => $gross,
                'advance' => $advance,
                'net' => $net,
                'paid' => $payment !== null,
            ];
        }

        return ['rows' => $report, 'start' => $start, 'end' => $end];
    }

    public function pay(int $workerId, int $year, int $month): bool
    {
        [$start, $end] = JalaliHelper::monthRange($year, $month);
        $period = $start->format('Y-m-d');
        $monthLabel = JalaliHelper::$monthNames[$month].' '.$year;

        try {
            return DB::transaction(function () use ($workerId, $start, $end, $period, $monthLabel) {
                $worker = Worker::where('is_active', true)->lockForUpdate()->findOrFail($workerId);

                $alreadyPaid = Transaction::where('worker_id', $worker->id)
                    ->where(function ($query) use ($period, $monthLabel) {
                        $query->whereDate('payroll_period', $period)
                            ->orWhere(function ($legacy) use ($monthLabel) {
                                $legacy->whereNull('payroll_period')
                                    ->where('type', 'expense')
                                    ->where('category', 'معاش کارگر')
                                    ->where('description', 'معاش '.$monthLabel);
                            });
                    })
                    ->exists();

                if ($alreadyPaid) {
                    throw ValidationException::withMessages([
                        'payroll' => 'معاش این کارگر برای ماه انتخاب‌شده قبلاً ثبت شده است.',
                    ]);
                }

                $records = Attendance::where('worker_id', $worker->id)
                    ->whereBetween('date', [$start->format('Y-m-d'), $end->format('Y-m-d')])
                    ->get();
                $totalDays = $records->where('status', 'present')->count()
                    + ($records->where('status', 'half')->count() * 0.5);
                $gross = round($worker->computeGrossWage($totalDays), 2);

                $advances = Advance::where('worker_id', $worker->id)
                    ->whereDate('date', '<=', $end->format('Y-m-d'))
                    ->where('remaining_amount', '>', 0)
                    ->orderBy('date')
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get();
                $deduction = min($gross, (float) $advances->sum('remaining_amount'));
                $remainingDeduction = round($deduction, 2);

                foreach ($advances as $advance) {
                    if ($remainingDeduction <= 0) {
                        break;
                    }

                    $currentRemaining = (float) $advance->remaining_amount;
                    $deducted = min(
                        $currentRemaining,
                        $remainingDeduction
                    );
                    $remaining = round($currentRemaining - $deducted, 2);
                    $advance->update([
                        'remaining_amount' => $remaining,
                        'is_settled' => $remaining === 0.0,
                    ]);
                    $remainingDeduction = round($remainingDeduction - $deducted, 2);
                }

                Transaction::create([
                    'type' => 'expense',
                    'category' => 'معاش کارگر',
                    'amount' => max(0, round($gross - $deduction, 2)),
                    'description' => 'معاش '.$monthLabel,
                    'date' => now()->format('Y-m-d'),
                    'worker_id' => $worker->id,
                    'payroll_period' => $period,
                    'payroll_gross' => $gross,
                    'payroll_advance_deduction' => $deduction,
                ]);

                return true;
            });
        } catch (UniqueConstraintViolationException) {
            return false;
        }
    }
}
