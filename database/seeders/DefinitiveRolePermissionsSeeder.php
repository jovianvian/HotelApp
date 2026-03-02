<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\Permission;
use DB;

class DefinitiveRolePermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // 1. CLEAR ALL PERMISSIONS for Manager and Admin first
        $manager = Role::where('nama_level', 'Manager')->first();
        $admin = Role::where('nama_level', 'Admin')->first();

        // 2. DEFINE EXACT MANAGER PERMISSIONS
        // Manager: Create/Edit (no delete) for Fasilitas, Tipe Kamar, User.
        // Manager: Soft Delete Kamar -> Actually we just don't give them 'room.delete' if we want to block permanent delete from UI.
        // Or if kamar has soft deletes, 'room.delete' means soft delete. Let's assume 'room.delete' triggers a destroy which is soft deleted if the model supports it. But to be safe according to user spec "Tidak bisa lihat trash/history". 
        // Let's give Manager 'room.delete' but block them from trash view. They already can't see trash in UI.
        $managerPermissions = [
            'dashboard.view',
            // Fasilitas: Create, Edit
            'facility.view', 'facility.create', 'facility.edit',
            // Tipe Kamar: Create, Edit
            'room_type.view', 'room_type.create', 'room_type.edit',
            // Kamar: Create, Edit, Delete (soft)
            'room.view', 'room.create', 'room.edit', 'room.delete',
            // Reservasi: Edit, Approve/Cancel
            'reservation.view', 'reservation.edit',
            // User: Create, Edit
            'user.view', 'user.create', 'user.edit',
            // Others
            'invoice.view', 'report.view', 'revenue.view',
            'housekeeping.view', 'housekeeping.update', 'housekeeping.verify'
        ];

        // 3. DEFINE EXACT ADMIN PERMISSIONS
        // Admin: Create/Edit Fasilitas, Edit Tipe Kamar (no create/delete), Edit Kamar (no delete/create), 
        // Reservasi (Create, Edit), User (Create basic)
        $adminPermissions = [
            'dashboard.view',
            // Fasilitas: Create, Edit
            'facility.view', 'facility.create', 'facility.edit',
            // Tipe Kamar: Edit
            'room_type.view', 'room_type.edit',
            // Kamar: Edit
            'room.view', 'room.edit',
            // Reservasi: Create, Edit
            'reservation.view', 'reservation.create', 'reservation.edit',
            // User: Create
            'user.view', 'user.create',
            // Others
            'invoice.view', 'housekeeping.view', 'housekeeping.update'
        ];

        if ($manager) {
             $pIds = Permission::whereIn('nama_permission', $managerPermissions)->pluck('id')->toArray();
             $manager->permissions()->sync($pIds);
             $this->command->info('Manager permissions reset to exact specs.');
        }

        if ($admin) {
             $pIds = Permission::whereIn('nama_permission', $adminPermissions)->pluck('id')->toArray();
             $admin->permissions()->sync($pIds);
             $this->command->info('Admin permissions reset to exact specs.');
        }

        // Give Super Admin EVERYTHING
        $superadmin = Role::where('nama_level', 'Super Admin')->first();
        if ($superadmin) {
            $superadmin->permissions()->sync(Permission::all()->pluck('id')->toArray());
        }
    }
}
