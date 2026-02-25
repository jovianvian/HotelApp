<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\User;
use App\Models\TipeKamar;
use App\Models\Kamar;
use App\Models\Fasilitas;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 0. Seed Permissions
        $this->call(PermissionSeeder::class);

        // 1. Roles & Assign Permissions
        $roles = [
            'Super Admin' => [
                'deskripsi' => 'Akses penuh ke seluruh sistem',
                'permissions' => ['*'] // Wildcard for all
            ],
            'Admin' => [
                'deskripsi' => 'Manajemen operasional hotel',
                'permissions' => [
                    'user.view', 'user.create', 'user.edit',
                    'room.view', 'room.create', 'room.edit', 'room.delete', 'room.update_status',
                    'reservation.view', 'reservation.create', 'reservation.edit', 'reservation.delete', 'reservation.approve', 'reservation.checkin', 'reservation.checkout',
                    'payment.view', 'payment.verify',
                    'report.view', 'system.log.view'
                ]
            ],
            'Resepsionis' => [
                'deskripsi' => 'Operasional tamu harian',
                'permissions' => [
                    'user.view', 'user.create', 'user.edit', // Data Tamu
                    'room.view', // Status Kamar (View Only)
                    'reservation.view', 'reservation.create', 'reservation.edit', 'reservation.approve', 'reservation.checkin', 'reservation.checkout', 'reservation.cancel', // Reservasi
                    'payment.view', // Print Invoice
                ]
            ],
            'Housekeeping' => [
                'deskripsi' => 'Status & kebersihan kamar',
                'permissions' => [
                    'room.view', 'room.update_status', // List Kamar & Update status
                    'reservation.view', // To see checkouts today
                ]
            ],
            'Keuangan' => [
                'deskripsi' => 'Pembayaran & Laporan Keuangan',
                'permissions' => [
                    'reservation.view',
                    'payment.view', 'payment.create', 'payment.verify', 'payment.export', // Verifikasi Pembayaran & Invoice
                    'report.view', 'report.export', // Laporan & Jurnal
                ]
            ],
            'Tamu' => [
                'deskripsi' => 'Pengguna umum/pelanggan',
                'permissions' => [
                    'reservation.create',
                    'reservation.view'
                ]
            ],
            'Owner' => [
                'deskripsi' => 'Monitoring & Strategi (Read-only strategic)',
                'permissions' => [
                    'report.view', 'report.export', 
                    'system.log.view',
                    'reservation.view', 'room.view', 'payment.view' // Read only access to core modules
                ]
            ],
            'Manager' => [
                'deskripsi' => 'Kontrol operasional & Override',
                'permissions' => [
                    'user.view', 'user.create', 'user.edit',
                    'room.view', 'room.create', 'room.edit', 'room.delete', 'room.update_status', 'room.price.override',
                    'reservation.view', 'reservation.create', 'reservation.edit', 'reservation.delete', 'reservation.approve', 'reservation.checkin', 'reservation.checkout', 'reservation.cancel', 'reservation.discount.approve',
                    'payment.view', 'payment.create', 'payment.verify', 'payment.export', 'payment.refund.approve',
                    'report.view', 'report.export',
                    'system.log.view',
                ]
            ],
        ];

        foreach ($roles as $roleName => $data) {
            $role = Role::firstOrCreate(
                ['nama_level' => $roleName],
                ['deskripsi' => $data['deskripsi']]
            );

            // Assign Permissions
            if (isset($data['permissions'])) {
                if ($data['permissions'] === ['*']) {
                    // All permissions
                    $role->permissions()->sync(\App\Models\Permission::all());
                } else {
                    // Specific permissions
                    $permissionIds = \App\Models\Permission::whereIn('nama_permission', $data['permissions'])->pluck('id');
                    $role->permissions()->sync($permissionIds);
                }
            }
        }

        $superAdminRole = Role::where('nama_level', 'Super Admin')->first();
        $adminRole = Role::where('nama_level', 'Admin')->first();
        $resepsionisRole = Role::where('nama_level', 'Resepsionis')->first();
        $tamuRole = Role::where('nama_level', 'Tamu')->first();
        $housekeepingRole = Role::where('nama_level', 'Housekeeping')->first();
        $keuanganRole = Role::where('nama_level', 'Keuangan')->first();
        $ownerRole = Role::where('nama_level', 'Owner')->first();
        $managerRole = Role::where('nama_level', 'Manager')->first();

        // 2. Users
        // Super Admin
        User::updateOrCreate(
            ['username' => 'superadmin'],
            [
                'email' => 'superadmin@hotelapp.com',
                'nama_lengkap' => 'Super Administrator',
                'role_id' => $superAdminRole->id,
                'no_hp' => '081234567890',
                'password' => Hash::make('password'),
                'status_aktif' => 'AKTIF',
            ]
        );

        // Owner
        User::updateOrCreate(
            ['username' => 'owner'],
            [
                'email' => 'owner@hotelapp.com',
                'nama_lengkap' => 'Pemilik Hotel',
                'role_id' => $ownerRole->id,
                'no_hp' => '081111111111',
                'password' => Hash::make('password'),
                'status_aktif' => 'AKTIF',
            ]
        );

        // Manager
        User::updateOrCreate(
            ['username' => 'manager'],
            [
                'email' => 'manager@hotelapp.com',
                'nama_lengkap' => 'General Manager',
                'role_id' => $managerRole->id,
                'no_hp' => '082222222222',
                'password' => Hash::make('password'),
                'status_aktif' => 'AKTIF',
            ]
        );

        // Admin Operasional
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'email' => 'admin@hotelapp.com',
                'nama_lengkap' => 'Admin Operasional',
                'role_id' => $adminRole->id,
                'no_hp' => '081234567891',
                'password' => Hash::make('password'),
                'status_aktif' => 'AKTIF',
            ]
        );

        // Resepsionis
        User::updateOrCreate(
            ['username' => 'resepsionis'],
            [
                'email' => 'resepsionis@hotelapp.com',
                'nama_lengkap' => 'Resepsionis Hotel',
                'role_id' => $resepsionisRole->id,
                'no_hp' => '081234567892',
                'password' => Hash::make('password'),
                'status_aktif' => 'AKTIF',
            ]
        );

        // Housekeeping
        User::updateOrCreate(
            ['username' => 'housekeeping'],
            [
                'email' => 'housekeeping@hotelapp.com',
                'nama_lengkap' => 'Staff Kebersihan',
                'role_id' => $housekeepingRole->id,
                'no_hp' => '081234567893',
                'password' => Hash::make('password'),
                'status_aktif' => 'AKTIF',
            ]
        );

        // Keuangan
        User::updateOrCreate(
            ['username' => 'keuangan'],
            [
                'email' => 'keuangan@hotelapp.com',
                'nama_lengkap' => 'Staff Keuangan',
                'role_id' => $keuanganRole->id,
                'no_hp' => '081234567894',
                'password' => Hash::make('password'),
                'status_aktif' => 'AKTIF',
            ]
        );

        // Tamu
        User::updateOrCreate(
            ['username' => 'tamu'],
            [
                'email' => 'tamu@hotelapp.com',
                'nama_lengkap' => 'Tamu Hotel',
                'role_id' => $tamuRole->id,
                'no_hp' => '089876543210',
                'password' => Hash::make('password'),
                'status_aktif' => 'AKTIF',
            ]
        );

        // 3. Tipe Kamar & Fasilitas
        $wifi = Fasilitas::firstOrCreate(['nama_fasilitas' => 'WiFi Gratis']);
        $ac = Fasilitas::firstOrCreate(['nama_fasilitas' => 'AC']);
        $tv = Fasilitas::firstOrCreate(['nama_fasilitas' => 'Smart TV']);
        $breakfast = Fasilitas::firstOrCreate(['nama_fasilitas' => 'Sarapan']);
        $bathtub = Fasilitas::firstOrCreate(['nama_fasilitas' => 'Bathtub']);

        // Standard
        $standard = TipeKamar::firstOrCreate(
            ['nama_tipe' => 'Standard Room'],
            [
                'kapasitas' => 2,
                'harga_dasar' => 350000,
                'deskripsi' => 'Kamar nyaman dengan fasilitas dasar untuk istirahat anda.',
            ]
        );
        $standard->fasilitas()->syncWithoutDetaching([$wifi->id, $ac->id, $tv->id]);

        // Deluxe
        $deluxe = TipeKamar::firstOrCreate(
            ['nama_tipe' => 'Deluxe Room'],
            [
                'kapasitas' => 2,
                'harga_dasar' => 550000,
                'deskripsi' => 'Kamar lebih luas dengan pemandangan kota dan sarapan.',
            ]
        );
        $deluxe->fasilitas()->syncWithoutDetaching([$wifi->id, $ac->id, $tv->id, $breakfast->id]);

        // Suite
        $suite = TipeKamar::firstOrCreate(
            ['nama_tipe' => 'Executive Suite'],
            [
                'kapasitas' => 4,
                'harga_dasar' => 1200000,
                'deskripsi' => 'Kemewahan maksimal dengan ruang tamu terpisah dan bathtub.',
            ]
        );
        $suite->fasilitas()->syncWithoutDetaching([$wifi->id, $ac->id, $tv->id, $breakfast->id, $bathtub->id]);

        // 4. Kamar (Rooms)
        // Generate 5 rooms for each type
        for ($i = 101; $i <= 105; $i++) {
            Kamar::firstOrCreate(['nomor_kamar' => (string)$i], [
                'tipe_kamar_id' => $standard->id,
                'lantai' => 1,
                'status' => 'TERSEDIA',
            ]);
        }

        for ($i = 201; $i <= 205; $i++) {
            Kamar::firstOrCreate(['nomor_kamar' => (string)$i], [
                'tipe_kamar_id' => $deluxe->id,
                'lantai' => 2,
                'status' => 'TERSEDIA',
            ]);
        }

        for ($i = 301; $i <= 303; $i++) {
            Kamar::firstOrCreate(['nomor_kamar' => (string)$i], [
                'tipe_kamar_id' => $suite->id,
                'lantai' => 3,
                'status' => 'TERSEDIA',
            ]);
        }
        
        // Note: Removed dummy reservations loop to speed up seeding, user can create manually or uncomment if needed
    }
}
