<?php

namespace Database\Seeders;

use App\Models\Owner;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use InvalidArgumentException;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = config('auth.bootstrap_accounts');
        foreach ([
            'BOOTSTRAP_ADMIN_EMAIL' => $accounts['admin_email'],
            'BOOTSTRAP_ADMIN_PASSWORD' => $accounts['admin_password'],
            'BOOTSTRAP_MANAGER_EMAIL' => $accounts['manager_email'],
            'BOOTSTRAP_MANAGER_PASSWORD' => $accounts['manager_password'],
            'BOOTSTRAP_OWNER_USERNAME' => $accounts['owner_username'],
            'BOOTSTRAP_OWNER_PASSWORD' => $accounts['owner_password'],
        ] as $key => $value) {
            if (! is_string($value) || trim($value) === '') {
                throw new InvalidArgumentException("Set {$key} in the environment before running the database seeder.");
            }
        }

        foreach (['admin_password', 'manager_password', 'owner_password'] as $key) {
            if (strlen($accounts[$key]) < 12) {
                throw new InvalidArgumentException("The configured {$key} must contain at least 12 characters.");
            }
        }

        if (! filter_var($accounts['admin_email'], FILTER_VALIDATE_EMAIL)
            || ! filter_var($accounts['manager_email'], FILTER_VALIDATE_EMAIL)
            || $accounts['admin_email'] === $accounts['manager_email']) {
            throw new InvalidArgumentException('Bootstrap account emails must be valid and distinct.');
        }

        User::updateOrCreate(
            ['email' => $accounts['admin_email']],
            [
                'name' => $accounts['admin_name'],
                'password' => Hash::make($accounts['admin_password']),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => $accounts['manager_email']],
            [
                'name' => $accounts['manager_name'],
                'password' => Hash::make($accounts['manager_password']),
                'role' => 'manager',
            ]
        );

        Owner::updateOrCreate(
            ['username' => $accounts['owner_username']],
            ['password' => Hash::make($accounts['owner_password'])]
        );

        // مقادیر پیش‌فرض تنظیمات
        Setting::set('system_enabled', '1');
        Setting::set('disabled_message', 'دسترسی به این سیستم موقتاً غیرفعال شده است. لطفاً با مدیریت تماس بگیرید.');
        Setting::set('company_name', 'سیستم حاضری و حسابداری کارگران');
    }
}
