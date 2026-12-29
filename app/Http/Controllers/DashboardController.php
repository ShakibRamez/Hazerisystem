<?php

namespace App\Http\Controllers;

use App\Helpers\JalaliHelper;
use App\Models\Advance;
use App\Models\Attendance;
use App\Models\Transaction;
use App\Models\Worker;

class DashboardController extends Controller
{
    public function index()
    {
        $totalWorkers = Worker::where('is_active', true)->count();
        $today = now()->format('Y-m-d');

        $todayPresent = Attendance::where('date', $today)->where('status', 'present')->count();
        $todayAbsent = Attendance::where('date', $today)->where('status', 'absent')->count();
        $todayHalf = Attendance::where('date', $today)->where('status', 'half')->count();

        $allTransactions = Transaction::all();
        $balance = $allTransactions->where('type', 'income')->sum(fn ($t) => $t->afn_equivalent)
                 - $allTransactions->where('type', 'expense')->sum(fn ($t) => $t->afn_equivalent);

        $unsettledAdvances = Advance::where('is_settled', false)->sum('remaining_amount');

        [$ty, $tm] = JalaliHelper::todayParts();

        $months = [];
        $presentSeries = [];
        $incomeSeries = [];
        $expenseSeries = [];

        for ($i = 5; $i >= 0; $i--) {
            [$jy, $jm] = JalaliHelper::shiftMonth($ty, $tm, -$i);
            [$start, $end] = JalaliHelper::monthRange($jy, $jm);

            $months[] = JalaliHelper::$monthNames[$jm];
            $presentSeries[] = Attendance::whereBetween('date', [$start->format('Y-m-d'), $end->format('Y-m-d')])->where('status', 'present')->count();

            $monthTx = Transaction::whereBetween('date', [$start->format('Y-m-d'), $end->format('Y-m-d')])->get();
            $incomeSeries[] = (float) $monthTx->where('type', 'income')->sum(fn ($t) => $t->afn_equivalent);
            $expenseSeries[] = (float) $monthTx->where('type', 'expense')->sum(fn ($t) => $t->afn_equivalent);
        }

        return view('dashboard.index', compact(
            'totalWorkers', 'todayPresent', 'todayAbsent', 'todayHalf',
            'balance', 'unsettledAdvances', 'months', 'presentSeries', 'incomeSeries', 'expenseSeries'
        ));
    }
}
