<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockPrice extends Model
{
    protected $fillable = [
        'company',
        'date',
        'price'
    ];

    protected $casts = [
        'date' => 'date',
        'price' => 'decimal:2'
    ];
}
