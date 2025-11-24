<?php

namespace App\Filament\Resources\Kamars\Tables;

use Filament\Tables\Table;
use Filament\Actions\EditAction;
use Filament\Actions\ExportAction;
use Filament\Actions\ImportAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use App\Filament\Exports\KamarExporter;
use App\Filament\Imports\KamarImporter;



class KamarsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('tower.nama_tower')->label('Tower'),
                TextColumn::make('nomer_kamar')->label('Nomor Kamar'),
                TextColumn::make('type_kamar')->label('Tipe Kamar'),
                TextColumn::make('harga')->label('Harga')->money('IDR', true),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'terisi' => 'danger',
                        'kosong' => 'success',
                }),
            ])
            ->defaultSort('nomer_kamar', 'asc')
            ->actions([
                EditAction::make(),
            ])
            ->headerActions([
                //
            ])
            ->bulkActions([
                DeleteBulkAction::make(),
            ])
            ->searchable() // Mengaktifkan pencarian di semua kolom
            ->filters([
                SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'kosong' => 'Kosong',
                        'terisi' => 'Terisi',
                    ])

            ]);
    }
}
