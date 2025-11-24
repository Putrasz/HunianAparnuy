<?php

namespace App\Filament\Resources\Penyewas\Schemas;

use App\Models\User;
use App\Models\Kamar;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;

class PenyewaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
            Select::make('user_id')
                ->label('Username Penyewa')
                ->searchable()
                ->options(User::all()->pluck('name', 'id')->filter(fn($value) => !is_null($value) && $value !== '')->toArray())
                ->required(),
            Select::make('kamar_id')
                ->label('Kamar')
                ->options(Kamar::where('status', 'kosong')->pluck('nomer_kamar', 'id')->toArray())
                ->afterStateUpdated(function ($state) {
                    $kamar = Kamar::find($state);
                    if ($kamar) {
                        $kamar->update(['status' => 'terisi']);
                    }
                }), 
            TextInput::make('nama')->label('Nama')->required(),
            TextInput::make('no_ktp')->label('No. KTP')->unique(ignoreRecord: true)->required(),
            TextInput::make('alamat')->label('Alamat')->nullable(),
            TextInput::make('telepon')->label('Telepon')->nullable(),
            Select::make('user.email')
                ->label('Email Penyewa')
                ->searchable()
                ->options(User::all()->pluck('email', 'id')->filter(fn($value) => !is_null($value) && $value !== '')->toArray())
                ->required(),
            DatePicker::make('tanggal_lahir')
                ->label('Tanggal Lahir')
                ->displayFormat('d-m-Y') // Format: 13-05-2025
                ->native(false) // Nonaktifkan date input HTML bawaan, gunakan flatpickr
                ->closeOnDateSelection() // Supaya langsung tertutup setelah pilih
                ->required(),
            ]);
    }
}
