<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TipeKamar extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'tipe_kamar';

    protected $fillable = [
        'nama_tipe',
        'kapasitas',
        'harga_dasar',
        'deskripsi',
        'foto',
    ];

    public function kamars()
    {
        return $this->hasMany(Kamar::class);
    }

    public function fasilitas()
    {
        return $this->belongsToMany(Fasilitas::class, 'tipe_kamar_fasilitas');
    }
}
