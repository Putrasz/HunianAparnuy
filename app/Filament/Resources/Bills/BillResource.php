<?php

namespace App\Filament\Resources\Bills;

use UnitEnum;
use BackedEnum;
use App\Models\Bill;
use Filament\Tables\Table;
use Filament\Schemas\Schema;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Resources\Bills\Pages\EditBill;
use App\Filament\Resources\Bills\Pages\ListBills;
use App\Filament\Resources\Bills\Pages\CreateBill;
use App\Filament\Resources\Bills\Schemas\BillForm;
use App\Filament\Resources\Bills\Tables\BillsTable;

class BillResource extends Resource
{
    protected static ?string $model = Bill::class;

    protected static string | BackedEnum | null $navigationIcon = Heroicon::OutlinedDocumentCurrencyDollar;
    protected static string | UnitEnum | null $navigationGroup = 'Transaksi';
    protected static ?string $navigationLabel = 'Tagihan';
    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'Bill';
    
    /**
     * - Admin & Super Admin bisa lihat semua
     * - User hanya lihat komplain milik penyewa miliknya
     */
    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();

        // Kalau user bukan admin/super_admin, tampilkan hanya miliknya
        if (!auth()->user()->hasRole(['admin', 'super_admin'])) {
            $query->where('penyewa_id', auth()->user()->penyewa->id);
        }

        return $query;
    }

    public static function form(Schema $schema): Schema
    {
        return BillForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BillsTable::configure($table);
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
            'index' => ListBills::route('/'),
            'create' => CreateBill::route('/create'),
            'edit' => EditBill::route('/{record}/edit'),
        ];
    }
}
