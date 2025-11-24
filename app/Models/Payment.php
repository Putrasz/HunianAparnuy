<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;

class Payment extends Model
{
    protected $fillable = [
        'user_id',
        'nama',
        'virtual_account',
        'atas_nama',
        'bukti_pembayaran',
        'status',
    ];

    // Relasi dengan model Bill
    public function bill(): BelongsTo
    {
        return $this->belongsTo(Bill::class);
    }

    // Relasi dengan model Penyewa
    public function penyewa(): BelongsTo
    {
        return $this->belongsTo(Penyewa::class, 'penyewa_id'); // nama kolom
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Mengatur agar user_id otomatis diisi saat membuat pembayaran
    protected static function booted()
    {
        static::creating(function ($payment) {
            // Menetapkan user_id otomatis ke pengguna yang sedang login
            if (Auth::check()) {
                $payment->user_id = Auth::id();
            }
        });
    }
}
