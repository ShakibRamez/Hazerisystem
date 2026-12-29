<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Advance extends Model
{
    protected $fillable = ['worker_id', 'amount', 'remaining_amount', 'date', 'note', 'is_settled'];

    protected $casts = ['date' => 'date'];

    public function worker()
    {
        return $this->belongsTo(Worker::class);
    }
}
