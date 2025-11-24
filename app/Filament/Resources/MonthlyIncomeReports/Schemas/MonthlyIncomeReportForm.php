<?php

namespace App\Filament\Resources\MonthlyIncomeReports\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;

class MonthlyIncomeReportForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('bulan')
                    ->label('Bulan')
                    ->required()
                    ->numeric()
                    ->minValue(1)
                    ->maxValue(12),
                TextInput::make('tahun')
                    ->label('Tahun')
                    ->required()
                    ->numeric()
                    ->minValue(2000)
                    ->maxValue(9999),
                TextInput::make('total_pendapatan')
                    ->label('Total Pendapatan (Rp)')
                    ->numeric()
                    ->disabled()
                    ->helperText('Nilai ini dihitung otomatis dari data bills'),
            ]);
    }
}
