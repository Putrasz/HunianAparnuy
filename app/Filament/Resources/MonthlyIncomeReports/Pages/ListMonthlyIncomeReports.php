<?php

namespace App\Filament\Resources\MonthlyIncomeReports\Pages;

use App\Models\Bill;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Illuminate\Support\Facades\DB;
use App\Models\MonthlyIncomeReport;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use App\Filament\Resources\MonthlyIncomeReports\MonthlyIncomeReportResource;


class ListMonthlyIncomeReports extends ListRecords
{
    protected static string $resource = MonthlyIncomeReportResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
            Action::make('sync')
                ->label('Sync Rekap dari Bills')
                ->icon('heroicon-o-arrow-path')
                ->action(function () {
                    try {
                        // Ambil semua bulan/tahun unik berdasarkan paid_date (kapan dibayar)
                        $paidBills = DB::table('bills')
                            ->where('status', 'paid')
                            ->whereNotNull('paid_date')
                            ->selectRaw('YEAR(paid_date) as tahun, MONTH(paid_date) as bulan')
                            ->groupBy(DB::raw('YEAR(paid_date)'), DB::raw('MONTH(paid_date)'))
                            ->orderBy('tahun', 'asc')
                            ->orderBy('bulan', 'asc')
                            ->get();

                        $updatedCount = 0;
                        $createdCount = 0;

                        foreach ($paidBills as $billData) {
                            $tahun = $billData->tahun;
                            $bulan = $billData->bulan;

                            // Hitung total berdasarkan kapan dibayar (paid_date)
                            $total = Bill::whereYear('paid_date', $tahun)
                                ->whereMonth('paid_date', $bulan)
                                ->where('status', 'paid')
                                ->sum('amount_due');

                            // Cek apakah sudah ada record
                            $existingReport = MonthlyIncomeReport::where('tahun', $tahun)
                                ->where('bulan', $bulan)
                                ->first();

                            if ($existingReport) {
                                $existingReport->update(['total_pendapatan' => $total]);
                                $updatedCount++;
                            } else {
                                MonthlyIncomeReport::create([
                                    'tahun' => $tahun,
                                    'bulan' => $bulan,
                                    'total_pendapatan' => $total
                                ]);
                                $createdCount++;
                            }
                        }

                        $message = "Sync berhasil! ";
                        
                        if ($createdCount > 0) {
                            $message .= "Dibuat {$createdCount} rekap baru. ";
                        }

                        if ($updatedCount > 0) {
                            $message .= "Diupdate {$updatedCount} rekap.";
                        }

                        Notification::make()
                            ->title($message)
                            ->success()
                            ->send();

                    } catch (\Exception $e) {
                        Notification::make()
                            ->title('Sync gagal!')
                            ->body($e->getMessage())
                            ->danger()
                            ->send();
                    }
                })
                ->requiresConfirmation()
                ->color('primary'),
        ];
    }
}
