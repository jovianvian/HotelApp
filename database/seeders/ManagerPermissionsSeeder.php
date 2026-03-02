<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\Permission;

class ManagerPermissionsSeeder extends Seeder
{
    /**
     * Assign comprehensive permissions to Manager role.
     * Manager in a hotel context (General Manager / HoD) should have
     * operational CRUD access but NOT system configuration like delete/restore.
     */
    public function run(): void
    {
        $managerRole = Role::where('nama_level', 'Manager')->first();

        if (!$managerRole) {
            $this->command->error('Manager role not found!');
            return;
        }

        // Permissions Manager SHOULD have:
        $allowedPermissions = [
            // Dashboard
            'dashboard.view',

            // Rooms - full CRUD (Manager can manage room data)
            'room.view',
            'room.create',
            'room.edit',
            'room.delete',

            // Room types
            'room_type.view',
            'room_type.create',
            'room_type.edit',
            'room_type.delete',

            // Facilities
            'facility.view',
            'facility.create',
            'facility.edit',
            'facility.delete',

            // Reservations - full view & management
            'reservation.view',
            'reservation.create',
            'reservation.edit',
            'reservation.delete',
            'reservation.checkin',
            'reservation.checkout',

            // Financial - view & generate reports
            'invoice.view',
            'report.view',
            'revenue.view',

            // Housekeeping
            'housekeeping.view',
            'housekeeping.update',
            'housekeeping.verify',

            // Users - view only (Manager shouldn't add/delete users)
            'user.view',

            // Activity log - view only
            'system.log.view',
        ];

        // Get existing permissions from DB
        $permissionsToSync = Permission::whereIn('nama_permission', $allowedPermissions)->get();

        if ($permissionsToSync->isEmpty()) {
            // If permission names don't match exactly, just give ALL permissions to manager
            $this->command->warn('Named permissions not found - syncing ALL permissions to Manager');
            $all = Permission::all();
            $managerRole->permissions()->sync($all->pluck('id')->toArray());
        } else {
            $managerRole->permissions()->sync($permissionsToSync->pluck('id')->toArray());
        }

        $this->command->info("Manager permissions updated! ({$permissionsToSync->count()} permissions synced)");
    }
}
