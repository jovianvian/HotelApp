<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Truncate tables to ensure clean state
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('role_permissions')->truncate();
        DB::table('permissions')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $permissions = [
            // User Management
            ['nama_permission' => 'user.view', 'deskripsi' => 'Melihat daftar pengguna'],
            ['nama_permission' => 'user.create', 'deskripsi' => 'Menambah pengguna baru'],
            ['nama_permission' => 'user.edit', 'deskripsi' => 'Mengubah data pengguna'],
            ['nama_permission' => 'user.delete', 'deskripsi' => 'Menghapus pengguna'],
            
            // Role Management
            ['nama_permission' => 'role.view', 'deskripsi' => 'Melihat daftar role'],
            ['nama_permission' => 'role.create', 'deskripsi' => 'Menambah role baru'],
            ['nama_permission' => 'role.edit', 'deskripsi' => 'Mengubah role'],
            ['nama_permission' => 'role.delete', 'deskripsi' => 'Menghapus role'],

            // Room Management
            ['nama_permission' => 'room.view', 'deskripsi' => 'Melihat daftar kamar'],
            ['nama_permission' => 'room.create', 'deskripsi' => 'Menambah kamar baru'],
            ['nama_permission' => 'room.edit', 'deskripsi' => 'Mengubah data kamar'],
            ['nama_permission' => 'room.delete', 'deskripsi' => 'Menghapus data kamar'],
            ['nama_permission' => 'room.update_status', 'deskripsi' => 'Mengubah status kamar (Clean/Dirty/Maintenance)'],
            
            // Reservation Management
            ['nama_permission' => 'reservation.view', 'deskripsi' => 'Melihat daftar reservasi'],
            ['nama_permission' => 'reservation.create', 'deskripsi' => 'Membuat reservasi baru'],
            ['nama_permission' => 'reservation.edit', 'deskripsi' => 'Mengubah data reservasi'],
            ['nama_permission' => 'reservation.delete', 'deskripsi' => 'Menghapus reservasi'],
            ['nama_permission' => 'reservation.approve', 'deskripsi' => 'Menyetujui reservasi'],
            ['nama_permission' => 'reservation.checkin', 'deskripsi' => 'Melakukan Check-In'],
            ['nama_permission' => 'reservation.checkout', 'deskripsi' => 'Melakukan Check-Out'],
            ['nama_permission' => 'reservation.cancel', 'deskripsi' => 'Membatalkan Reservasi'],
            
            // Payment Management
            ['nama_permission' => 'payment.view', 'deskripsi' => 'Melihat data pembayaran'],
            ['nama_permission' => 'payment.create', 'deskripsi' => 'Membuat invoice/tagihan'],
            ['nama_permission' => 'payment.verify', 'deskripsi' => 'Memverifikasi pembayaran'],
            ['nama_permission' => 'payment.export', 'deskripsi' => 'Export laporan keuangan'],

            // Report Management
            ['nama_permission' => 'report.view', 'deskripsi' => 'Melihat laporan statistik'],
            ['nama_permission' => 'report.export', 'deskripsi' => 'Export laporan sistem'],

            // System Logs
            ['nama_permission' => 'system.log.view', 'deskripsi' => 'Melihat log aktivitas sistem'],

            // Specific Manager Permissions
            ['nama_permission' => 'reservation.discount.approve', 'deskripsi' => 'Menyetujui diskon khusus'],
            ['nama_permission' => 'room.price.override', 'deskripsi' => 'Mengubah harga kamar secara manual'],
            ['nama_permission' => 'payment.refund.approve', 'deskripsi' => 'Menyetujui pengembalian dana (refund)'],
        ];

        // Ensure we don't duplicate if re-running
        foreach ($permissions as $permission) {
            Permission::firstOrCreate(
                ['nama_permission' => $permission['nama_permission']],
                ['deskripsi' => $permission['deskripsi']]
            );
        }
    }
}
