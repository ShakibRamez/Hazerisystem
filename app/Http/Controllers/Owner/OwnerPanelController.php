<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class OwnerPanelController extends Controller
{
    public function index()
    {
        $enabled = Setting::get('system_enabled', '1') === '1';
        $message = Setting::get('disabled_message', 'دسترسی به این سیستم موقتاً غیرفعال شده است. لطفاً با مدیریت تماس بگیرید.');

        return view('owner.dashboard', compact('enabled', 'message'));
    }

    public function toggle(Request $request)
    {
        $request->validate([
            'action' => 'required|in:enable,disable',
            'message' => 'nullable|string|max:500',
        ]);

        Setting::set('system_enabled', $request->action === 'enable' ? '1' : '0');

        if ($request->filled('message')) {
            Setting::set('disabled_message', $request->message);
        }

        return back()->with('success', $request->action === 'enable'
            ? 'سیستم فعال شد و کاربران دوباره دسترسی دارند.'
            : 'سیستم غیرفعال شد. تا وقتی خودت دوباره فعالش نکنی، هیچ‌کس (ادمین یا مسئول) نمی‌تواند وارد شود.');
    }
}
