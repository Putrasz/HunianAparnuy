<?php

namespace App\Filament\Resources\Checkouts;

use UnitEnum;
use BackedEnum;
use App\Models\Checkout;
use Filament\Tables\Table;
use Filament\Schemas\Schema;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Resources\Checkouts\Pages\EditCheckout;
use App\Filament\Resources\Checkouts\Pages\ListCheckouts;
use App\Filament\Resources\Checkouts\Pages\CreateCheckout;
use App\Filament\Resources\Checkouts\Schemas\CheckoutForm;
use App\Filament\Resources\Checkouts\Tables\CheckoutsTable;

class CheckoutResource extends Resource
{
    protected static ?string $model = Checkout::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedArrowLeftStartOnRectangle;
    protected static string|UnitEnum|null $navigationGroup = 'Manajemen Hunian';
    protected static ?string $navigationLabel = 'Checkout';

    protected static ?string $recordTitleAttribute = 'Checkout';

    public static function form(Schema $schema): Schema
    {
        return CheckoutForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CheckoutsTable::configure($table);
    }

    /**
     * - Admin & Super Admin bisa lihat semua
     * - User hanya lihat komplain milik penyewa miliknya
     */
    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();

        // Kalau user bukan admin/super_admin, tampilkan hanya complaint miliknya
        if (!auth()->user()->hasRole(['admin', 'super_admin'])) {
            $query->where('penyewa_id', auth()->user()->penyewa->id);
        }

        return $query;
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
            'index' => ListCheckouts::route('/'),
            'create' => CreateCheckout::route('/create'),
            'edit' => EditCheckout::route('/{record}/edit'),
        ];
    }
}
