<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransaksiLayanan extends Model
{
    use HasFactory;

    protected $table = 'transaksi_layanan';
    protected $fillable = ['reservasi_id', 'layanan_id', 'nama_layanan', 'jumlah', 'harga', 'subtotal'];

    public function reservasi()
    {
        return $this->belongsTo(Reservasi::class);
    }

    public function layanan()
    {
        return $this->belongsTo(Layanan::class);
    }
}
