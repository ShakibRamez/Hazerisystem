<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function index()
    {
        $companyName = Setting::get('company_name', 'سیستم حاضری و حسابداری کارگران');
        $companyPhone = Setting::get('company_phone', '');
        $companyAddress = Setting::get('company_address', '');

        return view('settings.index', compact('companyName', 'companyPhone', 'companyAddress'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'company_name' => 'required|string|max:255',
            'company_phone' => 'nullable|string|max:50',
            'company_address' => 'nullable|string|max:255',
        ]);

        foreach ($data as $key => $value) {
            Setting::set($key, $value);
        }

        return back()->with('success', 'تنظیمات با موفقیت ذخیره شد.');
    }
}
