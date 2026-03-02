<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GuestFolio extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'reservasi_id',
        'keterangan',
        'jumlah',
        'harga_satuan',
        'total',
        'status',
        'created_by'
    ];

    public function reservasi()
    {
        return $this->belongsTo(Reservasi::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
