<?php

namespace App\Filament\Widgets;

use App\Models\MonthlyIncomeReport;
use BezhanSalleh\FilamentShield\Traits\HasWidgetShield;
use Filament\Widgets\ChartWidget;

class BlogPostsChart extends ChartWidget
{
    use HasWidgetShield;
    protected int|string|array $columnSpan = 'full';

    protected static ?int $sort = 1;
    protected ?string $heading = 'Rekap Bulanan';

    protected function getData(): array
    {
        // Ambil data rekap dari database, urut berdasarkan bulan (1–12)
        $data = MonthlyIncomeReport::orderBy('bulan')->get();

        $labels = [];
        $totals = [];

        foreach ($data as $row) {
            $labels[] = $this->getMonthName($row->bulan) . ' ' . $row->tahun;
            $totals[] = $row->total_pendapatan;
        }

        return [
            'labels' => $labels,
            'datasets' => [
                [
                    'label' => 'Total Pendapatan',
                    'data' => $totals,
                    'backgroundColor' => 'rgba(75, 192, 192, 0.5)',
                    'borderColor' => 'rgba(75, 192, 192, 1)',
                    'fill' => true,
                    'tension' => 0.3,
                ],
            ],
        ];
    }

    protected function getType(): string
    {
        return 'line'; // Bisa diganti 'bar' kalau mau grafik batang
    }

    // Fungsi bantu untuk mengubah angka bulan menjadi nama
    private function getMonthName(int $month): string
    {
        return date('M', mktime(0, 0, 0, $month, 10)); // Jan, Feb, dst
    }
}