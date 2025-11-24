<?php

namespace App\Filament\Resources\Penyewas;

use App\Filament\Resources\Penyewas\Pages\CreatePenyewa;
use App\Filament\Resources\Penyewas\Pages\EditPenyewa;
use App\Filament\Resources\Penyewas\Pages\ListPenyewas;
use App\Filament\Resources\Penyewas\Schemas\PenyewaForm;
use App\Filament\Resources\Penyewas\Tables\PenyewasTable;
use App\Models\Penyewa;
use BackedEnum;
use UnitEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PenyewaResource extends Resource
{
    protected static ?string $model = Penyewa::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;
    protected static string|UnitEnum|null $navigationGroup = 'Manajemen Hunian';
    protected static ?string $navigationLabel = 'Data Penghuni';
    protected static ?string $pluralModelLabel = 'Data Penghuni';

    protected static ?string $recordTitleAttribute = 'Penyewa';

    public static function form(Schema $schema): Schema
    {
        return PenyewaForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PenyewasTable::configure($table);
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
            'index' => ListPenyewas::route('/'),
            'create' => CreatePenyewa::route('/create'),
            'edit' => EditPenyewa::route('/{record}/edit'),
        ];
    }
}
