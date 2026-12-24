<?php

namespace Database\Seeders;

use App\Models\Owner;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'مدیر سیستم',
            'email' => 'admin@example.com',
            'password' => Hash::make('12345678'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'مسئول حاضری',
            'email' => 'manager@example.com',
            'password' => Hash::make('12345678'),
            'role' => 'manager',
        ]);

        // حساب مالک سیستم — کاملاً جدا از ادمین/مسئول، فقط برای کنترل روشن/خاموش کردن دسترسی
        // ⚠️ حتماً این رمز را بلافاصله بعد از نصب تغییر بده و آن را با هیچ‌کس (حتی مشتری) در میان نگذار
        Owner::create([
            'username' => 'owner',
            'password' => Hash::make('ChangeThisPassword!2026'),
        ]);

        // مقادیر پیش‌فرض تنظیمات
        Setting::set('system_enabled', '1');
        Setting::set('disabled_message', 'دسترسی به این سیستم موقتاً غیرفعال شده است. لطفاً با مدیریت تماس بگیرید.');
        Setting::set('company_name', 'سیستم حاضری و حسابداری کارگران');
    }
}
