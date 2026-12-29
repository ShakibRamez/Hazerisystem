<?php

namespace App\Http\Middleware;

use App\Models\Setting;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckSystemEnabled
{
    public function handle(Request $request, Closure $next): Response
    {
        // پنل مالک سیستم همیشه در دسترس می‌ماند، حتی وقتی سیستم برای بقیه خاموش است
        if ($request->is('owner-panel*')) {
            return $next($request);
        }

        if ($request->routeIs('locale.update')) {
            return $next($request);
        }

        $enabled = Setting::get('system_enabled', '1') === '1';

        if (!$enabled) {
            $message = Setting::get(
                'disabled_message',
                'دسترسی به این سیستم موقتاً غیرفعال شده است. لطفاً با مدیریت تماس بگیرید.'
            );

            return response()->view('system-disabled', compact('message'), 503);
        }

        return $next($request);
    }
}
