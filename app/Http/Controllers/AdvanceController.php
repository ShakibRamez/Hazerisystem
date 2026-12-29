<?php

namespace App\Http\Controllers;

use App\Helpers\JalaliHelper;
use App\Models\Advance;
use App\Models\Worker;
use App\Rules\ValidJalaliDate;
use Illuminate\Http\Request;

class AdvanceController extends Controller
{
    public function index()
    {
        $advances = Advance::with('worker')->orderBy('date', 'desc')->paginate(15);
        $workers = Worker::where('is_active', true)->orderBy('full_name')->get();

        return view('advances.index', compact('advances', 'workers'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'worker_id' => 'required|exists:workers,id',
            'amount' => 'required|numeric|min:0.01',
            'jalali_date' => ['required', new ValidJalaliDate],
            'note' => 'nullable|string|max:255',
        ]);

        $data['date'] = JalaliHelper::toGregorian($data['jalali_date'])->format('Y-m-d');
        unset($data['jalali_date']);
        $data['remaining_amount'] = $data['amount'];

        Advance::create($data);

        return back()->with('success', 'پیش‌پرداخت با موفقیت ثبت شد.');
    }

    public function settle(Advance $advance)
    {
        $advance->update(['is_settled' => true, 'remaining_amount' => 0]);

        return back()->with('success', 'پیش‌پرداخت به عنوان تسویه‌شده ثبت شد.');
    }

    public function destroy(Advance $advance)
    {
        abort_unless(auth()->user()->isAdmin(), 403, 'فقط مدیر می‌تواند حذف کند.');
        $advance->delete();

        return back()->with('success', 'رکورد حذف شد.');
    }
}
