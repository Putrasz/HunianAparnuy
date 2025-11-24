<?php

namespace App\Filament\Resources\Bills\Schemas;

use Carbon\Carbon;
use App\Models\Kamar;
use App\Models\Penyewa;
use Filament\Schemas\Schema;
use Filament\Facades\Filament;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;

class BillForm
{
    public static function configure(Schema $schema): Schema
    {
        $user = Filament::auth()->user();
        $isAdmin = $user->hasRole('admin');

        $recalculateTotal = function (callable $get, callable $set) {
            $kamar = Kamar::find($get('kamar_id'));
            $hargaKamar = (int) $kamar?->harga ?? 0;

            $listrik = (int) $get('listrik');
            $air = (int) $get('air');

            $dueDate = $get('due_date') ? Carbon::parse($get('due_date')) : null;
            $today = Carbon::now();

            $denda = 0;
            if ($dueDate && $today->gt($dueDate)) {
                $selisihHari = $dueDate->diffInDays($today);
                $denda = round(0.01 * $hargaKamar * $selisihHari);
            }

            $total = $hargaKamar + $listrik + $air + $denda;

            $set('denda', $denda);
            $set('amount_due', $total);
        };

        return $schema
            ->components([
            $isAdmin
                ? Select::make('penyewa_id')
                ->label('Penyewa')
                ->searchable()
                ->getSearchResultsUsing(fn (string $search) => 
                Penyewa::where('nama', 'like', "%{$search}%")
                ->limit(20)
                ->pluck('nama', 'id')
                )
                ->getOptionLabelUsing(fn ($value) => 
                Penyewa::find($value)?->nama
                )
                ->required()
                ->reactive()
                ->afterStateUpdated(function ($state, $set) {
                    $kamarId = Penyewa::find($state)?->kamar_id;
                    if ($kamarId) {
                    $set('kamar_id', $kamarId);
                    }
                })

            : Hidden::make('penyewa_id')
                ->default(fn () => Penyewa::where('user_id', auth()->id())->value('id'))
                ->required(),

            Hidden::make('kamar_id')
                ->default(fn (callable $get) => Penyewa::find($get('penyewa_id'))?->kamar_id)
                ->required(),

            // Biaya listrik dihitung otomatis
            TextInput::make('listrik')
                ->label('Biaya Listrik')
                ->numeric()
                ->default(0)
                ->disabled()
                ->dehydrated(),

            // Biaya air dihitung otomatis
            TextInput::make('air')
                ->label('Biaya Air')
                ->numeric()
                ->default(0)
                ->disabled()
                ->dehydrated(),

            TextInput::make('denda')
                ->label('Denda')
                ->numeric()
                ->default(0)
                ->disabled(),

            TextInput::make('amount_due')
                ->label('Total Tagihan')
                ->numeric()
                ->default(0)
                ->disabled(),

            // Stan listrik & air
            TextInput::make('stan_awal_listrik')->label('Stan Awal Listrik')->numeric()->nullable()->disabled(!$isAdmin),
            TextInput::make('stan_akhir_listrik')->label('Stan Akhir Listrik')->numeric()->nullable()->disabled(!$isAdmin)
                ->afterStateUpdated(function (callable $get, callable $set) use ($recalculateTotal) {
                    $awal = (int) $get('stan_awal_listrik');
                    $akhir = (int) $get('stan_akhir_listrik');

                    if ($akhir > $awal) {
                        $pemakaian = $akhir - $awal;
                        $set('listrik', $pemakaian * 1500);
                    } else {
                        $set('listrik', 0);
                    }

                    $recalculateTotal($get, $set);
                }),

            TextInput::make('stan_awal_air')->label('Stan Awal Air')->numeric()->nullable()->disabled(!$isAdmin),
            TextInput::make('stan_akhir_air')->label('Stan Akhir Air')->numeric()->nullable()->disabled(!$isAdmin)
                ->afterStateUpdated(function (callable $get, callable $set) use ($recalculateTotal) {
                    $awal = (int) $get('stan_awal_air');
                    $akhir = (int) $get('stan_akhir_air');

                    if ($akhir > $awal) {
                        $pemakaian = $akhir - $awal;
                        $set('air', $pemakaian * 1000);
                    } else {
                        $set('air', 0);
                    }

                    $recalculateTotal($get, $set);
                }),

            DatePicker::make('due_date')
                ->label('Tanggal Jatuh Tempo')
                ->displayFormat('d-m-Y')
                ->native(false)
                ->closeOnDateSelection()
                ->required()
                ->disabled(!$isAdmin)
                ->reactive()
                ->afterStateUpdated($recalculateTotal),

            DatePicker::make('paid_date')
                ->label('Tanggal Pembayaran')
                ->displayFormat('d-m-Y')
                ->native(false)
                ->closeOnDateSelection()
                ->nullable()
                ->required()
                ->disabled(!$isAdmin),

            Select::make('status')
                ->label('Status')
                ->options([
                    'unpaid' => 'Belum Dibayar',
                    'paid' => 'Dibayar',
                    'overdue' => 'Terlambat',
                ])
                ->default('unpaid')
                ->disabled(!$isAdmin),

            TextInput::make('payment_method')
                ->label('Metode Pembayaran')
                ->default('9882500835080000')
                ->disabled(fn () => auth()->user()->role !== 'admin')
                ->required(),

            FileUpload::make('receipt')
                ->label('Bukti Pembayaran')
                ->directory('receipts')
                ->preserveFilenames()
                ->visibility('private')
                ->acceptedFileTypes(['image/*', 'application/pdf'])
                ->nullable()
                ->reactive()
                ->afterStateUpdated(function ($state, $set) use ($isAdmin) {
                    if (!$isAdmin && $state) {
                        $set('status', 'paid');
                        $set('paid_date', Carbon::now());
                    }
                })
                ->hidden() // <= menyembunyikan untuk semua

            ]);
    }
}
