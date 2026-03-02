<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OverrideLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'manager_id',
        'reservasi_id',
        'action',
        'reason',
        'total_before',
        'total_after',
        'impact_amount'
    ];

    public function manager()
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    public function reservasi()
    {
        return $this->belongsTo(Reservasi::class);
    }
}
