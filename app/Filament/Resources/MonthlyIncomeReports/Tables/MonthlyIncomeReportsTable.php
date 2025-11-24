<?php

namespace App\Filament\Resources\MonthlyIncomeReports\Tables;

use Filament\Tables\Table;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Columns\TextColumn;

class MonthlyIncomeReportsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('bulan')
                    ->label('Bulan')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('tahun')
                    ->label('Tahun')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('total_pendapatan')
                    ->label('Total Pendapatan')
                    ->money('idr')
                    ->sortable()
                    ->searchable(),
            ])
            ->defaultSort('tahun', 'desc')
            ->defaultSort('bulan', 'asc')
            ->actions([
                EditAction::make(),
                Action::make('cetak_pdf')
                    ->label('Cetak PDF')
                    ->icon('heroicon-o-printer')
                    ->url(fn ($record) => route('rekap.cetak', [
                        'bulan' => $record->bulan,
                        'tahun' => $record->tahun,
                    ]))
                    ->openUrlInNewTab(),
            ])
            ->bulkActions([
                DeleteBulkAction::make(),
            ])
            ->filters([
                //
            ]);
    }
}
