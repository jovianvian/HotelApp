<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;

    protected $fillable = ['reservasi_id', 'nomor_invoice', 'total_tagihan', 'status', 'issued_at'];

    protected $casts = [
        'issued_at' => 'datetime',
    ];

    public function reservasi()
    {
        return $this->belongsTo(Reservasi::class);
    }
}
