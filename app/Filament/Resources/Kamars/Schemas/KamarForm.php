<?php

namespace App\Filament\Resources\Kamars\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;

class KamarForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
            Select::make('tower_id')
                ->label('Tower')
                ->relationship('tower', 'nama_tower') // Pastikan kolom 'nama_tower' ada di tabel 'towers'
                ->searchable()
                ->required()
                ->getOptionLabelFromRecordUsing(fn ($record) => $record->nama_tower ?? 'Nama Tidak Diketahui'), // Menambahkan fallback jika 'nama_tower' kosong
            TextInput::make('nomer_kamar')
                ->label('Nomor Kamar')
                ->required(),
            TextInput::make('type_kamar')
                ->label('Tipe Kamar')
                ->required(),
            TextInput::make('harga')
                ->label('Harga')
                ->prefix('Rp')
                ->numeric()
                ->required()
                ->step(1000),
            Select::make('status')
                ->label('Status')
                ->options([
                    'kosong' => 'Kosong',
                    'terisi' => 'Terisi',
                ])
                ->default('kosong')
                ->required(),
            ]);
    }
}
