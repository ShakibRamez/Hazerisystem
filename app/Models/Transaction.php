<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'type', 'category', 'amount', 'currency', 'exchange_rate', 'description', 'date', 'worker_id', 'project_id',
    ];

    protected $casts = ['date' => 'date'];

    public function worker()
    {
        return $this->belongsTo(Worker::class);
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    // معادل مبلغ به افغانی (اگر ارز دالر باشد بر اساس نرخ تبدیل محاسبه می‌شود)
    public function getAfnEquivalentAttribute(): float
    {
        if ($this->currency === 'USD') {
            return round((float) $this->amount * (float) $this->exchange_rate, 2);
        }
        return (float) $this->amount;
    }
}
