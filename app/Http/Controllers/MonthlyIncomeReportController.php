<?php

namespace App\Http\Controllers;

use App\Models\Bill;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class MonthlyIncomeReportController extends Controller
{
    public function cetakPDF($bulan, $tahun)
    {
        $bills = Bill::with(['penyewa', 'kamar'])
            ->whereYear('due_date', $tahun)
            ->whereMonth('due_date', $bulan)
            ->get();

        $total = $bills->sum(function($bill) {
            return $bill->amount_due + $bill->denda + $bill->listrik + $bill->air;
        });

        $pdf = Pdf::loadView('rekap', [
            'bulan' => $bulan,
            'tahun' => $tahun,
            'bills' => $bills,
            'total' => $total,
        ]);

        return $pdf->stream('rekap.pdf')
            ->header('Cache-Control', 'no-cache, no-store, must-revalidate')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }

}
