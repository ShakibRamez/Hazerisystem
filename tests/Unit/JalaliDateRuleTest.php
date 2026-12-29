<?php

namespace Tests\Unit;

use App\Rules\ValidJalaliDate;
use PHPUnit\Framework\TestCase;

class JalaliDateRuleTest extends TestCase
{
    public function test_valid_ascii_and_persian_dates_are_accepted(): void
    {
        $rule = new ValidJalaliDate;

        foreach (['1405/01/01', '۱۴۰۵/۰۱/۰۱'] as $date) {
            $errors = [];
            $rule->validate('date', $date, function ($message) use (&$errors) {
                $errors[] = $message;
            });

            $this->assertSame([], $errors);
        }
    }

    public function test_nonexistent_jalali_dates_are_rejected(): void
    {
        $rule = new ValidJalaliDate;
        $errors = [];

        $rule->validate('date', '1405/12/30', function ($message) use (&$errors) {
            $errors[] = $message;
        });

        $this->assertNotEmpty($errors);
    }
}
