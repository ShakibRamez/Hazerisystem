<?php

namespace App\Http\Controllers;

use App\Helpers\JalaliHelper;
use App\Models\ExchangeRate;
use App\Models\Project;
use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaction::query()->with(['worker', 'project'])->orderBy('date', 'desc');

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        if ($request->filled('project_id')) {
            $query->where('project_id', $request->project_id);
        }

        $transactions = $query->paginate(20)->withQueryString();

        // مجموع‌ها بر اساس معادل افغانی محاسبه می‌شوند (حتی اگر برخی تراکنش‌ها دالری باشند)
        $all = Transaction::all();
        $totalIncome  = $all->where('type', 'income')->sum(fn ($t) => $t->afn_equivalent);
        $totalExpense = $all->where('type', 'expense')->sum(fn ($t) => $t->afn_equivalent);
        $balance = $totalIncome - $totalExpense;

        // مجموع‌های جداگانه دالری فقط برای اطلاع
        $totalIncomeUsd  = $all->where('type', 'income')->where('currency', 'USD')->sum('amount');
        $totalExpenseUsd = $all->where('type', 'expense')->where('currency', 'USD')->sum('amount');

        $currentRate = ExchangeRate::latestRate() ?? 70;
        $projects = Project::orderBy('name')->get();

        return view('accounting.index', compact(
            'transactions', 'totalIncome', 'totalExpense', 'balance', 'totalIncomeUsd', 'totalExpenseUsd', 'currentRate', 'projects'
        ));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'type' => 'required|in:income,expense',
            'category' => 'nullable|string|max:255',
            'currency' => 'required|in:AFN,USD',
            'amount' => 'required|numeric|min:0.01',
            'exchange_rate' => 'nullable|numeric|min:1',
            'description' => 'nullable|string|max:500',
            'jalali_date' => 'required|string',
            'project_id' => 'nullable|exists:projects,id',
        ]);

        if ($data['currency'] === 'USD' && empty($data['exchange_rate'])) {
            return back()->withErrors(['exchange_rate' => 'برای تراکنش دالری، نرخ تبدیل الزامی است.'])->withInput();
        }

        $data['date'] = JalaliHelper::toGregorian($data['jalali_date'])->format('Y-m-d');
        unset($data['jalali_date']);

        if ($data['currency'] === 'AFN') {
            $data['exchange_rate'] = null;
        }

        $transaction = Transaction::create($data);

        // اگر تراکنش از داخل صفحه‌ی یک پروژه ثبت شده بود، به همان پروژه برگرد
        if (!empty($data['project_id'])) {
            return redirect()->route('projects.show', $data['project_id'])->with('success', 'تراکنش برای این پروژه ثبت شد.');
        }

        return redirect()->route('accounting.index')->with('success', 'تراکنش با موفقیت ثبت شد.');
    }

    public function destroy(Transaction $transaction)
    {
        abort_unless(auth()->user()->isAdmin(), 403, 'فقط مدیر می‌تواند تراکنش را حذف کند.');
        $transaction->delete();
        return back()->with('success', 'تراکنش حذف شد.');
    }
}
