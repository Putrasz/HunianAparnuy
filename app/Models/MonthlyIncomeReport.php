<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MonthlyIncomeReport extends Model
{
    protected $fillable = [
        'bulan',
        'tahun',
        'total_pendapatan'
    ];
}
