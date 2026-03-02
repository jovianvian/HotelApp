<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Kamar;
use App\Models\Reservasi;
use App\Models\ReservasiKamar;

class TestReservasiSeeder extends Seeder
{
    public function run()
    {
        $user = User::where('email', 'tamu@gmail.com')->first();
        $kamar = Kamar::first();

        // Reservasi 1: CHECKIN, PAID
        $r1 = Reservasi::create([
            'kode_booking' => 'BK-TEST-1',
            'user_id' => $user->id,
            'tanggal_checkin' => now()->format('Y-m-d'),
            'tanggal_checkout' => now()->addDays(2)->format('Y-m-d'),
            'total_harga' => 500000,
            'status_reservasi' => 'CHECKIN',
            'status_bayar' => 'LUNAS',
            'payment_type' => 'FULL',
            'balance_due' => 0,
            'expires_at' => now()->addHour()
        ]);
        ReservasiKamar::create([
            'reservasi_id' => $r1->id,
            'kamar_id' => $kamar->id,
            'harga_per_malam' => 500000
        ]);
        
        // Reservasi 2: PENDING, UNPAID
        $r2 = Reservasi::create([
            'kode_booking' => 'BK-TEST-2',
            'user_id' => $user->id,
            'tanggal_checkin' => now()->addDays(3)->format('Y-m-d'),
            'tanggal_checkout' => now()->addDays(5)->format('Y-m-d'),
            'total_harga' => 1000000,
            'status_reservasi' => 'PENDING',
            'status_bayar' => 'BELUM_BAYAR',
            'payment_type' => 'FULL',
            'balance_due' => 1000000,
            'expires_at' => now()->addHour()
        ]);
        ReservasiKamar::create([
            'reservasi_id' => $r2->id,
            'kamar_id' => $kamar->id,
            'harga_per_malam' => 500000
        ]);
    }
}
