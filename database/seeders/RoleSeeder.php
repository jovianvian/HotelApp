<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\Permission;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Define Roles
        $roles = [
            'Super Admin',
            'Owner',
            'Manager',
            'Admin Operasional',
            'Resepsionis',
            'Housekeeping',
            'Keuangan',
            'Tamu',
        ];

        foreach ($roles as $roleName) {
            Role::firstOrCreate(['nama_level' => $roleName]);
        }

        // 2. Assign Permissions to Roles
        
        // OWNER (View Only High Level)
        $ownerRole = Role::where('nama_level', 'Owner')->first();
        $ownerPermissions = [
            'report.view', 'report.export',
            'payment.view', // Can view invoices but not edit
            'reservation.view',
        ];
        $this->assignPermissions($ownerRole, $ownerPermissions);

        // MANAGER (Operational Supervisor)
        $managerRole = Role::where('nama_level', 'Manager')->first();
        $managerPermissions = [
            'room.view', 
            'reservation.view', 
            'payment.view',
            'report.view', 'report.export',
            'user.view', // Monitor staff
        ];
        $this->assignPermissions($managerRole, $managerPermissions);

        // ADMIN OPERASIONAL (Setup & Approval)
        $adminOpsRole = Role::where('nama_level', 'Admin Operasional')->first();
        $adminOpsPermissions = [
            'room.view', 'room.create', 'room.edit', 'room.delete', 'room.update_status',
            'reservation.view', 'reservation.approve', 'reservation.cancel',
        ];
        $this->assignPermissions($adminOpsRole, $adminOpsPermissions);

        // RESEPSIONIS (Front Desk)
        $resepsionisRole = Role::where('nama_level', 'Resepsionis')->first();
        $resepsionisPermissions = [
            'room.view', 
            'reservation.view', 'reservation.create', 'reservation.edit', 'reservation.checkin', 'reservation.checkout',
            'payment.view', 'payment.create', // Can create invoice
            'user.create', // Register walk-in guest
        ];
        $this->assignPermissions($resepsionisRole, $resepsionisPermissions);

        // HOUSEKEEPING
        $hkRole = Role::where('nama_level', 'Housekeeping')->first();
        $hkPermissions = [
            'room.view', 'room.update_status',
        ];
        $this->assignPermissions($hkRole, $hkPermissions);

        // KEUANGAN (Finance Staff)
        $financeRole = Role::where('nama_level', 'Keuangan')->first();
        $financePermissions = [
            'payment.view', 'payment.verify', 'payment.export',
            'report.view', 'report.export',
            'reservation.view', // Need to see reservation details for invoice
        ];
        $this->assignPermissions($financeRole, $financePermissions);

        // TAMU
        $tamuRole = Role::where('nama_level', 'Tamu')->first();
        $tamuPermissions = [
            'reservation.create', 'reservation.view',
        ];
        $this->assignPermissions($tamuRole, $tamuPermissions);
        
        // SUPER ADMIN gets everything via Gate::before in AppServiceProvider, 
        // but we can assign all just in case.
    }

    private function assignPermissions($role, $permissionNames)
    {
        $permissions = Permission::whereIn('nama_permission', $permissionNames)->get();
        $role->permissions()->sync($permissions);
    }
}
