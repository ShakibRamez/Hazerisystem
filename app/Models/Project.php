<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = ['name', 'description', 'start_date', 'end_date', 'status', 'budget'];

    protected $casts = ['start_date' => 'date', 'end_date' => 'date'];

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function scopeWithFinancialTotals(Builder $query): Builder
    {
        $afnAmount = "CASE WHEN currency = 'USD' THEN amount * COALESCE(exchange_rate, 0) ELSE amount END";

        return $query->addSelect([
            'total_income' => Transaction::selectRaw("COALESCE(SUM({$afnAmount}), 0)")
                ->whereColumn('project_id', 'projects.id')
                ->where('type', 'income'),
            'total_expense' => Transaction::selectRaw("COALESCE(SUM({$afnAmount}), 0)")
                ->whereColumn('project_id', 'projects.id')
                ->where('type', 'expense'),
        ]);
    }

    // مجموع دخل این پروژه (معادل افغانی)
    public function getTotalIncomeAttribute(): float
    {
        if (! array_key_exists('total_income', $this->attributes)) {
            $amount = "CASE WHEN currency = 'USD' THEN amount * COALESCE(exchange_rate, 0) ELSE amount END";
            $this->attributes['total_income'] = $this->transactions()
                ->where('type', 'income')
                ->selectRaw("COALESCE(SUM({$amount}), 0) as aggregate")
                ->value('aggregate');
        }

        return (float) $this->attributes['total_income'];
    }

    // مجموع خرج این پروژه (معادل افغانی)
    public function getTotalExpenseAttribute(): float
    {
        if (! array_key_exists('total_expense', $this->attributes)) {
            $amount = "CASE WHEN currency = 'USD' THEN amount * COALESCE(exchange_rate, 0) ELSE amount END";
            $this->attributes['total_expense'] = $this->transactions()
                ->where('type', 'expense')
                ->selectRaw("COALESCE(SUM({$amount}), 0) as aggregate")
                ->value('aggregate');
        }

        return (float) $this->attributes['total_expense'];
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
