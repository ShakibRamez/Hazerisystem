<?php

namespace App\Http\Controllers;

use App\Helpers\JalaliHelper;
use App\Models\ExchangeRate;
use App\Rules\ValidJalaliDate;
use Illuminate\Http\Request;

class ExchangeController extends Controller
{
    public function index()
    {
        $currentRate = ExchangeRate::latestRate() ?? 70; // نرخ پیش‌فرض اگر چیزی ثبت نشده باشد
        $history = ExchangeRate::orderBy('date', 'desc')->orderBy('id', 'desc')->paginate(15);

        return view('exchange.index', compact('currentRate', 'history'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'rate' => 'required|numeric|min:1',
            'jalali_date' => ['required', new ValidJalaliDate],
            'note' => 'nullable|string|max:255',
        ]);

        $data['date'] = JalaliHelper::toGregorian($data['jalali_date'])->format('Y-m-d');
        unset($data['jalali_date']);

        ExchangeRate::create($data);

        return back()->with('success', 'نرخ صرافی ثبت شد و در همه‌ی سیستم به‌عنوان نرخ روز استفاده می‌شود.');
    }
}
