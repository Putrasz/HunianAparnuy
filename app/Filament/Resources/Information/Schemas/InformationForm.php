<?php

namespace App\Filament\Resources\Information\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;

class InformationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->label('Judul Pengumuman')
                    ->required(),
                Textarea::make('content')
                    ->label('Isi Pengumuman')
                    ->required(),
            ]);
    }
}
