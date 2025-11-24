<?php

namespace App\Filament\Resources\Payments\Tables;

use App\Models\Payment;
use Filament\Tables\Table;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Illuminate\Support\Facades\Auth;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\ImageColumn;

class PaymentsTable
{
    public static function configure(Table $table): Table
    {
        $user = Auth::user();
        
        return $table
            ->columns([
                TextColumn::make('user.name')
                    ->label('Nama Penyewa'),
                TextColumn::make('virtual_account')->label('VA'),
                TextColumn::make('atas_nama')->label('Atas Nama'),
                ImageColumn::make('bukti_pembayaran')
                    ->label('Bukti Pembayaran')
                    ->disk('public')
                    ->url(fn ($record) => asset('storage/' . $record->bukti_pembayaran))
                    ->openUrlInNewTab(),
                BadgeColumn::make('status')->colors([
                    'primary' => 'pending',
                    'success' => 'verified',
                    'danger' => 'rejected',
                ]),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([])
            ->actions([
                EditAction::make()->visible(fn () => $user->role === 'admin'),
                DeleteAction::make()->visible(fn () => in_array($user->role, ['admin', 'user'])),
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
