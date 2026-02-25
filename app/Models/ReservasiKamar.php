<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReservasiKamar extends Model
{
    use HasFactory;

    protected $table = 'reservasi_kamar';

    protected $fillable = [
        'reservasi_id',
        'kamar_id',
        'harga_per_malam',
    ];

    public function reservasi()
    {
        return $this->belongsTo(Reservasi::class);
    }

    public function kamar()
    {
        return $this->belongsTo(Kamar::class);
    }
}
