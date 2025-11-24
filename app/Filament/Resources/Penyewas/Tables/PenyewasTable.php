<?php

namespace App\Filament\Resources\Penyewas\Tables;

use Carbon\Carbon;
use Filament\Tables\Table;
use Filament\Actions\EditAction;
use Filament\Tables\Filters\Filter;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Illuminate\Database\Eloquent\Builder;

class PenyewasTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')->label('Username Penyewa'),
                TextColumn::make('user.email')->label('Email'),
                TextColumn::make('kamar.nomer_kamar')->label('Kamar'),
                TextColumn::make('nama')->label('Nama Penyewa'),
                TextColumn::make('no_ktp')->label('No. KTP'),
                TextColumn::make('alamat')->label('Alamat')->limit(50),
                TextColumn::make('telepon')->label('Telepon'),
                TextColumn::make('tanggal_lahir')
                    ->label('Tanggal Lahir')
                    ->sortable()
                    ->getStateUsing(function ($record) {
                        return $record->tanggal_lahir
                            ? Carbon::parse($record->tanggal_lahir)->locale('id')->isoFormat('D MMMM YYYY')
                            : '-';
                    }),
            ])
            ->defaultSort('created_at', 'desc')  // digunakan untuk sorting default
            ->filters([
                // Filter untuk pencarian berdasarkan nama
                Filter::make('search_by_name')
                    ->label('Cari Nama')
                    ->form([
                        TextInput::make('nama')
                            ->label('Nama Penyewa')
                            ->placeholder('Cari Nama...'),
                    ])
                    ->query(function (Builder $query, array $data) {
                        if (!empty($data['nama'])) {
                            $query->where('nama', 'like', '%' . $data['nama'] . '%');
                        }
                    }),

                // Filter untuk pencarian berdasarkan kamar
                Filter::make('search_by_kamar')
                    ->label('Cari Kamar')
                    ->form([
                        TextInput::make('nomer_kamar')
                            ->label('Nomor Kamar')
                            ->placeholder('Cari Nomor Kamar...'),
                    ])
                    ->query(function (Builder $query, array $data) {
                        if (!empty($data['nomer_kamar'])) {
                            $query->whereHas('kamar', function ($query) use ($data) {
                                $query->where('nomer_kamar', 'like', '%' . $data['nomer_kamar'] . '%');
                            });
                        }
                    }),
                // Filter untuk pencarian berdasarkan no_ktp
                Filter::make('search_by_no_ktp')
                    ->label('Cari No. KTP')
                    ->form([
                        TextInput::make('no_ktp')
                            ->label('No. KTP')
                            ->placeholder('Cari No. KTP...'),
                    ])
                    ->query(function (Builder $query, array $data) {
                        if (!empty($data['no_ktp'])) {
                            $query->where('no_ktp', 'like', '%' . $data['no_ktp'] . '%');
                        }
                    }),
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
