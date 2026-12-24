<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = ['worker_id', 'date', 'status', 'note'];

    protected $casts = ['date' => 'date'];

    public function worker()
    {
        return $this->belongsTo(Worker::class);
    }

    // ضریب محاسبه معاش: حاضر=1، نیم روز=0.5، غایب=0
    public static function factorFor(string $status): float
    {
        return match ($status) {
            'present' => 1,
            'half' => 0.5,
            default => 0,
        };
    }
}
