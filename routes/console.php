<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// بک‌آپ خودکار از دیتابیس، هر شب ساعت ۲۳:۰۰
Schedule::command('backup:database')->dailyAt('23:00');

// آرشیو خودکار گزارش‌های ماهانه (تقریباً اول هر ماه شمسی)
Schedule::command('reports:generate-monthly')->monthlyOn(1, '00:30');
