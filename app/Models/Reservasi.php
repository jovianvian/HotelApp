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
        'kamar_id', // Note: Left for backward compatibility, but actual relation uses reservasi_kamars
        'kode_booking',
        'tanggal_checkin',
        'tanggal_checkout',
        'jumlah_tamu',
        'total_harga',
        'status_reservasi',
        'status_bayar',
        'catatan_tamu',
        // Auto-cancel & Payment Extension Fields
        'expires_at',
        'payment_type',
        'balance_due',
        'refund_status'
    ];

    protected $casts = [
        'tanggal_checkin' => 'datetime',
        'tanggal_checkout' => 'datetime',
        'expires_at' => 'datetime',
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
    
    public function guestFolios()
    {
        return $this->hasMany(GuestFolio::class);
    }

    public function overrideLogs()
    {
        return $this->hasMany(OverrideLog::class);
    }

    public function transaksiLayanan()
    {
        return $this->hasMany(TransaksiLayanan::class);
    }
}
