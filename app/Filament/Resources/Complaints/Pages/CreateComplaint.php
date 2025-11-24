<?php

namespace App\Filament\Resources\Complaints\Pages;

use App\Models\Penyewa;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use App\Filament\Resources\Complaints\ComplaintResource;

class CreateComplaint extends CreateRecord
{
    protected static string $resource = ComplaintResource::class;
}

