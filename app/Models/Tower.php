<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tower extends Model
{
    protected $fillable = [
        'nama_tower',
        'icon'
    ];

    public function kamars()
    {
        return $this->hasMany(Kamar::class, 'tower_id', 'id');

    }
}
