<?php

namespace App\Filament\Widgets;

use App\Models\Kamar;
use App\Models\Penyewa;
use App\Models\Complaint;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use BezhanSalleh\FilamentShield\Traits\HasWidgetShield;

class StatsDashboard extends StatsOverviewWidget
{

    use HasWidgetShield;

    protected ?string $heading = 'Statistik Hunian dan Penyewa';

    protected function getStats(): array
    {
        $jumlahPenyewa = Penyewa::count();
        $jumlahKamar = Kamar::count();
        $kamarTerisi = Kamar::where('status', 'terisi')->count(); // Ganti sesuai nilai 'status' di DB Anda
        $kamarKosong = Kamar::where('status', 'kosong')->count(); // Ganti sesuai nilai 'status' di DB Anda
        $jumlahKomplain = Complaint::count(); // Tambahan

        return [
            Stat::make('Jumlah Penyewa', $jumlahPenyewa)
                ->description('Total saat ini')
                ->descriptionIcon('heroicon-m-user-group')
                ->color('success'),
            Stat::make('Kamar Kosong', $kamarKosong)
                ->description('Belum terisi')
                ->descriptionIcon('heroicon-m-home-modern')
                ->color('warning'),
            Stat::make('Kamar Terisi', $kamarTerisi)
                ->description('Sudah ditempati')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('primary'),
            Stat::make('Jumlah Komplain', $jumlahKomplain)
                ->description('Total laporan masuk')
                ->descriptionIcon('heroicon-m-exclamation-circle')
                ->color('danger'),
        ];
    }
}
