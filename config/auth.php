<?php

use App\Models\Owner;
use App\Models\User;

return [

    'defaults' => [
        'guard' => 'web',
        'passwords' => 'users',
    ],

    'guards' => [
        'web' => [
            'driver' => 'session',
            'provider' => 'users',
        ],

        // گارد کاملاً جدا برای پنل مالک سیستم (کنترل روشن/خاموش کردن دسترسی)
        'owner' => [
            'driver' => 'session',
            'provider' => 'owners',
        ],
    ],

    'providers' => [
        'users' => [
            'driver' => 'eloquent',
            'model' => User::class,
        ],

        'owners' => [
            'driver' => 'eloquent',
            'model' => Owner::class,
        ],
    ],

    'passwords' => [
        'users' => [
            'provider' => 'users',
            'table' => 'password_reset_tokens',
            'expire' => 60,
            'throttle' => 60,
        ],
    ],

    'password_timeout' => 10800,

    'bootstrap_accounts' => [
        'admin_name' => env('BOOTSTRAP_ADMIN_NAME', 'مدیر سیستم'),
        'admin_email' => env('BOOTSTRAP_ADMIN_EMAIL'),
        'admin_password' => env('BOOTSTRAP_ADMIN_PASSWORD'),
        'manager_name' => env('BOOTSTRAP_MANAGER_NAME', 'مسئول حاضری'),
        'manager_email' => env('BOOTSTRAP_MANAGER_EMAIL'),
        'manager_password' => env('BOOTSTRAP_MANAGER_PASSWORD'),
        'owner_username' => env('BOOTSTRAP_OWNER_USERNAME'),
        'owner_password' => env('BOOTSTRAP_OWNER_PASSWORD'),
    ],

];
