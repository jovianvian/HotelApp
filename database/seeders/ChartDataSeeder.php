<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Reservasi;
use App\Models\ReservasiKamar;
use App\Models\Kamar;
use App\Models\User;
use Carbon\Carbon;
use Faker\Factory as Faker;

class ChartDataSeeder extends Seeder
{
    public function run()
    {
        $faker = Faker::create('id_ID');
        
        // Ensure we have a user and kamars
        $user = User::first();
        if (!$user) {
            $user = User::create([
                'name' => 'Demo User',
                'username' => 'demo',
                'email' => 'demo@example.com',
                'password' => bcrypt('password'),
                'role_id' => 1 // Assuming 1 exists
            ]);
        }

        $kamars = Kamar::with('tipeKamar')->get();
        if ($kamars->isEmpty()) {
            $this->command->info('No Kamar found. Please run DatabaseSeeder first.');
            return;
        }

        // 1. Generate Data for "Today" (Hourly Distribution)
        // Create ~30 records for today with varied hours
        $this->command->info('Generating data for Today...');
        for ($i = 0; $i < 30; $i++) {
            $hour = rand(0, 23);
            $minute = rand(0, 59);
            $createdAt = Carbon::now()->startOfDay()->addHours($hour)->addMinutes($minute);
            
            $this->createReservasi($faker, $user, $kamars, $createdAt);
        }

        // 2. Generate Data for "This Month" (Daily Distribution)
        // Create ~100 records for this month
        $this->command->info('Generating data for This Month...');
        $daysInMonth = Carbon::now()->daysInMonth;
        for ($i = 0; $i < 100; $i++) {
            $day = rand(1, $daysInMonth);
            // Don't go into future if possible, but for charts it's okay if created_at is today or past
            // Let's stick to "past days of this month" + "today"
            $maxDay = Carbon::now()->day;
            $randomDay = rand(1, $maxDay);
            
            $createdAt = Carbon::now()->startOfMonth()->addDays($randomDay - 1)->addHours(rand(0, 23));
            
            $this->createReservasi($faker, $user, $kamars, $createdAt);
        }

        // 3. Generate Data for "Last Month" (for comparison)
        // $this->command->info('Generating data for Last Month...');
        // for ($i = 0; $i < 80; $i++) {
        //     $createdAt = Carbon::now()->subMonth()->startOfMonth()->addDays(rand(0, 28))->addHours(rand(0, 23));
        //     $this->createReservasi($faker, $user, $kamars, $createdAt);
        // }
    }

    private function createReservasi($faker, $user, $kamars, $createdAt)
    {
        $kamar = $kamars->random();
        $duration = rand(1, 3);
        $checkin = $createdAt->copy()->addDays(rand(1, 7)); // Checkin 1-7 days after booking
        $checkout = $checkin->copy()->addDays($duration);
        
        $totalHarga = $kamar->tipeKamar->harga_dasar * $duration;

        // Mostly LUNAS for revenue charts
        $statusBayar = $faker->randomElement(['LUNAS', 'LUNAS', 'LUNAS', 'BELUM_BAYAR']);
        
        // Varied status
        $statusReservasi = $faker->randomElement(['DISETUJUI', 'CHECKIN', 'CHECKOUT', 'PENDING']);
        if ($statusBayar == 'BELUM_BAYAR') {
            $statusReservasi = 'PENDING';
        }

        $reservasi = Reservasi::create([
            'user_id' => $user->id,
            'kode_booking' => 'INV-' . strtoupper($faker->bothify('##??##')) . rand(100, 999),
            'tanggal_checkin' => $checkin,
            'tanggal_checkout' => $checkout,
            'total_harga' => $totalHarga,
            'status_bayar' => $statusBayar,
            'status_reservasi' => $statusReservasi,
            'created_at' => $createdAt,
            'updated_at' => $createdAt,
        ]);

        ReservasiKamar::create([
            'reservasi_id' => $reservasi->id,
            'kamar_id' => $kamar->id,
            'harga_per_malam' => $kamar->tipeKamar->harga_dasar,
            'created_at' => $createdAt,
            'updated_at' => $createdAt,
        ]);
    }
}
