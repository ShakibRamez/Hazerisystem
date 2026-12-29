<?php

namespace App\Helpers;

use Carbon\Carbon;
use Morilog\Jalali\Jalalian;

class JalaliHelper
{
    public static array $monthNames = [
        1 => 'حمل', 2 => 'ثور', 3 => 'جوزا', 4 => 'سرطان',
        5 => 'اسد', 6 => 'سنبله', 7 => 'میزان', 8 => 'عقرب',
        9 => 'قوس', 10 => 'جدی', 11 => 'دلو', 12 => 'حوت',
    ];

    // میلادی → شمسی (نمایش)
    public static function toJalali(string|Carbon $date, string $format = 'Y/m/d'): string
    {
        $carbon = $date instanceof Carbon ? $date : Carbon::parse($date);

        return Jalalian::fromCarbon($carbon)->format($format);
    }

    // شمسی → میلادی (ذخیره در دیتابیس)
    public static function toGregorian(string $jalaliDate): Carbon
    {
        // ورودی به فرم Y/m/d یا Y-m-d پذیرفته می‌شود؛ صفر ابتدایی خودکار اضافه می‌شود
        $normalized = str_replace('-', '/', trim(self::normalizeDigits($jalaliDate)));
        $parts = explode('/', $normalized);

        if (count($parts) !== 3) {
            throw new \InvalidArgumentException("فرمت تاریخ شمسی نامعتبر است: {$jalaliDate}");
        }

        [$y, $m, $d] = $parts;
        $formatted = sprintf('%04d/%02d/%02d', (int) $y, (int) $m, (int) $d);

        return Jalalian::fromFormat('Y/m/d', $formatted)->toCarbon();
    }

    public static function normalizeDigits(string $value): string
    {
        return strtr($value, [
            '۰' => '0', '۱' => '1', '۲' => '2', '۳' => '3', '۴' => '4',
            '۵' => '5', '۶' => '6', '۷' => '7', '۸' => '8', '۹' => '9',
            '٠' => '0', '١' => '1', '٢' => '2', '٣' => '3', '٤' => '4',
            '٥' => '5', '٦' => '6', '٧' => '7', '٨' => '8', '٩' => '9',
        ]);
    }

    // آیا سال شمسی کبیسه است (تقریب مرسوم ۳۳ ساله)
    public static function isLeapYear(int $year): bool
    {
        $r = $year % 33;

        return in_array($r, [1, 5, 9, 13, 17, 22, 26, 30]);
    }

    // تعداد روزهای یک ماه شمسی
    public static function daysInMonth(int $year, int $month): int
    {
        if ($month <= 6) {
            return 31;
        }
        if ($month <= 11) {
            return 30;
        }

        return self::isLeapYear($year) ? 30 : 29;
    }

    // تاریخ امروز به شمسی: [year, month, day]
    public static function todayParts(): array
    {
        $j = Jalalian::now();

        return [(int) $j->getYear(), (int) $j->getMonth(), (int) $j->getDay()];
    }

    // سال/ماه/روز شمسی از یک تاریخ میلادی دلخواه
    public static function partsFromCarbon(Carbon $date): array
    {
        $j = Jalalian::fromCarbon($date);

        return [(int) $j->getYear(), (int) $j->getMonth(), (int) $j->getDay()];
    }

    // شروع و پایان یک ماه شمسی به میلادی
    public static function monthRange(int $year, int $month): array
    {
        $days = self::daysInMonth($year, $month);
        $start = self::toGregorian(sprintf('%04d/%02d/%02d', $year, $month, 1));
        $end = self::toGregorian(sprintf('%04d/%02d/%02d', $year, $month, $days));

        return [$start, $end, $days];
    }

    // یک ماه شمسی قبل‌تر از سال/ماه داده‌شده (برای نمودار ۶ ماه اخیر)
    public static function shiftMonth(int $year, int $month, int $offset): array
    {
        $total = ($year * 12 + ($month - 1)) + $offset;
        $newYear = intdiv($total, 12);
        $newMonth = ($total % 12) + 1;

        return [$newYear, $newMonth];
    }
}
