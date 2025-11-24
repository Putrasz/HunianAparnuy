<?php

namespace App\Filament\Resources\Penyewas\Pages;

use App\Filament\Resources\Penyewas\PenyewaResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPenyewa extends EditRecord
{
    protected static string $resource = PenyewaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
