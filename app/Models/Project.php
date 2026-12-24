<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = ['name', 'description', 'start_date', 'end_date', 'status', 'budget'];

    protected $casts = ['start_date' => 'date', 'end_date' => 'date'];

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    // مجموع دخل این پروژه (معادل افغانی)
    public function getTotalIncomeAttribute(): float
    {
        return $this->transactions()->get()->where('type', 'income')->sum(fn ($t) => $t->afn_equivalent);
    }

    // مجموع خرج این پروژه (معادل افغانی)
    public function getTotalExpenseAttribute(): float
    {
        return $this->transactions()->get()->where('type', 'expense')->sum(fn ($t) => $t->afn_equivalent);
    }

    // سود/زیان خالص پروژه
    public function getProfitAttribute(): float
    {
        return $this->total_income - $this->total_expense;
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'active' => 'در حال اجرا',
            'completed' => 'تکمیل‌شده',
            'paused' => 'متوقف‌شده',
            default => $this->status,
        };
    }
}
