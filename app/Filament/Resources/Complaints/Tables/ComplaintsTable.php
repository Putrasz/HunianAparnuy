<?php

namespace App\Filament\Resources\Complaints\Tables;

use Carbon\Carbon;
use Filament\Tables\Table;
use Filament\Actions\EditAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Columns\TextColumn;

class ComplaintsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('penyewa.nama')->label('Penyewa'),
                TextColumn::make('title')->label('Judul'),
                TextColumn::make('message')->label('Pesan')->limit(50),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'danger',
                        'in_progress' => 'warning',
                        'approved' => 'success',
                }),
                TextColumn::make('created_at')
                ->label('Tanggal')
                ->getStateUsing(function ($record) {
                    // Mengatur format tanggal menggunakan Carbon
                    return Carbon::parse($record->created_at)->locale('id')->isoFormat('D MMMM YYYY HH:mm'); // Format tanggal Indonesia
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
