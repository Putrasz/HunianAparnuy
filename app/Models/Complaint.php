<?php

namespace App\Models;

use Spatie\Permission\Traits\HasRoles;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Complaint extends Model
{
    use HasFactory, HasRoles;

    protected $fillable = [
    'penyewa_id',
    'title',
    'message',
    'status',
];

public function penyewa()
{
    return $this->belongsTo(Penyewa::class);
}

}
