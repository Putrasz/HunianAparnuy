<?php

namespace App\Filament\Resources\MonthlyIncomeReports;

use App\Filament\Resources\MonthlyIncomeReports\Pages\CreateMonthlyIncomeReport;
use App\Filament\Resources\MonthlyIncomeReports\Pages\EditMonthlyIncomeReport;
use App\Filament\Resources\MonthlyIncomeReports\Pages\ListMonthlyIncomeReports;
use App\Filament\Resources\MonthlyIncomeReports\Schemas\MonthlyIncomeReportForm;
use App\Filament\Resources\MonthlyIncomeReports\Tables\MonthlyIncomeReportsTable;
use App\Models\MonthlyIncomeReport;
use BackedEnum;
use UnitEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class MonthlyIncomeReportResource extends Resource
{
    protected static ?string $model = MonthlyIncomeReport::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChartBar;
    protected static string|UnitEnum|null $navigationGroup = 'Transaksi';
    protected static ?string $navigationLabel = 'Rekap Pendapatan Bulanan';
    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'MonthlyIncomeReport';

    public static function form(Schema $schema): Schema
    {
        return MonthlyIncomeReportForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MonthlyIncomeReportsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListMonthlyIncomeReports::route('/'),
            'create' => CreateMonthlyIncomeReport::route('/create'),
            'edit' => EditMonthlyIncomeReport::route('/{record}/edit'),
        ];
    }
}
