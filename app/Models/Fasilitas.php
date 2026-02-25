<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Fasilitas extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'fasilitas';

    protected $fillable = ['nama_fasilitas'];

    public function tipeKamars()
    {
        return $this->belongsToMany(TipeKamar::class, 'tipe_kamar_fasilitas');
    }
}
