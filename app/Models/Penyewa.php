<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penyewa extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nama',
        'no_ktp',
        'tanggal_lahir',
        'alamat',
        'telepon',
        'email',
        'kamar_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function kamar()
    {
        return $this->belongsTo(Kamar::class, 'kamar_id');
    }

    public function bill()
    {
        return $this->hasMany(Bill::class);
    }

    public function complaints()
    {
        return $this->hasMany(Complaint::class);
    }

    public function checkout()
    {
        return $this->HasMany(Checkout::class);
    }

    public function history()
    {
        return $this->hasMany(History::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class, 'penyewa_id');
    }

    protected static function booted()
    {
        static::deleting(function ($penyewa) {
            if ($penyewa->kamar_id && $penyewa->kamar) {
                // Ubah status kamar menjadi 'kosong'
                $penyewa->kamar->update(['status' => 'kosong']);
            }
        });
    }

}
