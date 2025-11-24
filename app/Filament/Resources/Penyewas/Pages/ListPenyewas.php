<?php

namespace App\Filament\Resources\Penyewas\Pages;

use App\Filament\Resources\Penyewas\PenyewaResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPenyewas extends ListRecords
{
    protected static string $resource = PenyewaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
