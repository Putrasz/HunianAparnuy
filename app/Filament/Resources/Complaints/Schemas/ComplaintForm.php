<?php

namespace App\Filament\Resources\Complaints\Schemas;

use App\Models\Penyewa;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;

class ComplaintForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Hidden::make('penyewa_id')
                    ->default(function () {
                        $user = auth()->user();
                        $penyewa = Penyewa::where('user_id', $user->id)->first(); // diisi dengan penyewa yang terkait dengan user saat ini
                        return $penyewa?->id; // Gunakan null-safe jika tidak ditemukan
                    })
                    ->required(),
                TextInput::make('title')
                    ->label('Judul Komplain')
                    ->required(),
                Textarea::make('message')
                    ->label('Isi Komplain')
                    ->required(),
                Select::make('status')
                    ->label('Status')
                    ->options([
                        'pending' => 'Pending',
                        'in_progress' => 'In Progress',
                        'resolved' => 'Resolved',
                    ])
                    ->default('pending')
                    ->hidden(fn () => auth()->user()->hasRole('user')) // sembunyikan untuk user biasa
                    ->visible(fn () => auth()->user()->hasAnyRole(['admin', 'super_admin'])) // tampilkan hanya untuk admin & super_admin
                    ->required(),
            ]);
    }
}
