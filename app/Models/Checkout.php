<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Checkout extends Model
{
    use HasFactory;

    protected $fillable = [
        'penyewa_id',
        'reason',
        'status',
    ];    

    public function penyewa()
    {
        return $this->belongsTo(Penyewa::class);
    }

    public function approve()
    {
        // Set status menjadi approved dan update status kamar menjadi kosong
        $this->update(['status' => 'approved']);

        // Mengubah status kamar yang terkait menjadi 'kosong'
        $this->penyewa->kamar->update(['status' => 'kosong']);
    }
}
