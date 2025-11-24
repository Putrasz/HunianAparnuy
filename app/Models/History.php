<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class History extends Model
{
    use HasFactory;

    protected $fillable = [
        'penyewa_id',
        'kamar_id',
        'nama',
        'telfon',
        'no_ktp',
        'tanggal',
        'alasan_keluar',
    ];

    // Relasi ke Penyewa
    public function penyewa()
    {
        return $this->belongsTo(Penyewa::class);
    }

    // Relasi ke Kamar
    public function kamar()
    {
        return $this->belongsTo(Kamar::class);
    }
}
