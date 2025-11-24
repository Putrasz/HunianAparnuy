<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MonthlyIncomeReportController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/rekap/cetak/{bulan}/{tahun}', [MonthlyIncomeReportController::class, 'cetakPDF'])
    ->name('rekap.cetak');