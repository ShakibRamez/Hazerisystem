<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExchangeRate extends Model
{
    protected $fillable = ['date', 'rate', 'note'];

    protected $casts = ['date' => 'date'];

    public static function latestRate(): ?float
    {
        return static::orderBy('date', 'desc')->orderBy('id', 'desc')->value('rate');
    }
}
