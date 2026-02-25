<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\Permission;

class UpdateAdminPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adminRole = Role::where('nama_level', 'Admin')->first();
        $permission = Permission::where('nama_permission', 'payment.verify')->first();

        if ($adminRole && $permission) {
            $adminRole->permissions()->syncWithoutDetaching([$permission->id]);
            $this->command->info('Permission payment.verify added to Admin role.');
        } else {
            $this->command->error('Admin role or permission not found.');
        }
    }
}