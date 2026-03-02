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
        'status_ketersediaan',
        'status_hk',
        'deleted_by',
    ];

    /**
     * Check if room is available for front-office checkin.
     */
    public function getIsReadyForCheckinAttribute()
    {
        return $this->status_ketersediaan === 'AVAILABLE' && in_array($this->status_hk, ['CLEAN', 'INSPECTED']);
    }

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

    public function dibersihkanOleh()
    {
        return $this->belongsTo(User::class, 'dibersihkan_oleh');
    }
}
