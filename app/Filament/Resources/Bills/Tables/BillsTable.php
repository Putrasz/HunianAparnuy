<?php

namespace App\Filament\Resources\Bills\Tables;

use Filament\Forms;
use App\Models\Bill;
use Filament\Tables;
use App\Models\Kamar;
use App\Models\Penyewa;
use Filament\Tables\Table;
use Filament\Actions\Action;
use Filament\Facades\Filament;
use Illuminate\Support\Carbon;
use Filament\Actions\EditAction;
use Filament\Actions\ExportAction;
use App\Filament\Exports\BillExporter;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\Builder;
use Filament\Resources\Pages\CreateRecord;
use App\Filament\Resources\BillResource\Pages;
use App\Filament\Resources\Payments\PaymentResource;

class BillsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('penyewa.nama')->label('Penyewa'),
                TextColumn::make('kamar.harga')
                    ->label('Harga Kamar')
                    ->formatStateUsing(fn ($state) => 'Rp ' . number_format($state, 0, ',', '.')),
                TextColumn::make('listrik')
                    ->label('Listrik')
                    ->formatStateUsing(fn ($state) => 'Rp ' . number_format($state, 0, ',', '.')),
                TextColumn::make('air')
                    ->label('Air')
                    ->formatStateUsing(fn ($state) => 'Rp ' . number_format($state, 0, ',', '.')),
                TextColumn::make('denda')
                    ->label('Denda')
                    ->formatStateUsing(function ($record) {
                        $hargaKamar = $record->kamar?->harga ?? 0;
                        $dueDate = $record->due_date ? Carbon::parse($record->due_date) : null;
                        $today = Carbon::now();

                        if ($dueDate && $today->gt($dueDate)) {
                            $selisihHari = $dueDate->diffInDays($today);
                            $denda = round(0.01 * $hargaKamar * $selisihHari);
                            return 'Rp ' . number_format($denda, 0, ',', '.');
                        }
                        return 'Rp 0';
                    }),
                TextColumn::make('amount_due')
                    ->label('Total Tagihan')
                    ->formatStateUsing(function ($record) {
                        $hargaKamar = $record->kamar?->harga ?? 0;
                        $listrik = $record->listrik ?? 0;
                        $air = $record->air ?? 0;
                        $dueDate = $record->due_date ? Carbon::parse($record->due_date) : null;
                        $today = Carbon::now();

                        $denda = 0;
                        if ($dueDate && $today->gt($dueDate)) {
                            $selisihHari = $dueDate->diffInDays($today);
                            $denda = round(0.01 * $hargaKamar * $selisihHari);
                        }

                        $total = $hargaKamar + $listrik + $air + $denda;

                        return 'Rp ' . number_format($total, 0, ',', '.');
                    }),
                TextColumn::make('due_date')
                    ->label('Jatuh Tempo')
                    ->getStateUsing(function ($record) {
                        return $record->due_date
                            ? Carbon::parse($record->due_date)->locale('id')->isoFormat('D MMMM YYYY')
                            : '-';
                    }),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn ($state) => match ($state) {
                        'unpaid' => 'warning',
                        'paid' => 'success',
                        'overdue' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn ($state) => match ($state) {
                        'unpaid' => 'Belum Dibayar',
                        'paid' => 'Dibayar',
                        'overdue' => 'Terlambat',
                        default => 'Tidak Diketahui',
                    }),
            ])
            ->actions([
                EditAction::make('pay'),
                Action::make('pay')
                    ->label('Bayar')
                    ->icon('heroicon-o-credit-card')
                    ->color('success')
                    ->visible(fn (Bill $record) => $record->status === 'unpaid')
                    ->requiresConfirmation()
                    ->action(function (Bill $record, $livewire) {
                        $record->update([
                            'status' => 'paid',
                            'paid_date' => now(),
                        ]);
                        // Redirect ke halaman pembayaran (create payment) dengan bill_id
                        return redirect()->to(PaymentResource::getUrl('create', [
                            'bill_id' => $record->id,
                        ]));
                    }),
            ])
            ->headerActions([
                //
            ]);
    }
}
