<?php

namespace App\Filament\Resources\Histories\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;

class HistoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('kamar_id')
                    ->relationship('kamar', 'nomer_kamar')
                    ->label('Kamar')
                    ->required(),
                TextInput::make('nama')->label('Nama')->required(),
                TextInput::make('telfon')->label('No Telepon')->required(),
                TextInput::make('no_ktp')->label('No KTP')->required(),
                TextInput::make('alasan_keluar')->label('Alasan')->required(),
                DatePicker::make('tanggal')
                    ->label('Tanggal Lahir')
                    ->displayFormat('d-m-Y') // Format: 13-05-2025
                    ->native(false) // Nonaktifkan date input HTML bawaan, gunakan flatpickr
                    ->closeOnDateSelection() // Supaya langsung tertutup setelah pilih
                    ->required(),
            ]);
    }
}
