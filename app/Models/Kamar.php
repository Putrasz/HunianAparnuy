<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kamar extends Model
{
    use HasFactory;

    protected $fillable = [
        'tower_id',
        'nomer_kamar',
        'type_kamar',
        'harga',
        'status',

    ];

    public function penyewa()
    {
        return $this->hasOne(Penyewa::class);
    }

    public function tower()
    {
        return $this->belongsTo(Tower::class, 'tower_id');
    }

    public function history()
    {
        return $this->hasMany(History::class);
    }

    public function payment()
    {
        return $this->hasMany(Payment::class);
    }

}