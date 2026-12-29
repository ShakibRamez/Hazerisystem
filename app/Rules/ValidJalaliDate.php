<?php

namespace App\Rules;

use App\Helpers\JalaliHelper;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Morilog\Jalali\Jalalian;

class ValidJalaliDate implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value)) {
            $fail('تاریخ شمسی نامعتبر است.');

            return;
        }

        $normalized = str_replace('-', '/', JalaliHelper::normalizeDigits(trim($value)));
        if (! preg_match('/^(\d{4})\/(\d{1,2})\/(\d{1,2})$/D', $normalized, $parts)) {
            $fail('تاریخ را به شکل سال/ماه/روز وارد کنید.');

            return;
        }

        [$year, $month, $day] = [(int) $parts[1], (int) $parts[2], (int) $parts[3]];
        if ($year < 1 || $month < 1 || $month > 12 || $day < 1 || $day > 31) {
            $fail('تاریخ شمسی نامعتبر است.');

            return;
        }

        try {
            $jalali = Jalalian::fromFormat('Y/m/d', sprintf('%04d/%02d/%02d', $year, $month, $day));
        } catch (\Exception) {
            $fail('تاریخ شمسی نامعتبر است.');

            return;
        }

        if ((int) $jalali->getYear() !== $year
            || (int) $jalali->getMonth() !== $month
            || (int) $jalali->getDay() !== $day) {
            $fail('این روز در ماه انتخاب‌شده وجود ندارد.');
        }
    }
}
