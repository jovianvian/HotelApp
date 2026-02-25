<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    use HasFactory;

    protected $table = 'pembayaran';

    protected $fillable = [
        'reservasi_id',
        'metode', // TRANSFER, CASH, E-WALLET
        'jumlah',
        'status', // BELUM_BAYAR, MENUNGGU_VERIFIKASI, LUNAS, DITOLAK
        'bukti_bayar', // URL/Path Bukti Bayar
        'tanggal_bayar',
        'journal_id',
    ];

    protected $casts = [
        'tanggal_bayar' => 'datetime',
    ];

    public function reservasi()
    {
        return $this->belongsTo(Reservasi::class);
    }

    public function journal()
    {
        return $this->belongsTo(Journal::class);
    }
}
