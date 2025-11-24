<?php

namespace App\Filament\Resources\MonthlyIncomeReports\Pages;

use App\Filament\Resources\MonthlyIncomeReports\MonthlyIncomeReportResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditMonthlyIncomeReport extends EditRecord
{
    protected static string $resource = MonthlyIncomeReportResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
