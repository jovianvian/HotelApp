<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Reservasi extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'reservasi';

    protected $fillable = [
        'user_id',
        'kode_booking',
        'tanggal_checkin',
        'tanggal_checkout',
        'total_harga',
        'status_bayar',
        'status_reservasi',
        'deleted_by',
    ];

    protected $casts = [
        'tanggal_checkin' => 'date',
        'tanggal_checkout' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function reservasiKamars()
    {
        return $this->hasMany(ReservasiKamar::class);
    }

    public function pembayaran()
    {
        return $this->hasOne(Pembayaran::class);
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }

    public function transaksiLayanan()
    {
        return $this->hasMany(TransaksiLayanan::class);
    }
}
