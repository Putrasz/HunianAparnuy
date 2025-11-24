<?php

namespace App\Filament\Resources\Payments\Schemas;

use App\Models\Kamar;
use App\Models\Penyewa;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;

class PaymentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Hidden::make('user_id')
                    ->default(fn() => auth()->id())
                    ->dehydrated(true)
                    ->required(),
                TextInput::make('virtual_account')
                    ->label('No Virtual Account')
                    ->default('9882500835080000')
                    ->disabled(),
                TextInput::make('nama')
                    ->label('Atas Nama'),
                TextInput::make('atas_nama')
                    ->label('Atas Nama')
                    ->default('Graha Aparna A Yani')
                    ->disabled(),
                FileUpload::make('bukti_pembayaran')
                    ->label('Bukti Pembayaran')
                    ->image()
                    ->directory('bukti-pembayaran')
                    ->disk('public'),
                Select::make('status')
                    ->label('Status')
                    ->options([
                        'pending' => 'Pending',
                        'verified' => 'Verified',
                        'rejected' => 'Rejected',
                    ])
                    ->default('pending')
                    ->disabled(fn () => Auth::user()->role !== 'admin'), // Hanya admin yang bisa ubah status
            ]);
    }
}
