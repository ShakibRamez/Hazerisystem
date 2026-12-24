<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Worker extends Model
{
    use HasFactory;

    protected $fillable = [
        'full_name', 'father_name', 'nickname', 'daily_wage', 'salary_type', 'monthly_salary', 'phone', 'is_active',
    ];

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    // نام کامل نمایشی: نام تخلص
    public function getDisplayNameAttribute(): string
    {
        return trim($this->full_name . ' ' . $this->nickname);
    }

    // محاسبه معاش ناخالص: اگر ثابت باشد همان مبلغ ثابت، اگر روزمزد باشد بر اساس روزهای کاری
    public function computeGrossWage(float $totalWorkDays): float
    {
        if ($this->salary_type === 'fixed') {
            return (float) $this->monthly_salary;
        }
        return $totalWorkDays * (float) $this->daily_wage;
    }
}
