<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use App\Models\Kamar;

class Bill extends Model
{
    use HasFactory;

    protected $fillable = [
        'penyewa_id',
        'kamar_id',
        'amount_due',
        'denda',
        'listrik',
        'air',
        'stan_awal_listrik',
        'stan_akhir_listrik',
        'stan_awal_air',
        'stan_akhir_air',
        'due_date',
        'paid_date',
        'status',
        'payment_method',
        'receipt',
    ];

    public $timestamps = false;

    protected $casts = [
        'due_date' => 'date',
        'paid_date' => 'date',
        'listrik' => 'integer',
        'air' => 'integer',
        'denda' => 'integer',
        'amount_due' => 'integer',
    ];

    protected static function booted()
    {
        static::saving(function ($bill) {
            $kamar = Kamar::find($bill->kamar_id);
            $hargaKamar = (int) ($kamar?->harga ?? 0);

            $listrik = (int) $bill->listrik;
            $air = (int) $bill->air;

            $denda = 0;
            if ($bill->due_date && now()->gt($bill->due_date)) {
                $selisihHari = now()->diffInDays($bill->due_date);
                $denda = (int) round(0.01 * $hargaKamar * $selisihHari);
            }

            $bill->denda = $denda; // Simpan angka asli
            $bill->amount_due = $hargaKamar + $listrik + $air + $denda; // Simpan angka asli
        });
    }

    // Accessor: agar bisa pakai $bill->total
    public function getTotalAttribute()
    {
        $hargaKamar = (int) ($this->kamar->harga ?? 0);
        $listrik = (int) $this->listrik;
        $air = (int) $this->air;
        $denda = (int) $this->denda;

        return $hargaKamar + $listrik + $air + $denda;
    }

    public function penyewa()
    {
        return $this->belongsTo(Penyewa::class);
    }

    public function kamar()
    {
        return $this->belongsTo(Kamar::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

}
