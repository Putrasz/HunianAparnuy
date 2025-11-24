<?php

namespace App\Filament\Resources\Histories\Tables;

use Carbon\Carbon;
use Filament\Tables\Table;
use Filament\Actions\EditAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Columns\TextColumn;

class HistoriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('kamar.nomer_kamar')
                    ->label('Kamar'), // Menampilkan nama kamar
                TextColumn::make('nama')
                    ->label('Nama'),
                TextColumn::make('telfon')
                    ->label('No Telepon'),
                TextColumn::make('no_ktp')
                    ->label('No KTP'),
                TextColumn::make('tanggal')
                    ->label('Tanggal Keluar')                  
                    ->sortable()
                    ->getStateUsing(function ($record) {
                        return $record->tanggal
                            ? Carbon::parse($record->tanggal)->locale('id')->isoFormat('D MMMM YYYY')
                            : '-';
                }),
                TextColumn::make('alasan_keluar')->label('Alasan Keluar')->wrap(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
