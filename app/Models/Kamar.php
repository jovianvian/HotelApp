<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Kamar extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'kamar';

    protected $fillable = [
        'tipe_kamar_id',
        'nomor_kamar',
        'lantai',
        'status', // TERSEDIA, DIBOOKING, DITEMPATI, PERAWATAN
        'status_kebersihan', // BERSIH, KOTOR, PERBAIKAN
        'deleted_by',
    ];

    public function tipeKamar()
    {
        return $this->belongsTo(TipeKamar::class);
    }

    public function reservasiKamars()
    {
        return $this->hasMany(ReservasiKamar::class);
    }

    public function tugasHousekeeping()
    {
        return $this->hasMany(TugasHousekeeping::class);
    }
}
