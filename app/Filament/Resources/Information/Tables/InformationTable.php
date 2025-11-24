<?php

namespace App\Filament\Resources\Information\Tables;

use Carbon\Carbon;
use Filament\Tables\Table;
use Filament\Actions\EditAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Columns\TextColumn;

class InformationTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->label('Judul')
                    ->sortable(),
                TextColumn::make('content')
                    ->label('Isi Pengumuman')
                    ->limit(50)
                    ->sortable(),
                TextColumn::make('created_at')
                ->label('Tanggal')
                ->getStateUsing(function ($record) {
                    // Mengatur format tanggal indonesia menggunakan Carbon
                    return Carbon::parse($record->created_at)->locale('id')->isoFormat('D MMMM YYYY HH:mm');
                }),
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
