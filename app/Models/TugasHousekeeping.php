<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TugasHousekeeping extends Model
{
    use HasFactory;

    protected $table = 'tugas_housekeeping';

    protected $fillable = [
        'kamar_id',
        'petugas_id',
        'status', // MENUNGGU, PROSES, SELESAI
        'catatan',
    ];

    public function kamar()
    {
        return $this->belongsTo(Kamar::class);
    }

    public function petugas()
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }
}
